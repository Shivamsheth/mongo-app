<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('create-post',[PostController::class,'store']);
Route::get('posts',[PostController::class,'index']);
Route::put('update-post/{id}',[PostController::class,'update']);
Route::delete('delete-post/{id}',[PostController::class,'destroy']);
Route::get('show-post/{id}',[PostController::class,'show']);

