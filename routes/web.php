<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Main Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/movies/{id}/download', [MovieController::class, 'download'])->name('movies.download');
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');
Route::post('/search', [MovieController::class, 'search'])->name('movies.search.post');

// Admin Authentication Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Panel Routes
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard.main');
Route::get('/admin/movies', [AdminController::class, 'movies'])->name('admin.movies');
Route::get('/admin/movies/create', [AdminController::class, 'createMovie'])->name('admin.movies.create');
Route::post('/admin/movies', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
Route::get('/admin/movies/{id}/edit', [AdminController::class, 'editMovie'])->name('admin.movies.edit');
Route::put('/admin/movies/{id}', [AdminController::class, 'updateMovie'])->name('admin.movies.update');
Route::delete('/admin/movies/{id}', [AdminController::class, 'deleteMovie'])->name('admin.movies.delete');
Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/downloads', [AdminController::class, 'downloads'])->name('admin.downloads');
Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');