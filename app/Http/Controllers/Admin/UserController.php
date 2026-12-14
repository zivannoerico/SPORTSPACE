<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = (string) $request->query('role', 'semua');
        $status = (string) $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = User::query()->latest();

        if ($role !== '' && $role !== 'semua') {
            $query->where('role', $role);
        }

        if ($status !== '' && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%' . $search . '%';
                $builder->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('pages.admin.users', [
            'users' => $users,
            'filters' => [
                'role' => $role,
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id || $user->isSuperAdmin()) {
            throw ValidationException::withMessages([
                'user' => 'Akun super admin atau akun sendiri tidak dapat dinonaktifkan.',
            ]);
        }

        $nextStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $nextStatus]);

        return redirect()
            ->route('admin.users')
            ->with('status', 'Status akun ' . $user->name . ' diperbarui menjadi ' . $nextStatus . '.');
    }
}
