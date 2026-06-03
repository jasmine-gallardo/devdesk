<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//my first route
Route::get('/ping', function () {
    return response()-> json(['message' => 'pong']);
});

// Route::post('/register', [AuthController::class, 'register']); This threw an error saying AuthController doesn't exist
//likely because we are not using namepsacing, which is null by default in Laravel 8, and so we use the full path instead.
Route::post('/register', 'App\Http\Controllers\AuthController@register');
