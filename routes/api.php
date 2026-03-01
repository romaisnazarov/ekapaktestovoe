<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/product', [ProductController::class, 'index']);
Route::apiResource('order', OrderController::class)
    ->except(['create', 'destroy', 'edit', 'update']);
Route::patch('order/{id}/status', [OrderController::class, 'updateStatus']);
