<?php

use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use Illuminate\Support\Facades\Route;

Route::apiResource('provinces', ProvinceController::class);

Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::apiResource('cities', CityController::class);

Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
Route::apiResource('districts', DistrictController::class);
