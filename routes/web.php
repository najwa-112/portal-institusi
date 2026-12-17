<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudentAchievementController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPortalController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'newsShow'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', PostController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('pages', PageController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::resource('hero-slides', HeroSlideController::class)->except('show');
        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::resource('site-links', SiteLinkController::class)->except('show');
        Route::resource('student-achievements', StudentAchievementController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
    });
});
