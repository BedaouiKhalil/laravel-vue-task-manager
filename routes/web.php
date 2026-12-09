<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'dashboard']);

Route::get('departments/index', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('departments/create', [DepartmentController::class, 'create'])->name('departments.create');
Route::post('departments/store', [DepartmentController::class, 'store'])->name('departments.store');
Route::get('departments/edit/{id}', [DepartmentController::class, 'edit'])->name('departments.edit');
Route::post('departments/update/{id}', [DepartmentController::class, 'update'])->name('departments.update');
Route::post('departments/delete/{id}', [DepartmentController::class, 'delete'])->name('departments.delete');

Route::get('users/index', [UserController::class, 'index'])->name('users.index');
