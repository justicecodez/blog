<?php

use App\Http\Controllers\Auth\Admin\AdminController as AuthAdminController;
use App\Http\Controllers\Guest\Admin\AdminController as GuestAdminController;
use Illuminate\Support\Facades\Route;

// admin Routes
Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
], function () {

    Route::group([
        'middleware' => 'auth',
    ], function () {
        // auth admin route
        Route::get('/dashboard', [AuthAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/post', [AuthAdminController::class, 'getPost'])->name('get.post');
        Route::get('/post/delete/{id}', [AuthAdminController::class, 'deletePost'])->name('delete.post');
        Route::get('/post/edit/{id}', [AuthAdminController::class, 'editPost'])->name('edit.post');
        Route::get('/logout', function () {
            session()->flush();

            return redirect()->route('admin.login');
        })->name('logout');

        Route::post('/post', [AuthAdminController::class, 'post'])->name('post');
        Route::post('/edit', [AuthAdminController::class, 'updatePost'])->name('edit');
    });

    Route::group([
        'middleware' => 'guest',
    ], function () {
        // unauthenticated admin route
        Route::get('/login', [GuestAdminController::class, 'index'])->name('login');
        Route::post('/login', [GuestAdminController::class, 'login'])->name('post.login');
    });
});
