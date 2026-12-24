<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.index');

    // User Management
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

    // Product Management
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

    // Customer Management
    Route::get('/admin/customers', [CustomerController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.customers.index');

    Route::get('/admin/customers/create', [CustomerController::class, 'create'])
        ->middleware('role:admin')
        ->name('admin.customers.create');

    Route::post('/admin/customers', [CustomerController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.customers.store');

    Route::get('/admin/customers/{customer}/edit', [CustomerController::class, 'edit'])
        ->middleware('role:admin')
        ->name('admin.customers.edit');

    Route::put('/admin/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('role:admin')
        ->name('admin.customers.update');

    Route::delete('/admin/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('admin.customers.destroy');

    // Order Management
    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.orders.index');

    Route::get('/admin/orders/create', [OrderController::class, 'create'])
        ->middleware('role:admin')
        ->name('admin.orders.create');

    Route::post('/admin/orders', [OrderController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.orders.store');

    Route::get('/admin/orders/{order}', [OrderController::class, 'show'])
        ->middleware('role:admin')
        ->name('admin.orders.show');

    Route::get('/admin/orders/{order}/edit', [OrderController::class, 'edit'])
        ->middleware('role:admin')
        ->name('admin.orders.edit');

    Route::put('/admin/orders/{order}', [OrderController::class, 'update'])
        ->middleware('role:admin')
        ->name('admin.orders.update');
});
