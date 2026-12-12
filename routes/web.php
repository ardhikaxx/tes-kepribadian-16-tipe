<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ArticleManagementController;
use App\Http\Controllers\Admin\CompatibilityManagementController;
use App\Http\Controllers\Admin\PageContentManagementController;
use App\Http\Controllers\Admin\PaymentManagementController;
use App\Http\Controllers\Admin\PersonalityTypeManagementController;
use App\Http\Controllers\Admin\QuestionManagementController;
use App\Http\Controllers\Admin\ReportTemplateManagementController;
use App\Http\Controllers\Admin\SettingManagementController;
use App\Http\Controllers\Admin\TestSessionManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokuWebhookController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportPaymentController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TestResultController;
use App\Http\Controllers\TestSessionController;
use Illuminate\Support\Facades\Route;

// Public Pages & SEO
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/16-tipe-kepribadian', [PublicPageController::class, 'atlas'])->name('atlas');
Route::post('/coba-pertanyaan-pertama', [PublicPageController::class, 'saveFirstQuestionPreview'])->name('atlas.preview');
Route::get('/tipe/{code}', [PublicPageController::class, 'typeDetail'])->name('type.show');

Route::get('/blog', [ArticleController::class, 'index'])->name('blog.index');
Route::get('/blog/{article:slug}', [ArticleController::class, 'show'])->name('blog.show');

Route::get('/tentang', [PublicPageController::class, 'page'])->defaults('key', 'tentang')->name('page.tentang');
Route::get('/redaksi', [PublicPageController::class, 'page'])->defaults('key', 'redaksi')->name('page.redaksi');
Route::get('/privasi', [PublicPageController::class, 'page'])->defaults('key', 'privasi')->name('page.privasi');
Route::get('/ketentuan', [PublicPageController::class, 'page'])->defaults('key', 'ketentuan')->name('page.ketentuan');
Route::get('/bantuan', [PublicPageController::class, 'page'])->defaults('key', 'bantuan')->name('page.bantuan');
Route::post('/bantuan/kontak', [PublicPageController::class, 'storeContact'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Authentication
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.store');

Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])
    ->middleware('throttle:register')
    ->name('register.store');

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth.user')
    ->name('logout');

// Authenticated User Flow
Route::middleware('auth.user')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tes', [TestSessionController::class, 'start'])->name('tes.start');
    Route::post('/tes/mulai-ulang', [TestSessionController::class, 'restart'])->name('tes.restart');

    Route::get('/tes/kuis/{testSession}', [QuizController::class, 'show'])->name('tes.quiz');
    Route::post('/tes/kuis/{testSession}/jawab', [QuizController::class, 'storeAnswer'])
        ->middleware('throttle:quiz-answer')
        ->name('tes.answer');
    Route::get('/tes/kuis/{testSession}/checkpoint/{step}', [QuizController::class, 'checkpoint'])
        ->whereNumber('step')
        ->name('tes.checkpoint');

    Route::get('/tes/konteks/{testSession}', [QuizController::class, 'contextForm'])->name('tes.konteks');
    Route::post('/tes/konteks/{testSession}', [QuizController::class, 'saveContext'])->name('tes.konteks.store');

    Route::get('/tes/analisis/{testSession}', [QuizController::class, 'analyze'])->name('tes.analisis');
    Route::post('/tes/analisis/{testSession}/proses', [QuizController::class, 'processAnalysis'])->name('tes.analisis.proses');

    Route::get('/hasil/{testSession}', [TestResultController::class, 'show'])->name('hasil.show');
    Route::get('/hasil/{testSession}/story', [TestResultController::class, 'storyCard'])->name('hasil.story');
    Route::get('/laporan/{testSession}', [ReportController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{testSession}/pdf', [ReportController::class, 'downloadPdf'])->name('laporan.pdf');
    Route::get('/laporan/{testSession}/pembayaran', [ReportPaymentController::class, 'show'])->name('laporan.pembayaran.show');
    Route::post('/laporan/{testSession}/pembayaran/checkout', [ReportPaymentController::class, 'checkout'])
        ->middleware('throttle:payment-checkout')
        ->name('laporan.pembayaran.checkout');
    Route::get('/laporan/{testSession}/pembayaran/selesai', [ReportPaymentController::class, 'callbackReturn'])->name('laporan.pembayaran.selesai');
    Route::post('/laporan/{testSession}/pembayaran/cek-status', [ReportPaymentController::class, 'checkStatus'])
        ->middleware('throttle:payment-checkout')
        ->name('laporan.pembayaran.cek');
});

