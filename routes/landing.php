<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Superadmin\Analytics\TrackController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/cari', [LandingController::class, 'search'])
    ->middleware('throttle:30,1,cari')
    ->name('landing.search');

Route::get('/cari/suggest', [LandingController::class, 'searchSuggest'])
    ->middleware('throttle:60,1,cari_suggest')
    ->name('landing.search.suggest');

Route::get('/layanan/akademik/unduh/{tandha}', [LandingController::class, 'downloadAkademik'])
    ->where('tandha', '[A-Za-z0-9_-]+')
    ->middleware('throttle:30,1,unduh')
    ->name('landing.akademik.download');

Route::post('/t', TrackController::class)
    ->middleware('throttle:90,1,track')->name('track');

// ============================================================
// REDIRECT URL LAMA (harus di atas wildcard /{menu})
// ============================================================
Route::redirect('/pmb', 'https://poltektiarabunda.pmbonline.siakad.tech/register', 301);
Route::redirect('/pendidikan/penerimaan-mahasiswa-baru', 'https://poltektiarabunda.pmbonline.siakad.tech/register', 301);

Route::redirect('/pendidikan/akreditasi', '/profil/akreditasi', 301);
Route::redirect('/akreditasi', '/profil/akreditasi', 301);

Route::redirect('/pendidikan/beasiswa', '/layanan/beasiswa', 301);

Route::redirect('/fakultas', '/pendidikan/program-pendidikan', 301);
Route::redirect('/dokumen', '/layanan/dokumen', 301);

Route::redirect('/lppm', '/lembaga/lppm', 301);
Route::redirect('/lembaga/lembaga', '/lembaga/lppm', 301);

// ============================================================
// ROUTE MENU & SUBMENU DINAMIS DARI DATABASE
// ============================================================
$reservedPrefixes = 'superadmin|admin|login|logout|api|storage|up|cari|t|csp-report';

Route::get('/{menu}/{sub}/{prodi}', [LandingController::class, 'page'])
    ->where(['menu' => "(?!({$reservedPrefixes})$)[a-z0-9-]+", 'sub' => '[^/]+', 'prodi' => '.*'])
    ->name('landing.prodi');

Route::get('/{menu}/{sub}', [LandingController::class, 'page'])
    ->where(['menu' => "(?!({$reservedPrefixes})$)[a-z0-9-]+", 'sub' => '.*'])
    ->name('landing.page');

Route::get('/{menu}', [LandingController::class, 'menu'])
    ->where(['menu' => "(?!({$reservedPrefixes})$)[a-z0-9-]+",])
    ->name('landing.menu');
