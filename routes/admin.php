<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InlineImageController;
use App\Http\Controllers\Admin\LegalServiceController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'web',
    'auth',
    'verified',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::get('/resources', [ResourceController::class, 'index'])->middleware('permission:resources.view')->name('resources.index');
        Route::post('/resources', [ResourceController::class, 'store'])->middleware('permission:resources.create')->name('resources.store');
        Route::patch('/resources/{resource}', [ResourceController::class, 'update'])->middleware('permission:resources.update')->name('resources.update');
        Route::delete('/resources/{resource}', [ResourceController::class, 'destroy'])->middleware('permission:resources.delete')->name('resources.destroy');

        Route::get('/services', [LegalServiceController::class, 'index'])->middleware('permission:pages.view')->name('services.index');
        Route::patch('/services/{service}', [LegalServiceController::class, 'update'])->middleware('permission:pages.update')->name('services.update');
        Route::post('/editor-images', InlineImageController::class)
            ->middleware('permission:pages.create|pages.update|resources.create|resources.update')
            ->name('editor-images.store');

        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('users.store');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->middleware('permission:users.view')
            ->name('users.show');

        Route::patch('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.update')
            ->name('users.update');

        Route::patch('/users/{user}/verify-email', [UserController::class, 'verifyEmail'])
            ->middleware('permission:users.update')
            ->name('users.verify-email');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware([
                'password.confirm',
                'permission:users.delete',
            ])
            ->name('users.destroy');
    });
