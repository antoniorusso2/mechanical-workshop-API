<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return redirect('/v1');
});

Route::get('/v1', function (Request $request) {
    // return $request->user();
    return response()->json([
        'success' => true,
        'data' => [
            'name' => 'API v1',
            'description' => 'API for Mechanical workshop management',
            'status' => 'active',
            'date' => date('Y-m-d'),
            'time' => date('H:i:s'),
            'version' => '1.0.0',
        ]
    ]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
