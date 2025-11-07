<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('');

Route::post('/login',[AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);


Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::get('/me', [AuthController::class, 'me']);
});


Route::middleware('auth:api')->group(function () {

    Route::get('/index',[DashboardController::class,'index']);

    Route::post('/store',[DashboardController::class,'store']);

    Route::get('/user/{id}',[DashboardController::class,'show']);

    Route::put('/update/{id}',[DashboardController::class,'update']);
    
    Route::delete('/delete/{id}',[DashboardController::class,'destroy']);
});