<?php

use App\Http\Controllers\BpjsController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BpjsController::class, 'index'])->name('dashboard');
Route::post('/proses/hitung', [BpjsController::class, 'hitungSemua'])->name('proses.hitung');

Route::get('/laporan/kelas/{id}', [BpjsController::class, 'laporanKelas'])->name('laporan.kelas');
Route::get('/laporan/tunjangan/{id}', [BpjsController::class, 'laporanTunjangan'])->name('laporan.tunjangan');
Route::get('/laporan/pegawai', [BpjsController::class, 'laporanPegawai'])->name('laporan.pegawai.semua');
Route::get('/laporan/pegawai/{id}', [BpjsController::class, 'laporanPegawai'])->name('laporan.pegawai');
Route::get('/laporan/premi', [BpjsController::class, 'laporanPremi'])->name('laporan.premi');

Route::get('/data/pegawai', [DataController::class, 'pegawai'])->name('pegawai.index');
Route::post('/data/pegawai', [DataController::class, 'pegawaiStore'])->name('pegawai.store');
Route::delete('/data/pegawai/{nip}', [DataController::class, 'pegawaiDestroy'])->name('pegawai.destroy');

Route::get('/data/keluarga', [DataController::class, 'keluarga'])->name('keluarga.index');
Route::post('/data/keluarga', [DataController::class, 'keluargaStore'])->name('keluarga.store');
Route::delete('/data/keluarga/{id}', [DataController::class, 'keluargaDestroy'])->name('keluarga.destroy');

Route::get('/data/aturan-kelas', [DataController::class, 'aturan'])->name('aturan.index');
Route::post('/data/aturan-kelas', [DataController::class, 'aturanStore'])->name('aturan.store');