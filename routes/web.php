<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PrizeController;
use App\Http\Controllers\LuckyDrawController;

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Lucky Draw Dashboard
Route::get('/dashboard', [LuckyDrawController::class, 'index'])->name('dashboard');

Route::get('/winners/export', [LuckyDrawController::class, 'exportWinners'])->name('winners.export');

// Participant Management
Route::resource('participants', ParticipantController::class);
Route::post('participants/import', [ParticipantController::class, 'import'])->name('participants.import');
Route::get('participants/export/excel', [ParticipantController::class, 'export'])->name('participants.export');

// Prize Management
Route::resource('prizes', PrizeController::class);
