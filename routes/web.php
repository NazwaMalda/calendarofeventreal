<?php

use App\Http\Controllers\DashboardCalendarController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\InputCalendarController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\SettingController;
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
Route::middleware('auth')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::post('store_change_password', [HomeController::class, 'store_change_password'])->name('store_change_password');
    Route::post('store_change_profile', [HomeController::class, 'store_change_profile'])->name('store_change_profile');
    Route::resource('/setting/user', UserController::class);
    Route::get('/table/user', [UserController::class, 'dataTable'])->name('table.user');
    Route::resource('/setting/menu', MenuController::class);
    Route::get('/table/menu', [MenuController::class, 'dataTable'])->name('table.menu');
    Route::resource('/setting/rule', RuleController::class);
    Route::get('/table/rule', [RuleController::class, 'dataTable'])->name('table.rule');
    Route::resource('/setting/slide', SlideController::class);
    Route::get('/table/slide', [SlideController::class, 'dataTable'])->name('table.slide');
    Route::resource('/dashboard/calendar', DashboardCalendarController::class);
    Route::get('/table/calendar', [DashboardCalendarController::class, 'dataTable'])->name('table.calendar');
    Route::get('storage/{filename}', function ($filename) {
        $path = storage_path('public/' . $filename);

        if (!File::exists($path)) {
            abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $response = Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    });
    Route::resource('/setting/input_calendar', InputCalendarController::class);
    Route::get('/table/input_calendar', [InputCalendarController::class, 'dataTable'])->name('table.input_calendar');
    Route::get('/dashboard/calendar', [DashboardCalendarController::class, 'index'])->name('dashboard_calendar.index');
    Route::resource('directory', DirectoryController::class);
    Route::get('download', [DirectoryController::class,'getDownload']);
    Route::get('file', [DirectoryController::class,'showfile']);
    Route::get('settings', [SettingController::class,'index']);
});
