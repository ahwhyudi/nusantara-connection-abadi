
<?php

use Illuminate\Support\Facades\Route;

// Beranda
Route::view('/', 'frontend.beranda')->name('home');

// E-Book
Route::view('/ebook', 'frontend.ebook')->name('ebook');
Route::view('/baca-pdf', 'frontend.baca-pdf')->name('baca-pdf');

// Artikel
Route::view('/artikel', 'frontend.artikel')->name('artikel');
Route::view('/artikel-media', 'frontend.artikel-media')->name('artikel.media');
Route::view('/artikel-riset', 'frontend.artikel-riset')->name('artikel.riset');
Route::view('/detail-artikel', 'frontend.detail-artikel')->name('artikel.detail');

// Informasi perusahaan
Route::view('/layanan', 'frontend.layanan')->name('layanan');
Route::view('/tentang-kami', 'frontend.tentang-kami')->name('tentang-kami');
