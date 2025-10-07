<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\DataController; 

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return ('Hello , Muhammad Fikri Putra Siswoyo | 70701240003');
});

Route::get('/user/{name?}', function ($name = 'Guest') {
    return "Nama Saya :  $name";
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/about', function () {
    return view('About', ['name' => 'Muhammad Fikri Putra Siswoyo']);
});

Route::get('/home', function () {
    return 'Halo, Ini adalah HomePage';
})->name('home.page');



Route::get('/form', [DataController::class ,'form']);
Route::post('/proses', [DataController::class ,'proses']);

Route::get('/registrasi', [DataController::class ,'registrasi']);
Route::post('/prosesRegis', [DataController::class ,'prosesRegis']);

Route::get('/homeTripTix', function () {
    return view('homeTripTix');
});

Route::get('/LoginTripTix', function () {
    return view('LoginTripTix');
})->name('LoginTripTix');;

Route::get('/RegisTripTix', function () {
    return view('RegisTripTix');
})->name('RegisTripTix');;

Route::get('/OrderTripTix', function () {
    return view('OrderTripTix');
})->name('OrderTripTix');;

Route::get('/PaymentTripTix', function () {
    return view('PaymentTripTix');
})->name('PaymentTripTix');;





















