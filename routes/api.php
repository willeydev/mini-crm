<?php

use App\Http\Controllers\Api\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::apiResource('contacts', ContactController::class);
Route::post('contacts/{id}/process-score', [ContactController::class, 'processScore']);
