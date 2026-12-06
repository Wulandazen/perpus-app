<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman utama
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // =========================================
    // ROUTE AJAX / JSON
    // =========================================

    // AJAX pencarian buku
    Route::get('/books/search', [BookController::class, 'search'])
        ->name('books.search');

    // AJAX validasi realtime kode buku
    Route::get('/books/cek-kode', [BookController::class, 'cekKode'])
        ->name('books.cek-kode');

    // AJAX pencarian anggota
    Route::get('/members/search', [MemberController::class, 'search'])
        ->name('members.search');

    // AJAX validasi realtime NIS/NIM
    Route::get('/members/cek-nis', [MemberController::class, 'cekNis'])
        ->name('members.cek-nis');

    // =========================================
    // ROUTE CRUD RESOURCE
    // =========================================

    // CRUD Buku
    Route::resource('books', BookController::class);

    // CRUD Anggota
    Route::resource('members', MemberController::class);

    // =========================================
    // ROUTE PEMINJAMAN
    // =========================================

    Route::resource('loans', LoanController::class)
        ->only(['index', 'create', 'store']);

    // Route pengembalian buku
    Route::patch('loans/{loan}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');
});

// Authentication
require __DIR__ . '/auth.php';
