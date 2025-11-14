<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/author/{slug}', [BlogController::class, 'author'])->name('blog.author');
Route::get('/search', [BlogController::class, 'search'])->name('blog.search');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Dashboard Routes
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
Route::post('/profile', [UserController::class, 'updateProfile']);

// Admin Authentication
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Routes
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/posts', [AdminController::class, 'posts'])->name('admin.posts');
Route::get('/admin/posts/create', [AdminController::class, 'createPost'])->name('admin.posts.create');
Route::get('/admin/posts/{id}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/comments', [AdminController::class, 'comments'])->name('admin.comments');
Route::get('/admin/ads', [AdminController::class, 'ads'])->name('admin.ads');
Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::get('/admin/media', [AdminController::class, 'media'])->name('admin.media');
Route::get('/admin/plugins', [AdminController::class, 'plugins'])->name('admin.plugins');
Route::get('/admin/themes', [AdminController::class, 'themes'])->name('admin.themes');