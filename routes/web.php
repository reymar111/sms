<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AthleteController as AdminAthleteController;
use App\Http\Controllers\Admin\SportController as AdminSportController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\MatchController as AdminMatchController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Coach\DashboardController as CoachDashboardController;
use App\Http\Controllers\Coach\TeamController as CoachTeamController;
use App\Http\Controllers\Coach\AthleteController as CoachAthleteController;
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\AthleteController as NurseAthleteController;
use App\Http\Controllers\Nurse\MedicalRecordController as NurseMedicalRecordController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\LeaderboardController as AdminLeaderboardController;
use App\Http\Controllers\Admin\SchoolYearController as AdminSchoolYearController;
use App\Http\Controllers\Public\PublicController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StandingsController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES (no auth) =====
Route::group([], function () {
    Route::get('/', [PublicController::class, 'home'])->name('public.home');
    Route::get('/schedule', [PublicController::class, 'schedule'])->name('public.schedule');
    Route::get('/standings', [PublicController::class, 'standings'])->name('public.standings');
    Route::get('/leaderboard', [PublicController::class, 'leaderboard'])->name('public.leaderboard');
    Route::get('/tally-board', [PublicController::class, 'tallyBoard'])->name('public.tallyBoard');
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

    // School Years management
    Route::resource('school-years', AdminSchoolYearController::class)->only(['index', 'store', 'destroy']);
    Route::post('/school-years/{school_year}/set-active', [AdminSchoolYearController::class, 'setActive'])->name('school-years.setActive');

    // Athletes management
    Route::get('/athletes', [AdminAthleteController::class, 'index'])->name('athletes.index');
    Route::get('/athletes/create', [AdminAthleteController::class, 'create'])->name('athletes.create');
    Route::post('/athletes', [AdminAthleteController::class, 'store'])->name('athletes.store');
    Route::get('/athletes/{athlete}', [AdminAthleteController::class, 'show'])->name('athletes.show');
    Route::get('/athletes/{athlete}/edit', [AdminAthleteController::class, 'edit'])->name('athletes.edit');
    Route::put('/athletes/{athlete}', [AdminAthleteController::class, 'update'])->name('athletes.update');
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

    // Games management (was Events)
    Route::resource('games', AdminGameController::class);
    Route::get('/games/{game}/enroll-teams', [AdminGameController::class, 'enrollTeams'])->name('games.enrollTeams');
    Route::post('/games/{game}/generate-schedule', [AdminGameController::class, 'generateSchedule'])->name('games.generateSchedule');
    Route::get('/games/{game}/standings', [StandingsController::class, 'show'])->name('games.standings');
    Route::get('/games/{game}/declare-winner', [AdminGameController::class, 'declareWinner'])->name('games.declareWinner');
    Route::post('/games/{game}/winner', [AdminGameController::class, 'storeWinner'])->name('games.winner');
    Route::delete('/games/{game}/winner', [AdminGameController::class, 'clearWinner'])->name('games.winner.clear');

    // Matches management (score entry, was Games)
    Route::get('/matches/{match}/score', [AdminMatchController::class, 'scoreForm'])->name('matches.score');
    Route::post('/matches/{match}/score', [AdminMatchController::class, 'storeScore'])->name('matches.storeScore');

    // Equipment management
    Route::resource('equipment', AdminEquipmentController::class);

    // Announcements management
    Route::resource('announcements', AdminAnnouncementController::class);

    // Users management (settings)
    Route::resource('users', AdminUserController::class)->except(['show']);

    // Leaderboard
    Route::get('/leaderboard', [AdminLeaderboardController::class, 'index'])->name('leaderboard.index');

    // Reports and analytics
    Route::get('/reports', [AdminReportController::class, 'athleteReport'])->name('reports.index');
    Route::get('/reports/athletes/pdf', [AdminReportController::class, 'exportAthletesPDF'])->name('reports.athletes.pdf');
    Route::get('/reports/athletes/excel', [AdminReportController::class, 'exportAthletesExcel'])->name('reports.athletes.excel');
    Route::get('/reports/results', [AdminReportController::class, 'resultsReport'])->name('reports.results');
    Route::get('/reports/results/{game}/pdf', [AdminReportController::class, 'exportResultsPDF'])->name('reports.results.pdf');
    Route::get('/reports/equipment', [AdminReportController::class, 'equipmentReport'])->name('reports.equipment');
    Route::get('/reports/equipment/pdf', [AdminReportController::class, 'exportEquipmentPDF'])->name('reports.equipment.pdf');
    Route::get('/reports/equipment/excel', [AdminReportController::class, 'exportEquipmentExcel'])->name('reports.equipment.excel');
});

// ===== COACH ROUTES =====
Route::middleware(['auth', 'verified', 'role.coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/dashboard', [CoachDashboardController::class, 'index'])->name('dashboard');

    // Team management
    Route::get('/team', [CoachTeamController::class, 'index'])->name('team.index');
    Route::get('/team/create', [CoachTeamController::class, 'create'])->name('team.create');
    Route::post('/team', [CoachTeamController::class, 'store'])->name('team.store');
    Route::get('/team/{team}/edit', [CoachTeamController::class, 'edit'])->name('team.edit');
    Route::put('/team/{team}', [CoachTeamController::class, 'update'])->name('team.update');
    Route::delete('/team/{team}', [CoachTeamController::class, 'destroy'])->name('team.destroy');
    Route::post('/team/{team}/athletes', [CoachTeamController::class, 'addAthlete'])->name('team.addAthlete');
    Route::delete('/team/{team}/athletes/{athlete}', [CoachTeamController::class, 'removeAthlete'])->name('team.removeAthlete');

    // Athlete creation (coach can create athletes for their program)
    Route::get('/athletes/create', [CoachAthleteController::class, 'create'])->name('athletes.create');
    Route::post('/athletes', [CoachAthleteController::class, 'store'])->name('athletes.store');

    // Schedule (read-only, coach's teams)
    Route::get('/schedule', [CoachDashboardController::class, 'schedule'])->name('schedule');

    // Standings (read-only, coach's teams)
    Route::get('/standings', [CoachDashboardController::class, 'standings'])->name('standings');
});

// ===== NURSE ROUTES =====
Route::middleware(['auth', 'verified', 'role.nurse'])->prefix('nurse')->name('nurse.')->group(function () {
    Route::get('/dashboard', [NurseDashboardController::class, 'index'])->name('dashboard');

    Route::get('/athletes', [NurseAthleteController::class, 'index'])->name('athletes.index');
    Route::get('/athletes/{athlete}', [NurseAthleteController::class, 'show'])->name('athletes.show');

    Route::put('/athletes/{athlete}/medical-record', [NurseMedicalRecordController::class, 'update'])
        ->name('medical-records.update');
    Route::post('/athletes/{athlete}/medical-record/documents', [NurseMedicalRecordController::class, 'storeDocument'])
        ->name('medical-records.documents.store');
    Route::delete('/medical-record/documents/{document}', [NurseMedicalRecordController::class, 'destroyDocument'])
        ->name('medical-records.documents.destroy');
});

require __DIR__.'/auth.php';
