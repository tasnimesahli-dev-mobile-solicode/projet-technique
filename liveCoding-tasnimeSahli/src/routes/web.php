<?php

use App\Http\Controllers\CalculatriceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/calculatrice' , [CalculatriceController::class , 'index']);
