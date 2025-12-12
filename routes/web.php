<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RevisorController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [PostController::class, 'publicIndex'])->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::resource('posts', PostController::class);

    Route::get('/revisor/dashboard', [RevisorController::class, 'dashboard'])
        ->middleware('can:revisor')
        ->name('revisor.dashboard');

    Route::patch('/revisor/{post}/accept', [RevisorController::class, 'accept'])
        ->middleware('can:revisor')
        ->name('revisor.accept');

    Route::delete('/revisor/{post}/reject', [RevisorController::class, 'reject'])
        ->middleware('can:revisor')
        ->name('revisor.reject');
});

require __DIR__.'/auth.php';
