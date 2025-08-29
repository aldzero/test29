<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarBrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarModelController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::group(['prefix' => 'cars', 'as' => 'cars'], function () {
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::get('/', [CarController::class, 'list']);
            Route::post('/', [CarController::class, 'create']);
            Route::put('/{id}', [CarController::class, 'update']);
            Route::delete('/{id}', [CarController::class, 'delete']);
        });

        Route::get('/brands', [CarBrandController::class, 'list']);
        Route::get('/models', [CarModelController::class, 'list']);
    });
});
