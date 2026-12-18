<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SommeController;
Route::get('/', function () {
    return 'Bienvenue';
});
Route::get('/somme/{x}/{y}', [SommeController::class, 'index']);