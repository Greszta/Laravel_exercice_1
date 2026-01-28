<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;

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
    return view('home');
});

Route::get('/home', [BusinessController::class, 'index']);
Route::get('/about', [BusinessController::class, 'about']);
Route::get('/contact', [BusinessController::class, 'contact']);
Route::get('/faq', [BusinessController::class, 'faq']);

Route::post('/contact', [BusinessController::class, 'contactSubmit']);