<?php

use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', [WelcomeController::class, 'index']);

Route::prefix('documents')->group(function () {
    Route::post('/upload', [DocumentController::class, 'upload']);
    Route::post('/download', [DocumentController::class, 'download']);
    Route::delete('/delete', [DocumentController::class, 'delete']);
    Route::get('/list', [DocumentController::class, 'list']);
    Route::get('/exists', [DocumentController::class, 'exists']);
});
