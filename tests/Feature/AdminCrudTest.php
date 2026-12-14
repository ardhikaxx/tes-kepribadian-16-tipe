<?php

use App\Models\Article;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use App\Services\PersonalityReportService;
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
        ->assertSee('admin-sidebar-mobile', false)
        ->assertSee('admin-sidebar-inner', false)
        ->assertSee('admin-topbar-leading', false)
        ->assertSee('admin-topbar-toggle', false)
        ->assertSee('admin-topbar-logout-btn', false)
        ->assertSee('Lihat Situs Publik')
        ->assertSee('Asesmen &amp; Konten', false)
        ->assertSee('Soal Tes (60)')
        ->assertDontSee('Soal Tes (48)')
        ->assertDontSee('Artikel Jurnal')
        ->assertDontSee('gsap-animations.js', false)
        ->assertDontSee('gsap.min.js', false);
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
        'statement_a' => 'Saya merasa bersemangat ketika berdiskusi dalam kelompok baru.',
        'statement_b' => 'Saya lebih tenang saat merenung sendiri.',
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
        route('admin.compatibility.index'),
        route('admin.test-sessions.index'),
        route('admin.payments.index'),
        route('admin.settings.index'),
        route('admin.pages.index'),
    ] as $url) {
        $this->get($url)->assertOk();
    }

    $this->get('/admin/types')->assertNotFound();
    $this->get('/admin/report-templates')->assertNotFound();

    // Polished modal dialogs render cleanly on all modal-based admin pages
    $this->get(route('admin.admins.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('id="createAdminModal"', false)
        ->assertDontSee('16 Tipe Kepribadian')
        ->assertDontSee('Template 22 Bab');

    $this->get(route('admin.questions.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('id="createQuestionModal"', false);

    $this->get(route('admin.compatibility.index'))
        ->assertOk()
        ->assertSee('tk-admin-modal-content', false)
        ->assertSee('Edit Kecocokan INTJ', false);
});

test('all admin tables paginate at 15 items per page with number-only themed pagination', function () {
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);

    // 60 seeded questions -> 15 on page 1, page 2+ links with tk-pagination-numbers and no Prev/Next text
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

    // Users, admins, articles, sessions, payments, and messages all use perPage = 15 & mobile card tables
    expect($this->get(route('admin.users.index'))->assertOk()->assertSee('tk-responsive-table', false)->viewData('users')->perPage())->toBe(15)
        ->and($this->get(route('admin.admins.index'))->assertOk()->assertSee('tk-responsive-table', false)->viewData('admins')->perPage())->toBe(15)
        ->and($this->get(route('admin.articles.index'))->assertOk()->assertSee('tk-responsive-table', false)->viewData('articles')->perPage())->toBe(15)
        ->and($this->get(route('admin.test-sessions.index'))->assertOk()->assertSee('tk-responsive-table', false)->viewData('sessions')->perPage())->toBe(15)
        ->and($this->get(route('admin.payments.index'))->assertOk()->assertSee('tk-responsive-table', false)->viewData('payments')->perPage())->toBe(15)
        ->and($this->get(route('admin.pages.index'))->assertOk()->viewData('messages')->perPage())->toBe(15)
        ->and($this->get(route('admin.settings.index'))->assertOk()->assertSee('tk-responsive-table', false))
        ->and($this->get(route('admin.dashboard'))->assertOk()->viewData('latestResults')->perPage())->toBe(15);
});

test('admin can inspect completed user report inside dedicated admin layout', function () {
    $member = User::factory()->create(['name' => 'Rafi Akbar']);
    $session = TestSession::query()->create([
        'user_id' => $member->id,
        'preferred_name' => 'Rafi',
        'gender' => 'Laki-laki',
        'work_situation' => 'Bekerja penuh waktu',
        'family_context' => 'Tinggal dengan keluarga',
        'current_question_index' => 60,
        'status' => TestSession::STATUS_COMPLETED,
        'started_at' => now()->subMinutes(10),
        'completed_at' => now(),
    ]);

    $type = PersonalityType::query()->where('type_code', 'ENTJ')->firstOrFail();
    $scoringData = [
        'axis_percentages' => [
            'EI' => ['dominant_letter' => 'E', 'dominant_percentage' => 70, 'is_flexible' => false, 'dominant_label' => 'Ekstrovert', 'left_letter' => 'E', 'right_letter' => 'I', 'left_label' => 'Ekstrovert', 'right_label' => 'Introvert', 'left_pct' => 70, 'right_pct' => 30],
            'SN' => ['dominant_letter' => 'N', 'dominant_percentage' => 65, 'is_flexible' => false, 'dominant_label' => 'Intuition', 'left_letter' => 'S', 'right_letter' => 'N', 'left_label' => 'Sensing', 'right_label' => 'Intuition', 'left_pct' => 35, 'right_pct' => 65],
            'TF' => ['dominant_letter' => 'T', 'dominant_percentage' => 75, 'is_flexible' => false, 'dominant_label' => 'Thinking', 'left_letter' => 'T', 'right_letter' => 'F', 'left_label' => 'Thinking', 'right_label' => 'Feeling', 'left_pct' => 75, 'right_pct' => 25],
            'JP' => ['dominant_letter' => 'J', 'dominant_percentage' => 72, 'is_flexible' => false, 'dominant_label' => 'Judging', 'left_letter' => 'J', 'right_letter' => 'P', 'left_label' => 'Judging', 'right_label' => 'Perceiving', 'left_pct' => 72, 'right_pct' => 28],
        ],
        'flexible_axes' => [],
    ];
    $snapshot = app(PersonalityReportService::class)->buildReportSnapshot($session, $type, $scoringData);

    TestResult::query()->create([
        'test_session_id' => $session->id,
        'user_id' => $member->id,
        'result_type_code' => 'ENTJ',
        'raw_scores_json' => ['EI' => 10, 'SN' => 8, 'TF' => -12, 'JP' => 9],
        'axis_values_json' => ['EI' => 'E', 'SN' => 'N', 'TF' => 'T', 'JP' => 'J'],
        'axis_percentages_json' => $scoringData['axis_percentages'],
        'flexible_axes_json' => [],
        'generated_report_snapshot_json' => $snapshot,
    ]);

    $this->actingAs($member)
        ->get(route('admin.test-sessions.report', $session))
        ->assertForbidden();

    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);

    $this->get(route('admin.test-sessions.show', $session))
        ->assertOk()
        ->assertSee('href="'.route('admin.test-sessions.report', $session).'"', false)
        ->assertDontSee('href="'.route('laporan.show', $session).'"', false);

    $this->get(route('admin.users.show', $member))
        ->assertOk()
        ->assertSee('href="'.route('admin.test-sessions.report', $session).'"', false)
        ->assertDontSee('href="'.route('laporan.show', $session).'"', false);

    $this->get(route('admin.test-sessions.report', $session))
        ->assertOk()
        ->assertSee('admin-sidebar-floating', false)
        ->assertSee('Inspeksi Laporan 30 Bagian')
        ->assertSee('Rencana 30 hari');
});

