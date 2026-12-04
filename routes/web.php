<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HizmetController;
use App\Http\Controllers\Admin\TeklifController as AdminTeklifController;
use App\Http\Controllers\TeklifController;
use App\Models\Hizmet;

Route::get('/', function () {
    $hizmetler = Hizmet::where('aktif_mi', true)->sirali()->get();

    return view('home', compact('hizmetler'));
})->name('home');

Route::view('/hakkimizda', 'hakkimizda')->name('hakkimizda');

Route::get('/hizmetler', function () {
    $hizmetler = Hizmet::where('aktif_mi', true)->sirali()->get();

    return view('hizmetler', compact('hizmetler'));
})->name('hizmetler');
Route::view('/projeler', 'projeler')->name('projeler');
Route::view('/blog', 'blog')->name('blog');

Route::view('/iletisim', 'iletisim')->name('iletisim');
Route::post('/iletisim', [TeklifController::class, 'storeIletisim'])->name('iletisim.store');

Route::view('/teklif-al', 'teklif-al')->name('teklif');
Route::post('/teklif-al', [TeklifController::class, 'store'])->name('teklif.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('hizmetler', HizmetController::class)
        ->except(['show'])
        ->parameters(['hizmetler' => 'hizmet']);
    Route::get('teklifler', [AdminTeklifController::class, 'index'])->name('teklifler.index');
    Route::delete('teklifler/{teklif}', [AdminTeklifController::class, 'destroy'])->name('teklifler.destroy');
});