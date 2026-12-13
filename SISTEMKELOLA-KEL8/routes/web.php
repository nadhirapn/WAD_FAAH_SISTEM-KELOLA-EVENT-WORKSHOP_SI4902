<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Khusus admin: detail, edit, update, hapus
    Route::middleware('role:admin')->group(function () {
        Route::resource('peserta', PesertaController::class)
            ->except(['index', 'create', 'store', 'show']);
    });

<<<<<<< Updated upstream
    // Admin dan user: lihat daftar, tambah data
    Route::resource('peserta', PesertaController::class)
        ->only(['index', 'create', 'store']);
=======
    // Admin dan user: biodata peserta + beli tiket
    Route::resource('peserta', PesertaController::class)->only(['index', 'create', 'store']);

    // User: kelola biodata milik sendiri
    Route::get('/biodata/edit', [PesertaController::class, 'editSaya'])->name('peserta.edit_saya');
    Route::put('/biodata', [PesertaController::class, 'updateSaya'])->name('peserta.update_saya');
    Route::delete('/biodata', [PesertaController::class, 'hapusSaya'])->name('peserta.hapus_saya');

    Route::get('/tiket/beli/{id}', [TiketController::class, 'formBeli'])->name('tiket.form_beli');
    Route::post('/tiket/beli/{id}', [TiketController::class, 'beli'])->name('tiket.beli');
    Route::get('/tiket-saya', [TiketController::class, 'tiketSaya'])->name('tiket.saya');
    Route::delete('/tiket/batal/{id}', [TiketController::class, 'batalkan'])->name('tiket.batal');
});

// Detail event publik (diletakkan setelah /events/create & dibatasi angka)
Route::get('/events/{event}', [EventController::class, 'show'])
    ->whereNumber('event')
    ->name('events.show');

// Endpoint API untuk praktikum deployment
Route::get('/api/pengelolaan_event', function () {
    return \App\Models\Event::all();
>>>>>>> Stashed changes
});