<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\PolicyController;
use App\Http\Controllers\Api\AddressController;


Route::post('/signin', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    
    Route::post('/prices/compare', [PriceController::class, 'compare']);

    
    Route::post('/policies', [PolicyController::class, 'store']);
    Route::get('/policies', [PolicyController::class, 'getPolicies']);
    Route::get('/policies/{policy}', [PolicyController::class, 'getPolicyDetails']);

  
    Route::get('/addresses/lookup', [AddressController::class, 'lookupAddress']);

    Route::post('/policies/{policy}/refresh', [PolicyController::class, 'refresh']);

    Route::get('/agency-report', [PolicyController::class, 'report']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // bonus
    Route::post('/policies/{policy}/documents', [PolicyController::class, 'uploadDocument']);

});