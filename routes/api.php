<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;

Route::get('/test', function () {
    return response()->json(['status' => 'API loaded']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    // 🔐 Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // 📸 Posts
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);

    // 💬 Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);

    // ❤️ Likes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggleLike']);
});
