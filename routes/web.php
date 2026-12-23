<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SandaController;
use App\Models\Sanda;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::view('happynewyear', 'welcome');
Route::post('/sanda/bless', [SandaController::class, 'send'])->name('blessing.send');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalEmployees' => User::count() - 1,
            'mySandas' => Sanda::where('user_id', auth()->id())->count(),
        ]);
    })->name('dashboard');

    Route::get('/sanda/select', [SandaController::class, 'create'])->name('sanda.select');
    Route::post('/sanda/select', [SandaController::class, 'store'])->name('sanda.store');
    Route::get('/sanda/view', [SandaController::class, 'index'])->name('sanda.view');
});
