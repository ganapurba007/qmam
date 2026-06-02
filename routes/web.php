<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



// Route::get('/dashboard', function () {
//     return view('layouts.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/home', function () {
    return view('customer.home');
})->name('home');
Route::get('/menu', function () {
    return view('customer.menu');
})->name('menu');
Route::get('/cart', function () {
    return view('customer.cart');
})->name('cart');


Route::middleware('auth')->group(function () {
    // Route::get('/', function () {
    //     return view('layouts.dashboard');
    // });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
