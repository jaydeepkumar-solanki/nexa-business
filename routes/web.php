<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.index');

    Route::get('/admin/users', [UserController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.users.index');

    Route::get('/admin/users/create', [UserController::class, 'create'])
        ->middleware('role:admin')
        ->name('admin.users.create');

    Route::post('/admin/users', [UserController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('role:admin')
        ->name('admin.users.edit');

    Route::put('/admin/users/{user}', [UserController::class, 'update'])
        ->middleware('role:admin')
        ->name('admin.users.update');

    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('admin.users.destroy');

    Route::get('/admin/products', [ProductController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.products.index');

    Route::get('/admin/products/create', [ProductController::class, 'create'])
        ->middleware('role:admin')
        ->name('admin.products.create');

    Route::post('/admin/products', [ProductController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.products.store');

    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])
        ->middleware('role:admin')
        ->name('admin.products.edit');

    Route::put('/admin/products/{product}', [ProductController::class, 'update'])
        ->middleware('role:admin')
        ->name('admin.products.update');

    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('admin.products.destroy');
});
