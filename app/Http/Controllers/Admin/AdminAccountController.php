<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminAccountRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function index(Request $request): View
    {
        $admins = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.admins.index', [
            'admins' => $admins,
            'currentAdminId' => $request->user()->id,
        ]);
    }

    public function store(AdminAccountRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $admin = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make((string) $validated['password']),
            'role' => User::ROLE_ADMIN,
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        AuditLog::record('admin.created', 'User', (string) $admin->id, "Menambahkan akun admin: {$admin->email}");

        return redirect()->route('admin.admins.index')
            ->with('swal_success', "Akun administrator {$admin->name} berhasil ditambahkan.");
    }

    public function update(AdminAccountRequest $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        $validated = $request->validated();
        $isSelf = $request->user()->id === $admin->id;
        $requestedActive = $request->boolean('is_active');

        if ($isSelf && ! $requestedActive) {
            return back()->with('swal_error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan untuk login.');
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'is_active' => $isSelf ? true : $requestedActive,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make((string) $validated['password']);
        }

        $admin->update($updateData);

        AuditLog::record('admin.updated', 'User', (string) $admin->id, "Memperbarui akun admin: {$admin->email}");

        return redirect()->route('admin.admins.index')
            ->with('swal_success', "Data administrator {$admin->name} berhasil diperbarui.");
    }

    public function toggleActive(Request $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        if ($request->user()->id === $admin->id) {
            return back()->with('swal_error', 'Anda tidak diperbolehkan menonaktifkan akun Anda sendiri.');
        }

        $admin->update(['is_active' => ! $admin->is_active]);

        $statusLabel = $admin->is_active ? 'diaktifkan' : 'dinonaktifkan';
        AuditLog::record('admin.toggled', 'User', (string) $admin->id, "Akun admin {$admin->email} {$statusLabel}");

        return back()->with('swal_success', "Akun {$admin->name} berhasil {$statusLabel}.");
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        if ($request->user()->id === $admin->id) {
            return back()->with('swal_error', 'Anda tidak diperbolehkan menghapus akun yang sedang digunakan untuk login.');
        }

        $name = $admin->name;
        $email = $admin->email;
        $admin->delete();

        AuditLog::record('admin.deleted', 'User', null, "Menghapus akun admin: {$email}");

        return back()->with('swal_success', "Akun administrator {$name} berhasil dihapus.");
    }
}
