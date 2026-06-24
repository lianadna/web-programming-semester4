<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pesepakbola_controller;

// Redirect root / ke route utama project
Route::get('/', function () {
    return redirect('/pesepakbola');
});

// Route project pesepakbola
Route::get('/pesepakbola', [Pesepakbola_controller::class,'index'])->name('pesepakbola.home');
Route::post('/pesepakbola/store', [Pesepakbola_controller::class,'store'])->name('pesepakbola.store');
Route::post('/pesepakbola/update/{id}', [Pesepakbola_controller::class,'update'])->name('pesepakbola.update');
Route::delete('/pesepakbola/delete/{id}', [Pesepakbola_controller::class,'delete'])->name('pesepakbola.delete');