<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporBanjirController;

Route::get('/', function () {
    return view('lapor-banjir.home');
})->name('home');

Route::get('/lapor', [LaporBanjirController::class, 'form'])->name('lapor.form');
Route::post('/lapor/proses', [LaporBanjirController::class, 'proses'])->name('lapor.proses');
Route::get('/tentang', function () {
    return view('lapor-banjir.tentang');
})->name('tentang');
Route::get('/panduan', function () {
    return view('lapor-banjir.panduan');
})->name('panduan');
Route::get('/kontak', function () {
    return view('lapor-banjir.kontak');
})->name('kontak');
