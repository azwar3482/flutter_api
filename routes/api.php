<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route sederhana
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'status' => 'success'
    ]);
});

// Route untuk User API
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);           // GET /api/users
    Route::post('/', [UserController::class, 'store']);          // POST /api/users
    Route::get('/{id}', [UserController::class, 'show']);        // GET /api/users/1
    Route::put('/{id}', [UserController::class, 'update']);      // PUT /api/users/1
    Route::patch('/{id}', [UserController::class, 'update']);    // PATCH /api/users/1
    Route::delete('/{id}', [UserController::class, 'destroy']);  // DELETE /api/users/1
});