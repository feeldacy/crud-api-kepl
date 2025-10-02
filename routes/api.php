<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', RegisterController::class)->name('register');
Route::post('/login',LoginController::class)->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments');
    Route::post('/create-assignment', [AssignmentController::class, 'store'])->name('create-assignment');
    Route::put('/update-assignment/{id}', [AssignmentController::class, 'update'])->name('update-assignment');
    Route::delete('/delete-assignment/{id}', [AssignmentController::class, 'destroy'])->name('delete-assignment');
    Route::post('/logout', LogoutController::class)->name('logout');
});

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});
