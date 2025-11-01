<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});


Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login_validate', AuthController::class . '@loginValidate');
Route::get('/subscriptions', AuthController::class . '@subscriptions')->name('subscriptions')->middleware('auth');
Route::get('/new_subscription', AuthController::class . '@newSubscription')->name('new_subscription')->middleware('auth');
Route::post('/create_subscription', AuthController::class . '@createSubscription')->name('create_subscription')->middleware('auth');
Route::post('/cancel_subscription/{id}', AuthController::class . '@cancelSubscription')->name('cancel_subscription')->middleware('auth');
Route::get('/logout', AuthController::class . '@logout')->name('logout');