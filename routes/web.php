<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Clínica Sanitas API Backend (new-api) is running',
        'status' => 'success',
        'time' => now()->toIso8601String()
    ]);
});
