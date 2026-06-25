<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MedicalServiceController;
use App\Http\Controllers\Api\AuthorizationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('services', MedicalServiceController::class);
Route::apiResource('authorizations', AuthorizationController::class);

