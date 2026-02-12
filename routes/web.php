<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game', [GameController::class, 'index'])->name('game');

// Route::get('/', function () {
//     return view('welcome');
// });
