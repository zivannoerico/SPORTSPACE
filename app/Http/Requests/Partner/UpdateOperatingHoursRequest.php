<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateOperatingHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        $venue = $this->route('venue');

        return $venue && $this->user()?->can('update', $venue);
    }

    public function rules(): array
    {
        return [
            'hours' => ['required', 'array', 'min:1', 'max:7'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
            'hours.*.open_time' => ['nullable', 'date_format:H:i'],
            'hours.*.close_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $hours = $this->input('hours', []);
            if (! is_array($hours)) {
                return;
            }

            foreach ($hours as $day => $row) {
                $dayInt = (int) $day;
                if ($dayInt < 0 || $dayInt > 6) {
                    $validator->errors()->add("hours.{$day}", 'Hari operasional harus bernilai 0 sampai 6.');
                    continue;
                }

                $isClosed = filter_var($row['is_closed'] ?? false, FILTER_VALIDATE_BOOLEAN);
                if ($isClosed) {
                    continue;
                }

                $open = $row['open_time'] ?? null;
                $close = $row['close_time'] ?? null;

                if (empty($open) || empty($close)) {
                    $validator->errors()->add("hours.{$day}.open_time", 'Jam buka dan jam tutup wajib diisi untuk hari buka.');
                    continue;
                }

                if ($close <= $open) {
                    $validator->errors()->add("hours.{$day}.close_time", 'Jam tutup harus lebih besar daripada jam buka.');
                }
            }
        });
    }
}
