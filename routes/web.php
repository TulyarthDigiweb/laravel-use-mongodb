<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LeaveController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [UserController::class, 'index'])->name('users.index');

Route::get('/create', [UserController::class, 'create'])->name('users.create');

Route::post('/store', [UserController::class, 'store'])->name('users.store');

Route::get('/edit/{id}', [UserController::class, 'edit'])->name('users.edit');

Route::post('/update/{id}', [UserController::class, 'update'])->name('users.update');

Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');

Route::get('/leave/{user_id}', [LeaveController::class, 'create'])->name('leave.create');

Route::post('/leave/store', [LeaveController::class, 'store'])->name('leave.store');

Route::get('/leave-list/{user_id}', [LeaveController::class, 'userLeaves'])->name('leave.index');
