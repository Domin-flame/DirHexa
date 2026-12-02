<?php

use App\Http\Controllers\{DepartmentController, EmployeeController};
use Illuminate\Support\Facades\Route;

Route::get('/employees', [EmployeeController::class, 'index']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->whereNumber('id');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->whereNumber('id');
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])->whereNumber('id');
Route::post('/employees/{id}/archive', [EmployeeController::class, 'archive'])->whereNumber('id');
Route::post('/employees/{id}/unarchive', [EmployeeController::class, 'unarchive'])->whereNumber('id');

Route::get('/departments', [DepartmentController::class, 'index']);
Route::post('/departments', [DepartmentController::class, 'store']);
Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->whereNumber('id');
