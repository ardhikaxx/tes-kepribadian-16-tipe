<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('user can register, gets role user automatically, and redirects to test gate', function () {
    $response = $this->post('/daftar', [
        'name' => 'Rania Putri',
        'email' => 'rania@example.com',
        'phone' => '+62 812-3456-7899',
        'password' => 'Rahasia123!',
        'password_confirmation' => 'Rahasia123!',
    ]);

    $response->assertRedirect(route('tes.start'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'rania@example.com')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_USER)
        ->and($user->phone)->toBe('081234567899')
        ->and($user->is_active)->toBeTrue();
});

test('user can login using email or normalized phone number', function () {
    $user = User::factory()->create([
        'email' => 'dimas@example.com',
        'phone' => '081398765432',
        'password' => 'PasswordKuat1',
        'role' => User::ROLE_USER,
        'is_active' => true,
    ]);

    $this->post('/masuk', [
        'identifier' => '  DIMAS@example.com ',
        'password' => 'PasswordKuat1',
    ])->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);

    $this->post('/keluar')->assertRedirect(route('home'));
    $this->assertGuest();

    $this->post('/masuk', [
        'identifier' => '+62 813-9876-5432',
        'password' => 'PasswordKuat1',
    ])->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('inactive user cannot login', function () {
    User::factory()->inactive()->create([
        'email' => 'nonaktif@example.com',
        'password' => 'PasswordKuat1',
    ]);

    $this->post('/masuk', [
        'identifier' => 'nonaktif@example.com',
        'password' => 'PasswordKuat1',
    ])->assertSessionHas('swal_error');

    $this->assertGuest();
});

test('guest and regular user are blocked from protected and admin routes', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->get('/tes')->assertRedirect(route('login'));
    $this->get('/admin/dashboard')->assertRedirect(route('login'));

    $regularUser = User::factory()->create(['role' => User::ROLE_USER]);

    $this->actingAs($regularUser)
        ->get('/admin/dashboard')
        ->assertForbidden();

    $this->actingAs($regularUser)
        ->get('/admin/users')
        ->assertForbidden();
});

test('login page displays forgot password link and reset page requires verified email session', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Lupa kata sandi?')
        ->assertSee(route('password.request'), false);

    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Lupa Kata Sandi');

    $this->get(route('password.reset.form'))
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('swal_warning');
});

test('forgot password rejects unregistered or inactive email', function () {
    $this->post(route('password.verify-email'), [
        'email' => 'tidakada@example.com',
    ])->assertSessionHasErrors('email')
        ->assertSessionHas('swal_error');

    User::factory()->inactive()->create([
        'email' => 'nonaktif-reset@example.com',
    ]);

    $this->post(route('password.verify-email'), [
        'email' => 'nonaktif-reset@example.com',
    ])->assertSessionHasErrors('email')
        ->assertSessionHas('swal_error');
});

test('regular user can verify email, reset password, and login with new password', function () {
    $user = User::factory()->create([
        'email' => 'pengguna-reset@example.com',
        'password' => 'PasswordLama1!',
        'role' => User::ROLE_USER,
        'is_active' => true,
    ]);

    $this->post(route('password.verify-email'), [
        'email' => '  PENGGUNA-RESET@example.com ',
    ])->assertRedirect(route('password.reset.form'))
        ->assertSessionHas('swal_success');

    $this->get(route('password.reset.form'))
        ->assertOk()
        ->assertSee('Ubah Kata Sandi Baru')
        ->assertSee('pengguna-reset@example.com');

    $resetToken = session('password_reset_verified.token');
    expect($resetToken)->toBeString()->not->toBeEmpty();

    // Password mismatch validation
    $this->post(route('password.update'), [
        'reset_token' => $resetToken,
        'password' => 'PasswordBaru123!',
        'password_confirmation' => 'TidakCocok123!',
    ])->assertSessionHasErrors('password');

    // Successful password reset redirects to login
    $this->post(route('password.update'), [
        'reset_token' => $resetToken,
        'password' => 'PasswordBaru123!',
        'password_confirmation' => 'PasswordBaru123!',
    ])->assertRedirect(route('login'))
        ->assertSessionHas('swal_success')
        ->assertSessionMissing('password_reset_verified');

    // Old password no longer works
    $this->post(route('login.store'), [
        'identifier' => 'pengguna-reset@example.com',
        'password' => 'PasswordLama1!',
    ])->assertSessionHas('swal_error');
    $this->assertGuest();

    // New password logs user into dashboard
    $this->post(route('login.store'), [
        'identifier' => 'pengguna-reset@example.com',
        'password' => 'PasswordBaru123!',
    ])->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('admin user can verify email, reset password, and login with new password', function () {
    $admin = User::factory()->create([
        'email' => 'admin-reset@example.com',
        'password' => 'AdminLama1!',
        'role' => User::ROLE_ADMIN,
        'is_active' => true,
    ]);

    $this->post(route('password.verify-email'), [
        'email' => 'admin-reset@example.com',
    ])->assertRedirect(route('password.reset.form'));

    $resetToken = session('password_reset_verified.token');

    // Invalid token must fail
    $this->post(route('password.update'), [
        'reset_token' => 'token-palsu',
        'password' => 'AdminBaru123!',
        'password_confirmation' => 'AdminBaru123!',
    ])->assertRedirect(route('password.request'))
        ->assertSessionHas('swal_error');

    // Re-verify and reset properly
    $this->post(route('password.verify-email'), [
        'email' => 'admin-reset@example.com',
    ])->assertRedirect(route('password.reset.form'));

    $validToken = session('password_reset_verified.token');

    $this->post(route('password.update'), [
        'reset_token' => $validToken,
        'password' => 'AdminBaru123!',
        'password_confirmation' => 'AdminBaru123!',
    ])->assertRedirect(route('login'))
        ->assertSessionHas('swal_success');

    $this->post(route('login.store'), [
        'identifier' => 'admin-reset@example.com',
        'password' => 'AdminBaru123!',
    ])->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);
});

test('seeded admin can login with default tipekamu credentials', function () {
    $admin = User::query()->where('email', 'admin.tipekamu@gmail.com')->firstOrFail();

    $this->post(route('login.store'), [
        'identifier' => 'admin.tipekamu@gmail.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});
