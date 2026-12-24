<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello', function(){
    return response()->json([
        'success' => true,
        'message' => 'Welcome to Laravel Api'
    ]);
});

Route::get('products', [ProductController::class, 'index']);