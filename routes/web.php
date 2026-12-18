<?php

use App\Http\Controllers\ComputerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExtraRepairController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('customers', CustomerController::class);
Route::resource('computers', ComputerController::class);
Route::patch('computers/{computer}/complete', [ComputerController::class, 'complete'])->name('computers.complete');
Route::patch('computers/{computer}/pick-up', [ComputerController::class, 'pickUp'])->name('computers.pickUp');
Route::get('computers/{computer}/receipt', [ComputerController::class, 'receipt'])->name('computers.receipt');

Route::post('computers/{computer}/extra-repairs', [ExtraRepairController::class, 'store'])->name('extra-repairs.store');
Route::delete('extra-repairs/{extraRepair}', [ExtraRepairController::class, 'destroy'])->name('extra-repairs.destroy');
