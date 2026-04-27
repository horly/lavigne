<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