// Payment Gateway Webhook (DOKU HTTP Notification)
Route::post('/webhooks/doku', DokuWebhookController::class)->name('webhooks.doku');

// Admin Panel
Route::prefix('admin')->name('admin.')->middleware(['auth.user', 'admin'])->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin accounts
    Route::get('/admins', [AdminAccountController::class, 'index'])->name('admins.index');
    Route::post('/admins', [AdminAccountController::class, 'store'])->name('admins.store');
    Route::put('/admins/{admin}', [AdminAccountController::class, 'update'])->name('admins.update');
    Route::patch('/admins/{admin}/toggle', [AdminAccountController::class, 'toggleActive'])->name('admins.toggle');
    Route::delete('/admins/{admin}', [AdminAccountController::class, 'destroy'])->name('admins.destroy');

    // Users
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/toggle', [UserManagementController::class, 'toggleActive'])->name('users.toggle');

    // Questions
    Route::get('/questions', [QuestionManagementController::class, 'index'])->name('questions.index');
    Route::post('/questions', [QuestionManagementController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}', [QuestionManagementController::class, 'update'])->name('questions.update');
    Route::patch('/questions/{question}/toggle', [QuestionManagementController::class, 'toggleActive'])->name('questions.toggle');
    Route::delete('/questions/{question}', [QuestionManagementController::class, 'destroy'])->name('questions.destroy');

    // 16 Personality Types
    Route::get('/types', [PersonalityTypeManagementController::class, 'index'])->name('types.index');
    Route::get('/types/{personalityType:type_code}/edit', [PersonalityTypeManagementController::class, 'edit'])->name('types.edit');
    Route::put('/types/{personalityType:type_code}', [PersonalityTypeManagementController::class, 'update'])->name('types.update');

    // Compatibility Matrix 16x16
    Route::get('/compatibility', [CompatibilityManagementController::class, 'index'])->name('compatibility.index');
    Route::put('/compatibility/{compatibility}', [CompatibilityManagementController::class, 'update'])->name('compatibility.update');

    // 22 Report Section Templates
    Route::get('/report-templates', [ReportTemplateManagementController::class, 'index'])->name('report-templates.index');
    Route::post('/report-templates', [ReportTemplateManagementController::class, 'store'])->name('report-templates.store');
    Route::put('/report-templates/{reportTemplate}', [ReportTemplateManagementController::class, 'update'])->name('report-templates.update');
    Route::delete('/report-templates/{reportTemplate}', [ReportTemplateManagementController::class, 'destroy'])->name('report-templates.destroy');

    // Articles / Journal
    Route::get('/articles', [ArticleManagementController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [ArticleManagementController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleManagementController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article:id}/edit', [ArticleManagementController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article:id}', [ArticleManagementController::class, 'update'])->name('articles.update');
    Route::patch('/articles/{article:id}/toggle', [ArticleManagementController::class, 'togglePublish'])->name('articles.toggle');
    Route::delete('/articles/{article:id}', [ArticleManagementController::class, 'destroy'])->name('articles.destroy');

    // Test Sessions Monitoring & Payments
    Route::get('/test-sessions', [TestSessionManagementController::class, 'index'])->name('test-sessions.index');
    Route::get('/test-sessions/{testSession}', [TestSessionManagementController::class, 'show'])->name('test-sessions.show');
    Route::get('/test-sessions/{testSession}/report', [TestSessionManagementController::class, 'report'])->name('test-sessions.report');
    Route::get('/payments', [PaymentManagementController::class, 'index'])->name('payments.index');

    // Settings
    Route::get('/settings', [SettingManagementController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingManagementController::class, 'update'])->name('settings.update');

    // Static Pages & Contact Messages
    Route::get('/pages', [PageContentManagementController::class, 'index'])->name('pages.index');
    Route::put('/pages/{page:page_key}', [PageContentManagementController::class, 'update'])->name('pages.update');
    Route::patch('/pages/messages/{contactMessage}', [PageContentManagementController::class, 'markMessageStatus'])->name('pages.messages.status');
});
