<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $identifier = trim($request->validated('identifier'));
        $password = $request->validated('password');

        $user = null;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::query()
                ->where('email', strtolower($identifier))
                ->first();
        } else {
            $normalizedPhone = User::normalizePhone($identifier);
            $rawDigits = preg_replace('/\s+/', '', $identifier) ?? $identifier;

            $user = User::query()
                ->where('phone', $normalizedPhone)
                ->orWhere('phone', $rawDigits)
                ->first();
        }

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()
                ->withInput($request->only('identifier', 'remember'))
                ->withErrors([
                    'identifier' => 'Email/nomor telepon atau kata sandi tidak sesuai.',
                ])
                ->with('swal_error', 'Email/nomor telepon atau kata sandi tidak sesuai.');
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('identifier'))
                ->with('swal_error', 'Akun Anda sedang dinonaktifkan dan tidak dapat digunakan untuk masuk.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditLog::record('auth.login', 'User', (string) $user->id, 'Pengguna masuk ke sistem.', $user->id);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('swal_success', "Selamat datang kembali, {$user->name}.");
        }

        if ($request->session()->has('first_question_preview')) {
            return redirect()->route('tes.start')
                ->with('swal_success', "Selamat datang kembali, {$user->name}. Jawaban pertamamu telah disiapkan.");
        }

        return redirect()->intended(route('dashboard'))
            ->with('swal_success', "Selamat datang kembali, {$user->name}.");
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        AuditLog::record('auth.register', 'User', (string) $user->id, 'Pendaftaran akun pengguna baru.', $user->id);

        return redirect()->route('tes.start')
            ->with('swal_success', "Akun berhasil dibuat! Selamat datang di PetaDiri, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if ($userId) {
            AuditLog::record('auth.logout', 'User', (string) $userId, 'Pengguna keluar dari sistem.', $userId);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('swal_info', 'Anda telah keluar dari akun.');
    }
}
