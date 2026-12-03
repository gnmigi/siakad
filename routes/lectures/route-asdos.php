<?php

use Illuminate\Support\Facades\Route;

// HAK AKSES ASISTEN DOSEN (Role 2)
Route::group(['prefix' => 'asdos', 'middleware' => ['dsn-access:2'], 'as' => 'asdos.'], function() {
    Route::get('/', function() {
        return redirect()->route('asdos.dashboard-render');
    });

    // GLOBAL MENU AUTHENTIKASI
    Route::match(['get', 'post'], '/logout', [App\Http\Controllers\AuthController::class, 'handleLogout'])->name('handle-logout');

    Route::get('/profile', [App\Http\Controllers\Private\Dosen\RootController::class, 'renderProfile'])->name('profile-render');
    Route::patch('/profile', [App\Http\Controllers\Private\Dosen\RootController::class, 'handleProfile'])->name('profile-handle');

    // DASHBOARD KHUSUS ASISTEN DOSEN (JADWAL HARIAN MULTI-UNIVERSAL)
    Route::get('/dashboard', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'dashboard'])->name('dashboard-render');
    Route::get('/home', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'dashboard'])->name('home-index');

    // REKAP TUGAS ASISTEN DOSEN (MURNI TUGAS AKADEMIS)
    Route::get('/rekap-tugas', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'rekapTugas'])->name('rekap-tugas');
    Route::patch('/rekap-tugas/pertemuan/{id}', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'updatePertemuan'])->name('rekap-tugas-update-pertemuan');
    Route::delete('/rekap-tugas/pertemuan/{id}', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'deletePertemuan'])->name('rekap-tugas-delete-pertemuan');
    Route::get('/rekap-tugas/print', [App\Http\Controllers\Private\Asdos\AsdosController::class, 'printRekapTugas'])->name('rekap-tugas-print');

    // ABSENSI KEPEGAWAIAN ASISTEN DOSEN (JIKA DIPERLUKAN)
    Route::get('/absensi', [App\Http\Controllers\Private\Dosen\AbsensiController::class, 'renderAbsensi'])->name('absensi-render');
    Route::post('/absensi', [App\Http\Controllers\Private\Dosen\AbsensiController::class, 'handleAbsensi'])->name('absensi-handle');
});

