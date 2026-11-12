<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeklifController;

Route::view('/', 'home')->name('home');
Route::view('/hakkimizda', 'hakkimizda')->name('hakkimizda');
Route::view('/hizmetler', 'hizmetler')->name('hizmetler');
Route::view('/projeler', 'projeler')->name('projeler');
Route::view('/blog', 'blog')->name('blog');

Route::view('/iletisim', 'iletisim')->name('iletisim');
Route::post('/iletisim', [TeklifController::class, 'storeIletisim'])->name('iletisim.store');

Route::view('/teklif-al', 'teklif-al')->name('teklif');
Route::post('/teklif-al', [TeklifController::class, 'store'])->name('teklif.store');