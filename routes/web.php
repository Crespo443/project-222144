<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LoginController::class, 'showLoginPage']);
Route::post('/', [LoginController::class, 'processLogin']);
Route::post('/logout', [LoginController::class, 'processLogout']);


Route::get('/register', [MenuController::class, 'showRegisterPage']);
Route::post('/register', [MenuController::class, 'processRegister']);

Route::put('/password', [MenuController::class, 'updateUserPassword']);

Route::get('/index', [MenuController::class, 'showPostsIndex']);
Route::get('/following', [MenuController::class, 'showFollowingPosts']);
Route::get('/my-posts', [MenuController::class, 'showMyPosts']);

Route::get('/post/create', [MenuController::class, 'showCreatePostPage']);
Route::post('/post/create', [MenuController::class, 'processCreatePost']);
Route::get('/post/{slug}', [MenuController::class, 'showEditPostPage']);
Route::post('/post/{post}', [MenuController::class, 'processUpdatePost']);
Route::delete('/post/{post}', [MenuController::class, 'processDeletePost']);
Route::get('/@{username}/{slug}', [MenuController::class, 'showPostDetail']);
Route::get('/@{username}/mypost/{slug}', [MenuController::class, 'showMyPostDetail']);


Route::get('/@{username}', [MenuController::class, 'showUserProfile']);
Route::get('/profile', [MenuController::class, 'showEditProfilePage']);



Route::get('/clap/{post}', [MenuController::class, 'processClap']);
Route::post('/post/{slug}/comments', [MenuController::class, 'processComment']);
Route::get('/follow/{username}', [MenuController::class, 'processFollow']);


Route::get('/admin/dashboard', [MenuController::class, 'showAdminDashboard']);
Route::get('/admin/users', [MenuController::class, 'showAdminUsers']);
Route::get('/admin/posts', [MenuController::class, 'showAdminPosts']);
Route::get('/admin/comments', [MenuController::class, 'showAdminComments']);

