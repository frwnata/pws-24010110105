<?php

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::post('login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::middleware('auth:api')->group(function () {

    // JWT Authentication
    Route::get('me', [AuthController::class, 'me']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Province
    Route::get('provinces', [ProvinceController::class, 'index']);
    Route::get('provinces/{province}', [ProvinceController::class, 'show']);

    Route::middleware('can:manage-provinces')->group(function () {
        Route::post('provinces', [ProvinceController::class, 'store']);
        Route::put('provinces/{province}', [ProvinceController::class, 'update']);
        Route::patch('provinces/{province}', [ProvinceController::class, 'update']);
        Route::delete('provinces/{province}', [ProvinceController::class, 'destroy']);
    });

    // City
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
    Route::get('cities', [CityController::class, 'index']);
    Route::get('cities/{city}', [CityController::class, 'show']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('cities', [CityController::class, 'store']);
        Route::put('cities/{city}', [CityController::class, 'update']);
        Route::patch('cities/{city}', [CityController::class, 'update']);
        Route::delete('cities/{city}', [CityController::class, 'destroy']);
    });

    // Restore City - admin only
    Route::post('cities/{id}/restore', [CityController::class, 'restore'])
        ->middleware('can:restore-regions');

    // District
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
    Route::get('districts', [DistrictController::class, 'index']);
    Route::get('districts/{district}', [DistrictController::class, 'show']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('districts', [DistrictController::class, 'store']);
        Route::put('districts/{district}', [DistrictController::class, 'update']);
        Route::patch('districts/{district}', [DistrictController::class, 'update']);
        Route::delete('districts/{district}', [DistrictController::class, 'destroy']);
    });

    // Restore District - admin only
    Route::post('districts/{id}/restore', [DistrictController::class, 'restore'])
        ->middleware('can:restore-regions');
});
