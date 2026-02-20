<?php

use App\Http\Controllers\CommerceController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('index');
// })->name("index-page");

Route::get('/', [CommerceController::class, "indexPage"])->name("index-page");




// Route::get('/show', function(){
//     return view('show');
// });

Route::get('/show/{card}', [CommerceController::class , "showPage"])->name("show-page");
Route::get('/product', [CommerceController::class, "productPage"])->name("product-page");
Route::get('/contact', [CommerceController::class, "contactPage"])->name("contact-page");

