<?php

use App\Http\Controllers\Auth\LoginController;
use App\Livewire\Admin\Articles\Edit as ArticleEdit;
use App\Livewire\Admin\Articles\Index as ArticleIndex;
use App\Livewire\Admin\AuditLog;
use App\Livewire\Admin\Categories\Index as CategoryIndex;
use App\Livewire\Admin\Comments\Index as CommentIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Galleries\Index as GalleryIndex;
use App\Livewire\Admin\Officials\Index as OfficialIndex;
use App\Livewire\Admin\Profil\VisiMisi;
use App\Livewire\Admin\Tags\Index as TagIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    // Rate limiting brute-force (PRD §7): 6 percobaan / menit.
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin CMS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');

    Route::get('/articles', ArticleIndex::class)
        ->middleware('permission:articles.viewAny')->name('articles.index');
    Route::get('/articles/create', ArticleEdit::class)
        ->middleware('permission:articles.create')->name('articles.create');
    Route::get('/articles/{article}/edit', ArticleEdit::class)
        ->name('articles.edit');

    Route::get('/comments', CommentIndex::class)
        ->middleware('permission:comments.moderate')->name('comments.index');
    Route::get('/categories', CategoryIndex::class)
        ->middleware('permission:categories.manage')->name('categories.index');
    Route::get('/tags', TagIndex::class)
        ->middleware('permission:tags.manage')->name('tags.index');

    // Konten instansi
    Route::middleware('permission:content.manage')->group(function () {
        Route::get('/profil/visi-misi', VisiMisi::class)->name('profil.visi-misi');
        Route::get('/pejabat', OfficialIndex::class)->name('officials.index');
        Route::get('/galeri', GalleryIndex::class)->name('galleries.index');
    });

    Route::get('/audit-logs', AuditLog::class)
        ->middleware('permission:audit.view')->name('audit-logs');
});

/*
|--------------------------------------------------------------------------
| Public (Portal Berita) — diisi di Fase 4
|--------------------------------------------------------------------------
*/
require __DIR__.'/berita.php';
