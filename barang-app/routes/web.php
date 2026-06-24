<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Barang_controller;

Route::get('/home_barang', [Barang_controller::class, 'index'] )->name('barang.index');
Route::post('/barang/store', [Barang_controller::class, 'store'] )->name('barang.store');
Route::post('/barang/update/{id}', [Barang_controller::class, 'update'] )->name('barang.update');
Route::post('/barang/delete/{id}', [Barang_controller::class, 'delete'] )->name('barang.delete');

