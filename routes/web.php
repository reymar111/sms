<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AthleteController as AdminAthleteController;
use App\Http\Controllers\Admin\SportController as AdminSportController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Coach\DashboardController as CoachDashboardController;
use App\Http\Controllers\Coach\TeamController as CoachTeamController;
use App\Http\Controllers\Coach\GameController as CoachGameController;
use App\Http\Controllers\Athlete\DashboardController as AthleteDashboardController;
use App\Http\Controllers\Athlete\ProfileController as AthleteProfileController;
use App\Http\Controllers\Public\PublicController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StandingsController;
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

    // Athletes management
    Route::get('/athletes', [AdminAthleteController::class, 'index'])->name('athletes.index');
    Route::get('/athletes/create', [AdminAthleteController::class, 'create'])->name('athletes.create');
    Route::post('/athletes', [AdminAthleteController::class, 'store'])->name('athletes.store');
    Route::get('/athletes/{athlete}', [AdminAthleteController::class, 'show'])->name('athletes.show');
    Route::post('/athletes/{athlete}/approve', [AdminAthleteController::class, 'approve'])->name('athletes.approve');
    Route::post('/athletes/{athlete}/reject', [AdminAthleteController::class, 'reject'])->name('athletes.reject');
    Route::delete('/athletes/{athlete}', [AdminAthleteController::class, 'destroy'])->name('athletes.destroy');

    // Departments & Programs management
    Route::resource('departments', AdminDepartmentController::class)->except(['create', 'edit', 'show']);
    Route::resource('programs', AdminProgramController::class)->except(['create', 'edit', 'show']);

    // Sports management
    Route::resource('sports', AdminSportController::class)->except(['create', 'edit', 'show']);

    // Teams management
    Route::resource('teams', AdminTeamController::class);
    Route::post('/teams/{team}/athletes', [AdminTeamController::class, 'addAthlete'])->name('teams.addAthlete');
    Route::delete('/teams/{team}/athletes/{athlete}', [AdminTeamController::class, 'removeAthlete'])->name('teams.removeAthlete');

    // Events management
    Route::resource('events', AdminEventController::class);
    Route::get('/events/{event}/enroll-teams', [AdminEventController::class, 'enrollTeams'])->name('events.enrollTeams');
    Route::post('/events/{event}/generate-schedule', [AdminEventController::class, 'generateSchedule'])->name('events.generateSchedule');
    Route::get('/events/{event}/standings', [StandingsController::class, 'show'])->name('events.standings');

    // Games management
    Route::get('/games/{game}/score', [AdminGameController::class, 'scoreForm'])->name('games.score');
    Route::post('/games/{game}/score', [AdminGameController::class, 'storeScore'])->name('games.storeScore');

    // Equipment management
    Route::resource('equipment', AdminEquipmentController::class);

    // Announcements management
    Route::resource('announcements', AdminAnnouncementController::class);

    // Reports and analytics
    Route::get('/reports', [AdminReportController::class, 'athleteReport'])->name('reports.index');
    Route::get('/reports/athletes/pdf', [AdminReportController::class, 'exportAthletesPDF'])->name('reports.athletes.pdf');
    Route::get('/reports/athletes/excel', [AdminReportController::class, 'exportAthletesExcel'])->name('reports.athletes.excel');
    Route::get('/reports/results', [AdminReportController::class, 'resultsReport'])->name('reports.results');
    Route::get('/reports/results/{event}/pdf', [AdminReportController::class, 'exportResultsPDF'])->name('reports.results.pdf');
    Route::get('/reports/equipment', [AdminReportController::class, 'equipmentReport'])->name('reports.equipment');
    Route::get('/reports/equipment/pdf', [AdminReportController::class, 'exportEquipmentPDF'])->name('reports.equipment.pdf');
    Route::get('/reports/equipment/excel', [AdminReportController::class, 'exportEquipmentExcel'])->name('reports.equipment.excel');
});

// ===== COACH ROUTES =====
Route::middleware(['auth', 'verified', 'role.coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [CoachDashboardController::class, 'index'])->name('dashboard');
    Route::get('/team', [CoachTeamController::class, 'index'])->name('team.index');

    // Games management
    Route::get('/games/{game}/score', [CoachGameController::class, 'scoreForm'])->name('games.score');
    Route::post('/games/{game}/score', [CoachGameController::class, 'storeScore'])->name('games.storeScore');
});

// ===== ATHLETE ROUTES =====
Route::middleware(['auth', 'verified', 'role.athlete'])->prefix('athlete')->name('athlete.')->group(function () {
    Route::get('/dashboard', [AthleteDashboardController::class, 'index'])->name('dashboard');

    // Athlete profile
    Route::get('/profile', [AthleteProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/create', [AthleteProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [AthleteProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [AthleteProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AthleteProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
