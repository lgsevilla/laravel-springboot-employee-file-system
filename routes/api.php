<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\EmployeeFileGatewayController;

Route::get('/users/{user}/employee-file', [EmployeeFileGatewayController::class, 'index']);

Route::apiResource('users', UserController::class);
