<?php
use App\Http\Controllers\BankController;

Route::get('/login', [BankController::class, 'loginPage']);
Route::post('/login', [BankController::class, 'login']);

Route::get('/open-account', [BankController::class, 'openAccountPage']);
Route::post('/open-account', [BankController::class, 'storeAccount']);
