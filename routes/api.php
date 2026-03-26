<?php

use App\Http\Controllers\AuthLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::prefix('/v1')->group( function () {

    Route::post('/auth/signup', [AuthLogin::class, 'signup']);
    Route::post('/auth/signin', [AuthLogin::class, 'signin']);
});
