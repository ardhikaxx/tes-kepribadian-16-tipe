<?php

use App\Models\Article;
use App\Models\QuizQuestion;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('admin can view dashboard and manage admins with self-protection', function () {
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);

    $this->get(route('admin.dashboard'))->assertOk()->assertSee('Distribusi 16 Tipe Kepribadian');
    $this->get(route('admin.admins.index'))->assertOk();

    // Cannot delete or deactivate self
    $this->delete(route('admin.admins.destroy', $admin))->assertRedirect();
    expect(User::query()->where('id', $admin->id)->exists())->toBeTrue();

    $this->patch(route('admin.admins.toggle', $admin))->assertRedirect();
    expect($admin->fresh()->is_active)->toBeTrue();

    // Create second admin & delete it
    $this->post(route('admin.admins.store'), [
        'name' => 'Admin Kedua',
        'email' => 'admin2@petadiri.id',
        'phone' => '081200009999',
        'password' => 'RahasiaAdmin123!',
        'password_confirmation' => 'RahasiaAdmin123!',
        'is_active' => '1',
    ])->assertRedirect(route('admin.admins.index'));

    $second = User::query()->where('email', 'admin2@petadiri.id')->firstOrFail();
    expect($second->role)->toBe(User::ROLE_ADMIN);

    $this->delete(route('admin.admins.destroy', $second))->assertRedirect();
    expect(User::query()->where('id', $second->id)->exists())->toBeFalse();
});

test('admin can manage questions, articles, settings, and compatibility', function () {
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);

    // Add & delete question
    $this->post(route('admin.questions.store'), [
        'question_code' => 'EI99',
        'dimension_code' => 'EI',
        'statement_text' => 'Saya merasa bersemangat ketika berdiskusi dalam kelompok baru.',
        'is_reversed' => '0',
        'sort_order' => 99,
        'is_active' => '1',
    ])->assertRedirect(route('admin.questions.index'));

    $q = QuizQuestion::query()->where('question_code', 'EI99')->firstOrFail();
    $this->delete(route('admin.questions.destroy', $q))->assertRedirect();

    // Create & publish article
    $this->post(route('admin.articles.store'), [
        'title' => 'Artikel Uji Editorial',
        'category' => 'Memahami Diri',
        'excerpt' => 'Ringkasan singkat artikel uji editorial untuk pengujian sistem.',
        'content' => '<p>Ini adalah isi artikel uji editorial yang cukup panjang untuk validasi backend.</p>',
        'reading_time_minutes' => 4,
        'status' => 'published',
    ])->assertRedirect(route('admin.articles.index'));

    expect(Article::query()->where('title', 'Artikel Uji Editorial')->where('status', 'published')->exists())->toBeTrue();

    // Admin modules all return 200 OK
    foreach ([
        route('admin.users.index'),
        route('admin.types.index'),
        route('admin.compatibility.index'),
        route('admin.report-templates.index'),
        route('admin.test-sessions.index'),
        route('admin.settings.index'),
        route('admin.pages.index'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});
