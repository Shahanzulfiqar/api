<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;

Route::apiResource('manufacturers', ManufacturerController::class);
Route::apiResource('brands', BrandController::class);
Route::apiResource('products', ProductController::class);
