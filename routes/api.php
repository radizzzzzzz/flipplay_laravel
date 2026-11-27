<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// [CRUD API] Mendaftarkan 5 endpoint standar: index, store, show, update, destroy
Route::apiResource('media', MediaController::class);

// [Custom Action] Endpoint pengelolaan relasi koleksi media milik user (get, attach, detach)
Route::get('/users/{user}/collection', [UserController::class, 'getCollection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
