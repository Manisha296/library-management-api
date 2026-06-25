<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;

Route::middleware('api')->group(function () {
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories', [CategoryController::class, 'showCategories']);

Route::post('/books',[BookController::class, 'store']);
Route::get('/booksget',[BookController::class, 'bookget']);
Route::get('/bookswithcategory',[BookController::class, 'bookwithcategory']);


Route::post('/newuser', [UserController::class, 'newUser']);
Route::get('/showalluser', [UserController::class, 'showAllUser']);
Route::get('/showbyuserid/{id}', [UserController::class, 'showByUserId']);
Route::put('/updateuser/{id}', [UserController::class, 'updateUser']);
Route::delete('/destroyuser/{id}', [UserController::class, 'delete']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/user/dashboard/{id}',[UserController::class, 'dashboard']);
});
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/borrow', [BorrowController::class, 'BorrowBook']);
    Route::get('/borrowedbooks', [BorrowController::class, 'borrowedBooks']);

});
