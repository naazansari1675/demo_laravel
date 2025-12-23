<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\menuController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\LoginController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/contact', [contactController::class, 'contact_view'])->name('contact');
Route::post('/contact', [contactController::class, 'contact'])->name('contact');
Route::get('/menu', [menuController::class, 'menu'])->name('menu');
Route::post('/register', [registerController::class, 'register'])->name('register');
Route::get('/register', [registerController::class, 'register_view'])->name('register');
Route::get('/login', [LoginController::class, 'login_view'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');