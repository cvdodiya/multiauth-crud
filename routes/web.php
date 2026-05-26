<?php

use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProductController;

Route::get('/', function(){
    return view('welcome');
});

Route::get('/user/login', [UserAuthController::class, 'login'])->name('user.login');
Route::post('/user/authenticate', [UserAuthController::class, 'authenticate'])->name('user.authenticate');

Route::middleware('user')->group(function(){
    Route::get('/user/dashboard', [UserAuthController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');
});

Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/authenticate', [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');

Route::middleware('admin')->prefix('admin')->group(function(){
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::resource('products', ProductController::class);
});
