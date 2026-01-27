<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LoginController::class, 'showLoginPage']);
Route::post('/', [LoginController::class, 'processLogin']);
Route::post('/logout', [MenuController::class, 'processLogout']);

Route::get('/register', [RegisterController::class, 'showRegisterPage']);
Route::post('/register', [RegisterController::class, 'processRegister']);

Route::middleware(['cekRole:user'])->group(function () {
    Route::get('/index', [MenuController::class, 'showPostsIndex']);
    Route::get('/following', [MenuController::class, 'showFollowingPosts']);
    Route::get('/my-posts', [MenuController::class, 'showMyPosts']);
    Route::get('/post/create', [MenuController::class, 'showCreatePostPage']);
    Route::post('/post/create', [MenuController::class, 'processCreatePost']);
    Route::get('/post/{slug}', [MenuController::class, 'showEditPostPage']);
    Route::post('/post/{post}', [MenuController::class, 'processUpdatePost']);
    Route::delete('/post/{post}', [MenuController::class, 'processDeletePost']);

    Route::post('/password', [ProfileController::class, 'processUpdatePassword']);
    Route::get('/profile', [ProfileController::class, 'showEditProfilePage']);
    Route::post('/profile', [ProfileController::class, 'processUpdateProfile']);
    Route::delete('/profile', [ProfileController::class, 'processDeleteAccount']);

    Route::get('/clap/{post}', [MenuController::class, 'processClap']);
    Route::post('/post/{slug}/comments', [MenuController::class, 'processComment']);
    Route::get('/follow/{username}', [MenuController::class, 'processFollow']);
});


Route::middleware(['cekRole:admin'])->group(function () {
    Route::get('/admin/dashboard', [MenuController::class, 'showAdminDashboard']);
    Route::get('/admin/users', [MenuController::class, 'showAdminUsers']);
    Route::get('/admin/posts', [MenuController::class, 'showAdminPosts']);
    Route::get('/admin/comments', [MenuController::class, 'showAdminComments']);
    Route::delete('/admin/users/{id}', [MenuController::class, 'processAdminDeleteUser']);
    Route::delete('/admin/posts/{id}', [MenuController::class, 'processAdminDeletePost']);
    Route::delete('/admin/comments/{id}', [MenuController::class, 'processAdminDeleteComment']);
});

Route::get('/@{username}/{slug}', [MenuController::class, 'showPostDetail']);
Route::get('/@{username}', [MenuController::class, 'showUserProfile']);
