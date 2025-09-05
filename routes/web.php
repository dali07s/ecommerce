<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

Route::get('/dashbord', [Controller::class, 'index'])->name('store.home');

Route::get('/about', [Controller::class, 'about'])->name('store.about');

Route::get('/men',[Controller::class, 'men'])->name('store.men');

Route::get('/women', [Controller::class, 'women'])->name('store.women');

Route::get('/contact', [Controller::class, 'contact'])->name('store.contact');

// ==============================================================================
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register', [AuthController::class, 'StoreNewUser'])->name('store.user');


Route::get('/', [AuthController::class, 'Login'])->name('login');
Route::post('/', [AuthController::class, 'LoginUser'])->name('login.user');

// ==============================================================================

// ==============================================================================
// Admin Routes
Route::get('/admin/women', [Controller::class, 'adminWomen'])->name('admin.women');

Route::get('/admin/men', [Controller::class, 'adminMen'])->name('admin.men');

Route::get('/admin/newshoe', [Controller::class, 'addnewshoe'])->name('admin.newshoe');

Route::delete('/admin/delete/', [Controller::class, 'destroy'])->name('admin.delete');
// ==============================================================================

Route::get('Cart/{id}',[CartController::class,'AddToCart'])->name('addtocart');
Route::delete('Cart/remove/{id}',[CartController::class,'remove_from_cart'])->name('cart.delete');
Route::post('Cart/update/{id}',[CartController::class,'updatequantity'])->name('update.quantity');

//====================================================================================

Route::get('order',[OrderController::class,'order'])->name('order');
Route::post('order',[OrderController::class,'orderbuy'])->name('order.buy');

