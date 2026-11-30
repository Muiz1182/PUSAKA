<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\ProctorController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Dashboard & Manajemen Modul
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/pengaturan-sekolah', [DashboardController::class, 'settings'])->name('settings');
Route::post('/pengaturan-sekolah', [DashboardController::class, 'updateSchool'])->name('settings.update');

// 1. Manajemen Database Murid (Input Pertama & Utama)
Route::prefix('peserta-siswa')->name('students')->group(function () {
    Route::get('/', [StudentController::class, 'index']);
    Route::post('/import-paste', [StudentController::class, 'importPaste'])->name('.import-paste');
    Route::post('/import-file', [StudentController::class, 'importFile'])->name('.import-file');
    Route::post('/store', [StudentController::class, 'store'])->name('.store');
    Route::put('/{student}', [StudentController::class, 'update'])->name('.update');
    Route::delete('/{student}', [StudentController::class, 'destroy'])->name('.destroy');
    Route::post('/reset', [StudentController::class, 'resetAll'])->name('.reset');
    Route::get('/template/download', [StudentController::class, 'downloadTemplate'])->name('.template');
});

// 2. Manajemen Ruang & Denah Meja (Fleksibel: Bisa 5, 10, 20, 30 ruang atau lebih)
Route::prefix('ruang-denah')->name('rooms')->group(function () {
    Route::get('/', [DashboardController::class, 'rooms']);
    Route::post('/store', [RoomController::class, 'store'])->name('.store');
    Route::put('/{room}', [RoomController::class, 'update'])->name('.update');
    Route::delete('/{room}', [RoomController::class, 'destroy'])->name('.destroy');
    Route::post('/generate-batch', [RoomController::class, 'generateBatch'])->name('.generate-batch');
});

// 3. Manajemen Jadwal & Pengawas
Route::prefix('pengawas-panitia')->name('proctors')->group(function () {
    Route::get('/', [ProctorController::class, 'index']);
    Route::post('/store', [ProctorController::class, 'store'])->name('.store');
    Route::post('/import-paste', [ProctorController::class, 'importPaste'])->name('.import-paste');
    Route::post('/import-file', [ProctorController::class, 'importFile'])->name('.import-file');
    Route::get('/template-import', [ProctorController::class, 'downloadTemplate'])->name('.template-import');
    Route::get('/export-excel', [ProctorController::class, 'exportExcel'])->name('.export-excel');
    Route::put('/{proctor}', [ProctorController::class, 'update'])->name('.update');
    Route::delete('/{proctor}', [ProctorController::class, 'destroy'])->name('.destroy');
    Route::post('/reset', [ProctorController::class, 'resetAll'])->name('.reset');
    Route::post('/generate-standard-schedules', [ProctorController::class, 'generateStandardSchedules'])->name('.generate-schedules');
    Route::post('/schedules/store', [ProctorController::class, 'storeSchedule'])->name('.schedules.store');
    Route::put('/schedules/{schedule}', [ProctorController::class, 'updateSchedule'])->name('.schedules.update');
    Route::delete('/schedules/{schedule}', [ProctorController::class, 'destroySchedule'])->name('.schedules.destroy');
    Route::post('/schedules/reset', [ProctorController::class, 'resetSchedules'])->name('.schedules.reset');
});

// Mesin Otomasi Administrasi (Engines)
Route::post('/engine/allocate-seats', [DistributionController::class, 'allocateSeats'])->name('engine.allocate-seats');
Route::post('/engine/generate-proctor-schedule', [DistributionController::class, 'generateProctorSchedule'])->name('engine.proctor-schedule');

// Hub Output Cetak Resmi (Print-Ready)
Route::prefix('cetak')->name('print.')->group(function () {
    Route::get('/kartu-peserta', [PrintController::class, 'studentCards'])->name('student-cards');
    Route::get('/kartu-pengawas', [PrintController::class, 'proctorCards'])->name('proctor-cards');
    Route::get('/daftar-hadir', [PrintController::class, 'attendanceList'])->name('attendance-list');
    Route::get('/berita-acara', [PrintController::class, 'officialReport'])->name('official-report');
    Route::get('/denah-ruang', [PrintController::class, 'roomLayout'])->name('room-layout');
    Route::get('/label-meja', [PrintController::class, 'deskLabels'])->name('desk-labels');
    Route::get('/nomor-meja', [PrintController::class, 'deskNumbers'])->name('desk-numbers');
    Route::get('/label-pintu', [PrintController::class, 'roomDoorLabels'])->name('room-door-labels');
    Route::get('/matriks-pengawas', [PrintController::class, 'proctorMatrix'])->name('proctor-matrix');
});
