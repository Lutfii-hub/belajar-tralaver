<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/welcome2', [PageController::class, 'welcome2'])->name('welcome2');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('category.view');

Route::get('hello', function() {
    return 'Hello, World!';
}); 

Route::get('/belajar', function() {
    return '<h1>selamat datang</h1><p>ini adalah halaman belajar laravel</p>';
});