<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CultivatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// ── Signed public (QR code destination — no auth required) ────────
Route::get('/reports/{report}/mobile', [ReportController::class, 'mobile'])
    ->name('reports.mobile')
    ->middleware('signed');

// ── Guest only ────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ── Authenticated ─────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Onboarding (redirect if complete handled in controller)
    Route::get('/onboarding',  [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Workout Sessions
    Route::get('/missions',                [SessionController::class, 'index'])->name('missions.index');
    Route::get('/routines/{routine}/start', [SessionController::class, 'start'])->name('routines.start');
    Route::post('/routines/{routine}/mission', [SessionController::class, 'activate'])->name('missions.activate');
    Route::put('/routines/{routine}/mission',  [SessionController::class, 'saveProgress'])->name('missions.progress');
    Route::delete('/routines/{routine}/mission', [SessionController::class, 'abandon'])->name('missions.abandon');
    Route::post('/sessions',                [SessionController::class, 'store'])->name('sessions.store');

    // Cultivator
    Route::prefix('cultivator')->name('cultivator.')->group(function () {
        Route::get('/',                     [CultivatorController::class, 'index'])->name('index');
        Route::post('/',                    [CultivatorController::class, 'store'])->name('store');
        Route::put('/{routine}',            [CultivatorController::class, 'update'])->name('update');
        Route::delete('/{routine}',         [CultivatorController::class, 'destroy'])->name('destroy');
        Route::get('/quick',                [CultivatorController::class, 'quick'])->name('quick');
        Route::get('/exercises/search',     [CultivatorController::class, 'search'])->name('exercises.search');
    });

    // Reports
    Route::get('/reports',                  [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}',         [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/download',[ReportController::class, 'download'])->name('reports.download');
    Route::post('/reports/{report}/email',   [ReportController::class, 'email'])->name('reports.email');
    Route::post('/reports/{report}/generate-pdf', [ReportController::class, 'generatePdf'])->name('reports.generate-pdf');

    // Profile
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');
});

// ── Admin only ────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',              [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',                  [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}',           [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/sessions',               [AdminController::class, 'sessions'])->name('sessions');
    Route::get('/sessions/pdf',           [AdminController::class, 'downloadSessionsPdf'])->name('sessions.pdf');
    Route::post('/reports/generate/{user}',[AdminController::class, 'generateReport'])->name('reports.generate');
});
