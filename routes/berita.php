<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Berita (Publik)
|--------------------------------------------------------------------------
| URL bersih /berita/{kategori}/{slug} (PRD §6.5).
*/

Route::redirect('/', '/berita');

// Halaman instansi (placeholder, siap diisi konten)
Route::view('/pelayanan', 'pages.pelayanan')->name('pelayanan');
Route::view('/profil/visi-misi', 'pages.visi-misi')->name('profil.visi-misi');
Route::view('/profil/pejabat-utama', 'pages.pejabat-utama')->name('profil.pejabat');
Route::view('/galeri', 'pages.galeri')->name('galeri');

Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('index');
    Route::get('/rss', [BeritaController::class, 'rss'])->name('rss');
    Route::get('/cari', [BeritaController::class, 'search'])->name('search');
    Route::post('/komentar/{article}', [CommentController::class, 'store'])
        ->middleware('throttle:10,1')->name('comment.store');
    Route::get('/kategori/{category}', [BeritaController::class, 'category'])->name('category');
    Route::get('/tag/{tag}', [BeritaController::class, 'tag'])->name('tag');

    // Paling spesifik diletakkan terakhir agar tidak menabrak rute di atas.
    Route::get('/{category}/{slug}', [BeritaController::class, 'show'])->name('show');
});
