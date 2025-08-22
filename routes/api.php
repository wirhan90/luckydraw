<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LuckyDrawController;

Route::prefix('lucky-draw')->group(function () {
    Route::get('/random-participant', [LuckyDrawController::class, 'getRandomParticipant']);
    Route::post('/draw', [LuckyDrawController::class, 'draw']);
    Route::post('/reset-winner/{winner}', [LuckyDrawController::class, 'resetWinner']);
    Route::post('/reset-all', [LuckyDrawController::class, 'resetAll']);
});
