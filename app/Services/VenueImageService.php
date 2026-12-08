<?php

namespace App\Services;

use App\Models\Venue;
use App\Models\VenueImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class VenueImageService
{
    public const MAX_IMAGES_PER_VENUE = 8;

    /**
     * Store multiple validated images onto public storage and create venue_images rows.
     *
     * @param  array<int, UploadedFile>  $files
     * @return array<int, string>  Stored file paths for rollback cleanup if needed
     */
    public function storeMany(Venue $venue, array $files): array
    {
        $existingCount = $venue->images()->count();
        if ($existingCount + count($files) > self::MAX_IMAGES_PER_VENUE) {
            throw new RuntimeException('Maksimal ' . self::MAX_IMAGES_PER_VENUE . ' foto per venue.');
        }

        $hasPrimary = $venue->images()->where('is_primary', true)->exists();
        $nextOrder = (int) ($venue->images()->max('sort_order') ?? 0) + 1;
        $storedPaths = [];

        try {
            foreach ($files as $index => $file) {
                $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
                $filename = Str::uuid()->toString() . '.' . $extension;
                $directory = "venues/{$venue->id}";

                $path = Storage::disk('public')->putFileAs($directory, $file, $filename);
                if (! $path) {
                    throw new RuntimeException('Gagal menyimpan file gambar venue.');
                }

                $storedPaths[] = $path;

                VenueImage::create([
                    'venue_id' => $venue->id,
                    'disk' => 'public',
                    'path' => $path,
                    'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
                    'mime_type' => $file->getMimeType() ?: 'image/jpeg',
                    'size_bytes' => (int) $file->getSize(),
                    'is_primary' => ! $hasPrimary && $index === 0,
                    'sort_order' => $nextOrder + $index,
                ]);
            }
        } catch (\Throwable $e) {
            $this->deletePaths($storedPaths);
            throw $e;
        }

        return $storedPaths;
    }

    /**
     * Replace an existing image safely: store new file first, update DB, then delete old file.
     */
    public function replace(VenueImage $image, UploadedFile $newFile): VenueImage
    {
        $extension = strtolower($newFile->guessExtension() ?: $newFile->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $newPath = Storage::disk('public')->putFileAs("venues/{$image->venue_id}", $newFile, $filename);

        if (! $newPath) {
            throw new RuntimeException('Gagal menyimpan foto pengganti.');
        }

        $oldDisk = $image->disk;
        $oldPath = $image->path;

        try {
            DB::transaction(function () use ($image, $newFile, $newPath): void {
                $image->update([
                    'disk' => 'public',
                    'path' => $newPath,
                    'original_name' => Str::limit($newFile->getClientOriginalName(), 250, ''),
                    'mime_type' => $newFile->getMimeType() ?: 'image/jpeg',
                    'size_bytes' => (int) $newFile->getSize(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newPath);
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk($oldDisk ?: 'public')->delete($oldPath);
        }

        return $image->fresh();
    }

    /**
     * Delete a venue image record and remove its physical file only after DB commit.
     */
    public function delete(VenueImage $image): void
    {
        $venue = $image->venue;

        if ($venue->images()->count() <= 1) {
            throw new RuntimeException('Venue harus memiliki minimal 1 foto.');
        }

        $disk = $image->disk ?: 'public';
        $path = $image->path;
        $wasPrimary = $image->is_primary;

        DB::transaction(function () use ($image, $venue, $wasPrimary): void {
            $image->delete();

            if ($wasPrimary) {
                $next = $venue->images()->orderBy('sort_order')->first();
                if ($next) {
                    $next->update(['is_primary' => true]);
                }
            }
        });

        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Remove stored files on rollback.
     *
     * @param  array<int, string>  $paths
     */
    public function deletePaths(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
