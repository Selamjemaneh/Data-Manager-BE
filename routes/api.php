<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

// get all Employee
Route::get('employees', [EmployeeController::class, 'getEmployee']);
// get by Employee Id
Route::get('employee/{id}', [EmployeeController::class, 'getEmployeeById']);
//add Employee
Route::post('addEmployee', [EmployeeController::class, 'addEmployee']);
// update Employee
Route::put('updateEmployee/{id}', [EmployeeController::class, 'updateEmployee']);
// delete Employee
Route::delete('deleteEmployee/{id}', [EmployeeController::class, 'deleteEmployee']);
