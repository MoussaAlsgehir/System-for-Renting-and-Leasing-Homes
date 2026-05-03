<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\PageController;

Route::get('/', [PageController::class, 'login'])->name('admin.login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/login', [PageController::class, 'loginPost'])->name('login.post');
    Route::post('/logout', [PageController::class, 'logout'])->name('logout');
//
        Route::middleware(['auth', 'checkrole:admin'])->group(function () {
        Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
        Route::get('/user_details/{id}', [PageController::class, 'user_details'])->name('user_details');
    });
});
