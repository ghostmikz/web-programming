<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/student');
});

// Part 1
Route::get('/student', [StudentController::class, 'index']);
Route::get('/student/{id}', [StudentController::class, 'show']);
Route::get('/search', [SearchController::class, 'index']);
Route::post('/search', [SearchController::class, 'search']);

// Part 2
Route::get('/account', [AccountController::class, 'index']);
Route::get('/account/{accountNumber}', [AccountController::class, 'show'])->whereNumber('accountNumber');
Route::get('/transaction', [TransactionController::class, 'index']);
Route::post('/transaction', [TransactionController::class, 'store']);
