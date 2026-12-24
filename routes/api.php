<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello', function(){
    return $request->json([
        'success' => true,
        'message' => 'Welcome to Laravel Api'
    ]);
});