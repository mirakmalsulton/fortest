<?php

use Illuminate\Support\Facades\Route;

Route::post('deposit', \App\Http\Controllers\DepositController::class);
Route::post('withdraw', \App\Http\Controllers\WithdrawController::class);
Route::post('transfer', \App\Http\Controllers\TransferController::class);
Route::get('balance/{user_id}', \App\Http\Controllers\BalanceController::class);
