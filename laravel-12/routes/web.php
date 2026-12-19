<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('products.index');
// })->name('home');

Route::get('dashboard', DashboardController::class)->name('dashboard');

Route::resource('products', ProductController::class)->except(['create', 'edit']);
Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');

Route::resource('categories', CategoryController::class)->except(['create', 'edit']);
Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');

Route::resource('members', MemberController::class)->except(['create', 'edit']);
Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');

Route::resource('users', UserController::class)->except(['create', 'edit']);
Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');

Route::prefix('transactions')->group(function (): void {
    Route::get('order', [OrderController::class, 'index'])->name('orders.index');
    Route::post('order', [OrderController::class, 'store'])->name('orders.store');
    Route::get('order/{order}', [OrderController::class, 'show'])->name('orders.show');
});
Route::get('api/orders/products', [OrderController::class, 'productsApi'])->name('orders.products.api');

Route::get('reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
Route::get('api/reports/transactions', [ReportController::class, 'transactionsApi'])->name('reports.transactions.api');
