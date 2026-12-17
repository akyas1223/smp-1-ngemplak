<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SchoolActivityController;
use App\Http\Controllers\Admin\SchoolFacilityController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/guru', [PublicController::class, 'teachers'])->name('teachers');
Route::get('/berita', [PublicController::class, 'posts'])->name('posts');
Route::get('/berita/{slug}', [PublicController::class, 'postDetail'])->name('posts.detail');
Route::get('/galeri', [PublicController::class, 'galleries'])->name('galleries');
Route::get('/prestasi', [PublicController::class, 'achievements'])->name('achievements');
Route::get('/ekstrakurikuler', [PublicController::class, 'extracurriculars'])->name('extracurriculars');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
Route::post('/kontak', [PublicController::class, 'storeContactMessage'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesan-pengunjung', [ContactMessageController::class, 'index'])->name('contact-messages.index');

    // Kelola Profil Sekolah
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // CRUD Berita & Pengumuman
    Route::resource('posts', PostController::class)->except(['show']);

    // CRUD Prestasi & Ekstrakurikuler
    Route::resource('activities', SchoolActivityController::class)->except(['show']);

    // CRUD Fasilitas Sekolah
    Route::resource('facilities', SchoolFacilityController::class)->except(['show']);

    // CRUD Guru & Staf
    Route::resource('teachers', TeacherController::class)->except(['show']);

    // CRUD Galeri
    Route::resource('galleries', GalleryController::class)->except(['show']);
});
