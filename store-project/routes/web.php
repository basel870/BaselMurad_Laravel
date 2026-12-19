<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard.index');
    })->name('dashboard');

    Route::get('products', [ProductController::class, 'index'])->name('products');
    Route::get('products/create', [ProductController::class, 'create'])->name('product_create');
    Route::post('products/store', [ProductController::class, 'store'])->name('product_store');
    Route::get('products/edit/{id}', [ProductController::class, 'edit'])->name('product_edit');
    Route::get('products/delete/{id}', [ProductController::class, 'destroy'])->name('product_delete');
    Route::patch('products/update/{id}', [ProductController::class, 'update'])->name('product_update');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories_create');
    Route::post('categories/store', [CategoryController::class, 'store'])->name('categories_store');
    Route::get('categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories_edit');
    Route::get('categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories_delete');
    Route::patch('categories/update/{id}', [CategoryController::class, 'update'])->name('categories_update');

    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');
});

// Front Page Routes

Route::get('/', [FrontController::class, 'index']);

Auth::routes();
