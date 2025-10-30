<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;

// Alias yang diminta: akses /admin.php tanpa login
Route::get('/admin.php', [AdminController::class, 'dashboard'])->name('admin');

// Dashboard
Route::get('/', fn() => redirect()->route('admin'));
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

// Produk CRUD + export
Route::resource('products', ProductController::class)->parameters(['products' => 'product']);
Route::get('products-export/csv', [ProductController::class, 'exportCsv'])->name('products.export.csv');
