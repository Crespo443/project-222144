<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/', [MenuController::class, 'showLoginPage']);
Route::post('/', [MenuController::class, 'processLogin']);
Route::post('/logout', [MenuController::class, 'processLogout']);

Route::get('/register', [MenuController::class, 'showRegisterPage']);
Route::post('/register', [MenuController::class, 'processRegister']);

Route::get('/forgot-password', [MenuController::class, 'showForgotPasswordPage']);
Route::post('/forgot-password', [MenuController::class, 'processForgotPassword']);
Route::post('/reset-password', [MenuController::class, 'processResetPassword']);

Route::put('/password', [MenuController::class, 'updateUserPassword']);

// Post Routes
Route::get('/index', [MenuController::class, 'showPostsIndex']);
Route::get('/following', [MenuController::class, 'showFollowingPosts']);
Route::get('/my-posts', [MenuController::class, 'showMyPosts']);

Route::get('/post/create', [MenuController::class, 'showCreatePostPage']);
Route::post('/post/create', [MenuController::class, 'processCreatePost']);
Route::get('/post/{slug}', [MenuController::class, 'showEditPostPage']);
Route::put('/post/{post}', [MenuController::class, 'processUpdatePost']);
Route::delete('/post/{post}', [MenuController::class, 'processDeletePost']);
Route::get('/@{username}/{slug}', [MenuController::class, 'showPostDetail']);

// Profile Routes
Route::get('/@{username}', [MenuController::class, 'showUserProfile']);
Route::get('/profile', [MenuController::class, 'showEditProfilePage']);
Route::patch('/profile', [MenuController::class, 'processUpdateProfile']);
Route::delete('/profile', [MenuController::class, 'processDeleteProfile']);

// Interaction Routes
Route::get('/clap/{post}', [MenuController::class, 'processClap']);
Route::post('/post/{slug}/comments', [MenuController::class, 'processComment']);
Route::get('/follow/{username}', [MenuController::class, 'processFollow']);

// Admin Routes
Route::get('/admin/dashboard', [MenuController::class, 'showAdminDashboard']);
Route::get('/admin/users', [MenuController::class, 'showAdminUsers']);
Route::get('/admin/posts', [MenuController::class, 'showAdminPosts']);
Route::get('/admin/comments', [MenuController::class, 'showAdminComments']);
Route::delete('/admin/users/{user}', [MenuController::class, 'processAdminDeleteUser']);
Route::delete('/admin/posts/{post}', [MenuController::class, 'processAdminDeletePost']);
Route::delete('/admin/comments/{comment}', [MenuController::class, 'processAdminDeleteComment']);