test('admin cannot access start test or quiz endpoints and public CTAs hide Mulai Tes for admin', function () {
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $firstQ = QuizQuestion::query()->active()->ordered()->firstOrFail();
    $article = Article::query()->published()->firstOrFail();

    $member = User::factory()->create(['name' => 'Peserta Normal']);
    $memberSession = TestSession::query()->create([
        'user_id' => $member->id,
        'preferred_name' => 'Peserta Normal',
        'status' => TestSession::STATUS_IN_PROGRESS,
        'started_at' => now(),
    ]);

    $this->actingAs($admin);

    // Public pages hide Mulai Tes links for admin and point to Panel Admin
    foreach ([
        route('home'),
        route('atlas'),
        route('type.show', 'INTJ'),
        route('page.tentang'),
        route('blog.show', $article->slug),
    ] as $publicUrl) {
        $this->get($publicUrl)
            ->assertOk()
            ->assertDontSee('href="'.route('tes.start').'"', false)
            ->assertSee('Panel Admin');
    }

    // Admin is blocked from dashboard, test start/restart, preview submit, and quiz endpoints
    $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('tes.start'))->assertRedirect(route('admin.dashboard'));
    $this->post(route('tes.restart'))->assertRedirect(route('admin.dashboard'));
    $this->post(route('atlas.preview'), [
        'question_id' => $firstQ->id,
        'answer_choice' => 'A',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('tes.quiz', $memberSession))->assertRedirect(route('admin.dashboard'));
    $this->postJson(route('tes.answer', $memberSession), [
        'question_id' => $firstQ->id,
        'answer_choice' => 'A',
    ])->assertForbidden();

    expect(TestSession::query()->where('user_id', $admin->id)->count())->toBe(0);
});
