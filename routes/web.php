<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Coach\DashboardController as CoachDashboardController;
use App\Http\Controllers\Athlete\DashboardController as AthleteDashboardController;
use App\Http\Controllers\Public\PublicController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES (no auth) =====
Route::group([], function () {
    Route::get('/', [PublicController::class, 'home'])->name('public.home');
    Route::get('/schedule', [PublicController::class, 'schedule'])->name('public.schedule');
    Route::get('/standings', [PublicController::class, 'standings'])->name('public.standings');
    Route::get('/teams', [PublicController::class, 'teams'])->name('public.teams');
    Route::get('/teams/{team}', [PublicController::class, 'teamShow'])->name('public.teams.show');
});

// ===== AUTHENTICATED ROUTES (all roles) =====
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::put('/notifications/{id}', [NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::get('/notifications/count', [NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'verified', 'role.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

// ===== COACH ROUTES =====
Route::middleware(['auth', 'verified', 'role.coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [CoachDashboardController::class, 'index'])->name('dashboard');
});

// ===== ATHLETE ROUTES =====
Route::middleware(['auth', 'verified', 'role.athlete'])->prefix('athlete')->name('athlete.')->group(function () {
    Route::get('/dashboard', [AthleteDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
