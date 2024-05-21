<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\EventController;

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

Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');


    Route::get('/dashboard/', 'dashboard')->name('dashboard');
    Route::get('/dashboard/events', [EventController::class,'index'])->name('events');
    Route::post('/dashboard/events', [EventController::class,'store'])->name('events.store');

    // Route::get('/dashboard/user-request', 'dashboard')->name('dashboard');
    // Route::get('/dashboard/profile', 'dashboard')->name('dashboard');
    Route::post('/logout', 'logout')->name('logout');
});