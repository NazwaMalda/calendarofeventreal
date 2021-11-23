<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('home', [HomeController::class, 'index'])->name('home');
Route::post('store_change_password', [HomeController::class, 'store_change_password'])->name('store_change_password');
Route::post('store_change_profile', [HomeController::class, 'store_change_profile'])->name('store_change_profile');
Route::resource('/setting/user', UserController::class);
Route::get('/table/user', [UserController::class, 'dataTable'])->name('table.user');
