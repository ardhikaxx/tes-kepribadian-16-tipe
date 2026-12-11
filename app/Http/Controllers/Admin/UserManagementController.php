<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = User::query()
            ->where('role', User::ROLE_USER)
            ->withCount(['testSessions', 'testResults']);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(User $user): View
    {
        $sessions = $user->testSessions()
            ->with(['result.personalityType'])
            ->withCount('answers')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.show', [
            'user' => $user,
            'sessions' => $sessions,
        ]);
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('swal_error', 'Gunakan halaman Manajemen Admin untuk mengelola akun admin.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AuditLog::record('user.toggled', 'User', (string) $user->id, "Akun pengguna {$user->email} {$state}");

        return back()->with('swal_success', "Akun {$user->name} berhasil {$state}.");
    }
}
