<?php

use App\Http\Controllers\AdventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdventController::class, 'index'])->name('advent.index');
Route::get('/games/{day}', [AdventController::class, 'show'])
    ->whereNumber('day')
    ->middleware('throttle:60,1')
    ->name('games.show');
