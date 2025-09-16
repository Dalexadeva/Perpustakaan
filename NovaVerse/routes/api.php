<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\AdminController;

// Auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Public book routes
Route::get('books', [BookController::class, 'index']);
Route::get('books/{id}', [BookController::class, 'show']);

// Protected routes
Route::middleware(['auth:api'])->group(function () {
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);

    // User borrowing
    Route::post('borrow', [BorrowController::class, 'borrow']);
    Route::put('return/{id}', [BorrowController::class, 'return']);
    Route::get('my-borrows', [BorrowController::class, 'myBorrows']);

    // Favorites
    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::post('favorites/toggle', [FavoriteController::class, 'toggle']);

    // Rating
    Route::post('rate', [RatingController::class, 'rate']);
    Route::get('rating/{bookId}', [RatingController::class, 'getUserRating']);

    // Comments
    Route::post('comments', [CommentController::class, 'store']);
    Route::get('comments/{bookId}', [CommentController::class, 'getComments']);
    Route::post('comments/{id}/like', [CommentController::class, 'likeToggle']);

    // Admin routes
    Route::middleware(['admin'])->group(function () {
        Route::prefix('admin')->group(function () {
            // Dashboard stats
            Route::get('dashboard', [AdminController::class, 'dashboard']);

            // Books management
            Route::get('books', [BookController::class, 'adminIndex']);
            Route::get('books/{id}', [BookController::class, 'adminShow']);
            Route::post('books', [BookController::class, 'store']);
            Route::put('books/{id}', [BookController::class, 'update']);
            Route::delete('books/{id}', [BookController::class, 'destroy']);

            // Borrowing management
            Route::get('borrows', [BorrowController::class, 'allBorrows']);
            Route::put('borrows/{id}/approve', [BorrowController::class, 'approve']);
            Route::put('borrows/{id}/return', [BorrowController::class, 'adminReturn']);
        });
    });
});