<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NetworkController;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\DonaturClientController;

Route::get('/', [DonaturClientController::class, 'index'])->name('donatur.index');
Route::post('/donatur/store', [DonaturClientController::class, 'store'])->name('donatur.store');