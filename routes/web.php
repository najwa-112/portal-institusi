<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPortalController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'newsShow'])->name('news.show');
