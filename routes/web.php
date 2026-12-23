<?php

use App\Http\Controllers\SandaController;
use Illuminate\Support\Facades\Route;

Route::view('happynewyear', 'welcome');
Route::post('/sanda/bless', [SandaController::class, 'send'])->name('blessing.send');
