<?php

use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
}); */

use App\Http\Controllers\PenjumlahanController;

Route::get('/home',[PenjumlahanController::class,'index']);

Route::post('/hitung',[PenjumlahanController::class,'hitung'])->name('hitung');

