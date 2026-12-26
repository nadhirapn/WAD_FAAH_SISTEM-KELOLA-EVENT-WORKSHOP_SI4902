<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventApiController;

// Route bawaan Laravel Sanctum
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// REST API CRUD Master Event
Route::apiResource(
    'pengelolaan_event',
    EventApiController::class
);
