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
