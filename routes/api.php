<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/employees', [EmployeeController::class, 'index']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->whereNumber('id');
Route::post('/employees/{id}/archive', [EmployeeController::class, 'archive'])->whereNumber('id');
