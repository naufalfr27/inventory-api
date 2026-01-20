<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {

  Route::get('/items', [ItemController::class, 'index']);
  Route::get('/items/{item}', [ItemController::class, 'show']);

  Route::post('/loans', [LoanController::class, 'store']);
  Route::get('/loans', [LoanController::class, 'index']);
  Route::post('/loans/{loan}/return', [LoanController::class, 'returnItem']);

  Route::middleware(['role:admin'])->group(function () {
    Route::post('/items', [ItemController::class, 'store']);
    Route::post('/items/{item}', [ItemController::class, 'update']);
  });
});



