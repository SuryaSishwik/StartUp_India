<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminInvestmentController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FounderPortalController;
use App\Http\Controllers\InvestorPortalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StartupController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerCreate'])->name('register');
    Route::post('/register', [AuthController::class, 'registerStore'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', PortalController::class)->name('portal');
    Route::get('/portal', PortalController::class)->name('portal.redirect');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'password'])->name('settings.password');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/statistics', [DashboardController::class, 'statistics'])->name('dashboard.statistics');
    Route::get('/admin/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::get('/admin/investments', [AdminInvestmentController::class, 'index'])->name('admin.investments.index');
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/startups/{startup}/approve', [StartupController::class, 'approve'])->name('startups.approve');
    Route::patch('/startups/{startup}/reject', [StartupController::class, 'reject'])->name('startups.reject');
    Route::resource('/startups', StartupController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/startups.csv', [ReportController::class, 'startupsCsv'])->name('reports.startups.csv');
    Route::get('/reports/sectors.csv', [ReportController::class, 'sectorsCsv'])->name('reports.sectors.csv');
});

Route::middleware(['auth', 'role:founder'])->prefix('founder')->name('founder.')->group(function () {
    Route::get('/dashboard', [FounderPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/applications', [FounderPortalController::class, 'applications'])->name('applications');
    Route::get('/applications/create', [FounderPortalController::class, 'create'])->name('applications.create');
    Route::post('/applications', [FounderPortalController::class, 'store'])->name('applications.store');
    Route::get('/applications/{startup}', [FounderPortalController::class, 'show'])->name('applications.show');
    Route::get('/applications/{startup}/edit', [FounderPortalController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{startup}', [FounderPortalController::class, 'update'])->name('applications.update');
    Route::post('/pledges/{interest}/accept', [FounderPortalController::class, 'acceptPledge'])->name('pledges.accept');
    Route::post('/pledges/{interest}/reject', [FounderPortalController::class, 'rejectPledge'])->name('pledges.reject');
    Route::get('/resources', [FounderPortalController::class, 'resources'])->name('resources');
});

Route::middleware(['auth', 'role:investor'])->prefix('investor')->name('investor.')->group(function () {
    Route::get('/dashboard', [InvestorPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/opportunities', [InvestorPortalController::class, 'opportunities'])->name('opportunities');
    Route::post('/opportunities/{startup}/interest', [InvestorPortalController::class, 'expressInterest'])->name('opportunities.interest');
    Route::get('/watchlist', [InvestorPortalController::class, 'watchlist'])->name('watchlist');
});
