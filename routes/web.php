<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\QrController;
use Illuminate\Support\Facades\Route;




Route::middleware('role:admin')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('items', ItemController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('employees', EmployeeController::class);
});

Route::middleware('role:admin|cashier|chef')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::get('/dashboard/orders', [DashboardController::class, 'orders'])->name('dashboard.orders');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::resource('items', ItemController::class);
    Route::put('items/updateStatus/{id}', [ItemController::class, 'updateStatus'])->name('items.updateStatus');
    Route::resource('orders', OrderController::class);
});

Route::middleware('role:admin|cashier')->group(function () {
    Route::post('orders/settlement/{id}', [OrderController::class, 'settlement'])->name('orders.settlement');
    Route::get('/qr/print-all', [QrController::class, 'printAll'])
        ->name('qr.printAll');
    Route::resource('qr', QrController::class);
    Route::put('qr/updateStatus/{id}', [QrController::class, 'updateStatus'])->name('qr.updateStatus');
    Route::get('/qr/{id}/print', [QrController::class, 'print'])
        ->name('qr.print');
});

Route::middleware('role:chef')->group(function () {
    Route::post('orders/cooked/{id}', [OrderController::class, 'cooked'])->name('orders.cooked');
});

Route::get('/home', [TableController::class, 'index'])->name('home');
Route::get('/', [TableController::class, 'index'])->name('home');

Route::middleware('tableSession')->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/cart', [MenuController::class, 'cart'])->name('cart');
    Route::post('/cart/add', [MenuController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [MenuController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove', [MenuController::class, 'remove'])
        ->name('cart.remove');
    Route::get('/checkout', [MenuController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/store', [MenuController::class, 'storeOrder'])->name('checkout.store');
    Route::get('/checkout/success/{orderId}', [MenuController::class, 'checkoutSuccess'])->name('checkout.success');
});

Route::get('/tables', [TableController::class, 'index'])
    ->name('tables.index');

// Route::get('/menu', [CustomerController::class, 'menu'])
//     ->name('customer.menu');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
