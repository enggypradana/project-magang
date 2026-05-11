<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| BERANDA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/beranda', function () {
    return view('pages.home');
});

/*
|--------------------------------------------------------------------------
| BERITA
|--------------------------------------------------------------------------
*/

Route::get('/berita', function () {
    return view('pages.berita');
});

Route::get('/berita terbaru', function () {
    return view('pages.berita');
});

Route::get('/berita/detail', function () {
    return view('pages.detail-berita');
});

/*
|--------------------------------------------------------------------------
| PROFIL
|--------------------------------------------------------------------------
*/

Route::get('/profil/tentang-kami', function () {
    return view('pages.profile.tentang-kami');
});

/*
|--------------------------------------------------------------------------
| STRUKTUR ORGANISASI
|--------------------------------------------------------------------------
*/

Route::get('/profil/struktur-organisasi', function () {
    return view('pages.profile.struktur-organisasi');
});

/*
|--------------------------------------------------------------------------
| PIMPINAN & PEJABAT
|--------------------------------------------------------------------------
*/

Route::get('/profil/pimpinan', function () {
    return view('pages.profile.pimpinan');
});

/*
|--------------------------------------------------------------------------
| TUGAS POKOK & FUNGSI
|--------------------------------------------------------------------------
*/

Route::get('/profil/tupoksi', function () {
    return view('pages.profile.tupoksi');
});

/*
|--------------------------------------------------------------------------
| PPID
|--------------------------------------------------------------------------
*/

Route::get('/ppid/informasi-berkala', function () {
    return view('pages.ppid.informasi-berkala');
});

Route::get('/ppid/informasi-setiap-saat', function () {
    return view('pages.ppid.informasi-setiap-saat');
});

Route::get('/ppid/informasi-serta-merta', function () {
    return view('pages.ppid.informasi-serta-merta');
});

Route::get('/ppid/informasi-dikecualikan', function () {
    return view('pages.ppid.informasi-dikecualikan');
});

Route::get('/ppid/ppid-kabupaten-semarang', function () {
    return view('pages.ppid.ppid-kabupaten-semarang');
});

/*
|--------------------------------------------------------------------------
| PRODUK HUKUM
|--------------------------------------------------------------------------
*/

Route::get('/produk-hukum/kabupaten-semarang', function () {
    return view('pages.produk-hukum.kabupaten-semarang');
});

Route::get('/produk-hukum/perindustrian', function () {
    return view('pages.produk-hukum.perindustrian');
});

Route::get('/produk-hukum/koperasi', function () {
    return view('pages.produk-hukum.koperasi');
});

Route::get('/produk-hukum/umkm', function () {
    return view('pages.produk-hukum.umkm');
});

Route::get('/produk-hukum/perdagangan', function () {
    return view('pages.produk-hukum.perdagangan');
});

/*
|--------------------------------------------------------------------------
| KONTAK
|--------------------------------------------------------------------------
*/

Route::get('/kontak', function () {
    return view('pages.kontak');
});