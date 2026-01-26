<?php

use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/cars', [CarController::class, 'index'])->name('car');
Route::get('/create', [CarController::class, 'create'])->name('create');
Route::post('/store', [CarController::class, 'store'])->name('store');
Route::get('/edit/{car}', [CarController::class, 'edit'])->name('edit');
Route::post('/update/{car}',[CarController::class, 'update'])->name('update');
Route::post('/destroy/{car}',[CarController::class, 'destroy'])->name('destroy');
