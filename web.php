<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('salon');
});


Route::get('/contact', function () {
    return view('hair.contact');
});



Route::get('/booking', function () {
    return view('hair.booking');
});



Route::get('/edit', function () {
    return view('hair.edit');
});


Route::get('/news', function () {
    return view('news');
});


Route::get('/photosalon', function () {
    return view('photosalon');
});







Route::resource('bookings', BookingController::class); 
//this creates routes for all the different methods in the SubsController