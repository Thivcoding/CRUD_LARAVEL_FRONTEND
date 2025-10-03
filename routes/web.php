<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('page.dashboard');
// });

Route::get('/dashboard', function () {
    return view('page.dashboard');
});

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

