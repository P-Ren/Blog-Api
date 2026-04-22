<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Register User

Route::post('register',[AuthController::class,'register']);

//Login User

Route::post('login', [AuthController::class,'login'])->middleware(EnsureTokenIsValid::class);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

//Logout User

Route::post('logout', [AuthController::class,'logout'])->middleware('auth:sanctum');

//Post Route
Route::get('posts',[PostController::class,'index']); 
Route::post('posts',[PostController::class,'store']); 
Route::post('posts/{id}',[PostController::class,'update']);
Route::delete('posts/{id}',[PostController::class,'destroy']);

//1|m0AdC86sREEgBrBRotDGkG6xLSlD8bXi1cqTvnEfda8134b2
//1|m0AdC86sREEgBrBRotDGkG6xLSlD8bXi1cqTvnEfda8134b2