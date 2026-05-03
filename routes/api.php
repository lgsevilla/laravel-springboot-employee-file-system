<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\EmployeeFileGatewayController;

Route::get('/users/{user}/employee-file', [EmployeeFileGatewayController::class, 'index']);
Route::post('/users/{user}/employee-file', [EmployeeFileGatewayController::class, 'store']);

Route::apiResource('users', UserController::class);
/*
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{user}', [UserController::class, 'update']);
Route::delete('/users/{user}', [UserController::class, 'destroy']);
*/
