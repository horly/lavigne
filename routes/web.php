<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');

Route::get('/langue/{locale}', function (Request $request, string $locale): RedirectResponse {
    abort_unless(in_array($locale, ['fr', 'en'], true), 404);

    $request->session()->put('locale', $locale);

    return back();
})->name('language.switch');
