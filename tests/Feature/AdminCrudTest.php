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

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Distribusi 16 Tipe Kepribadian')
        ->assertSee('admin-sidebar-floating', false)
        ->assertSee('Asesmen &amp; Konten', false);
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

    // Polished modal dialogs render cleanly on all modal-based admin pages
    $this->get(route('admin.admins.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('id="createAdminModal"', false);

    $this->get(route('admin.questions.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('id="createQuestionModal"', false);

    $this->get(route('admin.compatibility.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('Edit Kecocokan INTJ', false);

    $this->get(route('admin.report-templates.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('id="createTemplateModal"', false);
});

test('all admin tables paginate at 15 items per page with number-only themed pagination', function () {
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);

    // 48 seeded questions -> 15 on page 1, page 2+ links with tk-pagination-numbers and no Prev/Next text
    $questionsPage1 = $this->get(route('admin.questions.index'))
        ->assertOk()
        ->assertSee('tk-pagination-numbers', false)
        ->assertDontSee('pagination.previous')
        ->assertDontSee('Showing');

    expect($questionsPage1->viewData('questions')->count())->toBe(15)
        ->and($questionsPage1->viewData('questions')->perPage())->toBe(15);

    // 16 compatibility rows per selected type -> 15 on page 1, 1 on page 2
    $compatPage1 = $this->get(route('admin.compatibility.index'))
        ->assertOk()
        ->assertSee('tk-pagination-numbers', false);

    expect($compatPage1->viewData('compatibilities')->count())->toBe(15)
        ->and($compatPage1->viewData('compatibilities')->perPage())->toBe(15);

    $compatPage2 = $this->get(route('admin.compatibility.index', ['page' => 2]))
        ->assertOk();

    expect($compatPage2->viewData('compatibilities')->count())->toBe(1);

    // 22 ALL report templates -> 15 on page 1, 7 on page 2
    $templatesPage1 = $this->get(route('admin.report-templates.index'))
        ->assertOk()
        ->assertSee('tk-pagination-numbers', false);

    expect($templatesPage1->viewData('templates')->count())->toBe(15)
        ->and($templatesPage1->viewData('templates')->perPage())->toBe(15);

    $templatesPage2 = $this->get(route('admin.report-templates.index', ['page' => 2]))
        ->assertOk();

    expect($templatesPage2->viewData('templates')->count())->toBe(7);

    // Users, admins, articles, sessions, and messages all use perPage = 15
    expect($this->get(route('admin.users.index'))->assertOk()->viewData('users')->perPage())->toBe(15)
        ->and($this->get(route('admin.admins.index'))->assertOk()->viewData('admins')->perPage())->toBe(15)
        ->and($this->get(route('admin.articles.index'))->assertOk()->viewData('articles')->perPage())->toBe(15)
        ->and($this->get(route('admin.test-sessions.index'))->assertOk()->viewData('sessions')->perPage())->toBe(15)
        ->and($this->get(route('admin.pages.index'))->assertOk()->viewData('messages')->perPage())->toBe(15)
        ->and($this->get(route('admin.dashboard'))->assertOk()->viewData('latestResults')->perPage())->toBe(15);
});
