<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordEmailRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const PASSWORD_RESET_SESSION_KEY = 'password_reset_verified';

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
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
            return $this->redirectAuthenticatedUser();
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
            ->with('swal_success', "Akun berhasil dibuat! Selamat datang di TipeKamu, {$user->name}.");
    }

    public function showForgotPassword(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
        }

        return view('auth.forgot-password');
    }

    public function verifyForgotPasswordEmail(ForgotPasswordEmailRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
        }

        $email = $request->validated('email');
        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email tidak terdaftar dalam sistem kami.',
                ])
                ->with('swal_error', 'Email tidak ditemukan dalam sistem kami. Pastikan alamat email yang Anda masukkan sudah benar.');
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun dengan email ini sedang dinonaktifkan.',
                ])
                ->with('swal_error', 'Akun Anda sedang dinonaktifkan dan tidak dapat mengatur ulang kata sandi.');
        }

        $request->session()->put(self::PASSWORD_RESET_SESSION_KEY, [
            'user_id' => $user->id,
            'email' => $user->email,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        AuditLog::record('auth.password_reset_verified', 'User', (string) $user->id, 'Verifikasi email lupa kata sandi berhasil.', $user->id);

        return redirect()->route('password.reset.form')
            ->with('swal_success', 'Email terverifikasi! Silakan buat kata sandi baru Anda.');
    }

    public function showResetPassword(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
        }

        $context = $this->resolveVerifiedResetContext($request);
        if (! $context) {
            $request->session()->forget(self::PASSWORD_RESET_SESSION_KEY);

            return redirect()->route('password.request')
                ->with('swal_warning', 'Sesi verifikasi lupa kata sandi tidak ditemukan atau telah berakhir. Silakan masukkan email Anda kembali.');
        }

        return view('auth.reset-password', [
            'email' => $context['user']->email,
            'resetToken' => $context['token'],
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
        }

        $context = $this->resolveVerifiedResetContext($request);
        if (! $context) {
            $request->session()->forget(self::PASSWORD_RESET_SESSION_KEY);

            return redirect()->route('password.request')
                ->with('swal_warning', 'Sesi verifikasi lupa kata sandi telah berakhir. Silakan verifikasi email Anda kembali.');
        }

        if (! hash_equals($context['token'], (string) $request->validated('reset_token'))) {
            $request->session()->forget(self::PASSWORD_RESET_SESSION_KEY);

            return redirect()->route('password.request')
                ->with('swal_error', 'Token verifikasi tidak valid. Silakan ulangi proses lupa kata sandi.');
        }

        $user = $context['user'];
        $user->update([
            'password' => Hash::make((string) $request->validated('password')),
        ]);

        $request->session()->forget(self::PASSWORD_RESET_SESSION_KEY);

        AuditLog::record('auth.password_reset', 'User', (string) $user->id, 'Kata sandi akun berhasil diubah melalui fitur lupa kata sandi.', $user->id);

        return redirect()->route('login')
            ->with('swal_success', 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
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

    private function redirectAuthenticatedUser(): RedirectResponse
    {
        return Auth::user()?->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    /**
     * @return array{user: User, token: string}|null
     */
    private function resolveVerifiedResetContext(Request $request): ?array
    {
        $payload = $request->session()->get(self::PASSWORD_RESET_SESSION_KEY);
        if (! is_array($payload)) {
            return null;
        }

        $userId = $payload['user_id'] ?? null;
        $token = $payload['token'] ?? null;
        $expiresAt = (int) ($payload['expires_at'] ?? 0);

        if (! $userId || ! is_string($token) || $token === '' || $expiresAt < now()->timestamp) {
            return null;
        }

        $user = User::query()->find($userId);
        if (! $user || ! $user->isActive()) {
            return null;
        }

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
