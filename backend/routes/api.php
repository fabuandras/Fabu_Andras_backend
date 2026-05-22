<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/esemenyek', [EsemenyekController::class, 'index']);
Route::put('/esemeny', [EsemenyekController::class, 'update']);
Route::get('/kategoriak', [KategoriakController::classm, 'index']);
Route::delete('/esemenyek/{id}', [EsemenyekController::class, 'delete']);