<?php

use App\Http\Controllers\TemanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/teman', [TemanController::class, 'index'])->name("listteman");
Route::get('/produk', [ProductController::class, 'index'])->name("listproduk");
Route::get('/produk/{id}', [ProductController::class, 'detail'])->name('detailproduk');
Route::get('/temandetail/{id}', [TemanController::class, 'detail'])->name("detailteman");
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
// Route::post('/login', [AuthController::class, 'login'])->name('login.process');
// Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
// Route login
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
// Route::post('/login', [AuthController::class, 'login'])->name('login.process');
// Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// // Route yang hanya bisa diakses setelah login
// Route::middleware('haruslogin')->group(function () {
//     Route::get('/', function () {
//         return view('welcome');
//     });
//     Route::get('/about', function () {
//         return view('about');
//     });
//     Route::get('/teman', [TemanController::class, 'index'])->name('listteman');
//     Route::get('/produk', [ProductController::class, 'index'])->name('listproduk');
// });