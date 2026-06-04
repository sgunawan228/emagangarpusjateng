<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanAkhirController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\VerifikasiAkunController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/verifikasi-akun', [VerifikasiAkunController::class, 'index'])->name('admin.verifikasi.index');
    Route::post('/admin/verifikasi-akun/{id}/update', [VerifikasiAkunController::class, 'update'])->name('admin.verifikasi.update');
    Route::delete('/admin/verifikasi-akun/{id}', [VerifikasiAkunController::class, 'destroy'])->name('admin.verifikasi.destroy');
});

// Dashboard dengan controller
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Default profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mahasiswa profile routes
    Route::get('/mahasiswa/profile', [MahasiswaProfileController::class, 'show'])->name('mahasiswa.profile');
    Route::patch('/mahasiswa/profile', [MahasiswaProfileController::class, 'update'])->name('mahasiswa.profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('absensi', AbsensiController::class);
    Route::post('/absensi/masuk', [AbsensiController::class, 'absenMasuk'])->name('absensi.masuk');
    Route::post('/absensi/keluar', [AbsensiController::class, 'absenKeluar'])->name('absensi.keluar');
    Route::post('/absensi/generate-alpha', function() {
        \Illuminate\Support\Facades\Artisan::call('absensi:generate-alpha');
        return redirect()->back()->with('success', 'Alpha records generated successfully.');
    })->name('absensi.generate-alpha')->middleware('role:admin');
});


Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::resource('logbooks', LogbookController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('laporan-akhir', LaporanAkhirController::class);
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/mahasiswa', [AdminController::class, 'mahasiswa'])->name('mahasiswa');
    Route::get('/mahasiswa/create', [AdminController::class, 'createMahasiswa'])->name('mahasiswa.create');
    Route::post('/mahasiswa', [AdminController::class, 'storeMahasiswa'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{id}', [AdminController::class, 'showMahasiswa'])->name('mahasiswa.show');
    Route::get('/mahasiswa/{id}/edit', [AdminController::class, 'editMahasiswa'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{id}', [AdminController::class, 'updateMahasiswa'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{id}', [AdminController::class, 'deleteMahasiswa'])->name('mahasiswa.delete');
    Route::get('/pembimbing', [AdminController::class, 'pembimbing'])->name('pembimbing');
    Route::get('/pembimbing/create', [AdminController::class, 'createPembimbing'])->name('pembimbing.create');
    Route::post('/pembimbing', [AdminController::class, 'storePembimbing'])->name('pembimbing.store');
    Route::get('/pembimbing/{id}', [AdminController::class, 'showPembimbing'])->name('pembimbing.show');
    Route::get('/pembimbing/{id}/edit', [AdminController::class, 'editPembimbing'])->name('pembimbing.edit');
    Route::put('/pembimbing/{id}', [AdminController::class, 'updatePembimbing'])->name('pembimbing.update');
    Route::delete('/pembimbing/{id}', [AdminController::class, 'deletePembimbing'])->name('pembimbing.delete');
    Route::get('/absensi', [AdminController::class, 'absensi'])->name('absensi');
    Route::get('/absensi/{userId}/detail', [AdminController::class, 'absensiDetail'])->name('absensi.detail');
    Route::get('/absensi/export-pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.export-pdf');
    Route::get('/logbook', [AdminController::class, 'logbook'])->name('logbook');
    Route::get('/logbook/{userId}/detail', [AdminController::class, 'logbookDetail'])->name('logbook.detail');
    Route::get('/logbook/export-pdf', [LogbookController::class, 'exportPdf'])->name('logbook.export-pdf');
    Route::get('/laporan-akhir', [AdminController::class, 'laporanAkhir'])->name('laporan-akhir');
    Route::get('/laporan-akhir/{userId}/detail', [AdminController::class, 'laporanAkhirDetail'])->name('laporan-akhir.detail');
    Route::get('/laporan-akhir/{id}', [AdminController::class, 'showLaporanAkhir'])->name('laporan-akhir.show');
    Route::get('/notifications', [\App\Http\Controllers\AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create', [\App\Http\Controllers\AdminNotificationController::class, 'create'])->name('notifications.create');
    Route::post('/notifications', [\App\Http\Controllers\AdminNotificationController::class, 'store'])->name('notifications.store');
});

// Pembimbing Routes
Route::middleware(['auth', 'role:pembimbing'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PembimbingController::class, 'dashboard'])->name('dashboard');

    // Mahasiswa
    Route::get('/mahasiswa', [PembimbingController::class, 'mahasiswa'])->name('mahasiswa');
    Route::get('/mahasiswa/{id}', [PembimbingController::class, 'showMahasiswa'])->name('mahasiswa.show');

    // Absensi
    Route::get('/absensi', [PembimbingController::class, 'absensi'])->name('absensi');
    Route::get('/absensi/{userId}/detail', [PembimbingController::class, 'absensiDetail'])->name('absensi.detail');
    Route::get('/absensi/export-pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.export-pdf');

    // Logbook
    Route::get('/logbook', [PembimbingController::class, 'logbook'])->name('logbook');
    Route::get('/logbook/{userId}/detail', [PembimbingController::class, 'logbookDetail'])->name('logbook.detail');
    Route::get('/logbook/export-pdf', [LogbookController::class, 'exportPdf'])->name('logbook.export-pdf');
    Route::post('/logbook/{id}/approve', [PembimbingController::class, 'approveLogbook'])->name('logbook.approve');
    Route::post('/logbook/{id}/reject', [PembimbingController::class, 'rejectLogbook'])->name('logbook.reject');

    // Laporan Akhir
    Route::get('/laporan-akhir', [PembimbingController::class, 'laporanAkhir'])->name('laporan-akhir');
    Route::get('/laporan-akhir/{userId}/detail', [PembimbingController::class, 'laporanAkhirDetail'])->name('laporan-akhir.detail');
    Route::get('/laporan-akhir/{id}', [PembimbingController::class, 'showLaporanAkhir'])->name('laporan-akhir.show');
    Route::post('/laporan-akhir/{id}/approve', [PembimbingController::class, 'approveLaporan'])->name('laporan-akhir.approve');
    Route::post('/laporan-akhir/{id}/reject', [PembimbingController::class, 'rejectLaporan'])->name('laporan-akhir.reject');
});

require __DIR__.'/auth.php';
