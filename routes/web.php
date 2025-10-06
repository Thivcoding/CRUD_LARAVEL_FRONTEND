<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('page.dashboard');
// });


Route::controller(ProductsController::class)->group(function(){
    // home page
    Route::get('/','home')->name('home');

    Route::get('/view-Product','viewProduct')->name('show');
    Route::get('/show-form-add','showForm')->name('showForm');
    Route::post('/add-product','addProduct')->name('add');
    Route::delete('/delete-product/{id}','deleteProduct')->name('delete');
    Route::get('/edit-product/{id}','editProduct')->name('edit');
    Route::put('/updaet-product/{id}','updateProduct')->name('update');

});

Route::controller(UserController::class)->group(function(){
    Route::get('/login','ShowLogin')->name('login');
    Route::post('/login','login')->name('login');

    Route::get('/register','ShowRegister')->name('register');
    Route::post('/register','register')->name('register');
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[UserController::class,'renderDashboard']);
});

