<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\MasterPenggunaController;
use App\Http\Controllers\masterJenisSuratController;
use App\Http\Controllers\masterTujuanSuratController;
use App\Http\Controllers\masterFormatNomorSuratController;
use App\Http\Controllers\masterDokumenTender;
use App\Http\Controllers\masterTenderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\masterController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\AdministrasiTenderController;
use App\Http\Controllers\PenandatanganController;
use App\Http\Controllers\LaporanTenderController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\BackupController;

// routes/web.php
Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
Route::post('/backup/create', [BackupController::class, 'create'])->name('backup.create');
Route::get('/backup/download/{file}', [BackupController::class, 'download'])->name('backup.download');
Route::delete('/backup/delete/{file}', [BackupController::class, 'delete'])->name('backup.delete');

Route::get('/administrasi', [AdministrasiTenderController::class, 'index'])->name('administrasi.index');
Route::get('/administrasi/{id}', [AdministrasiTenderController::class, 'show'])->name('administrasiShow');
Route::post('/administrasi/{id}/kumpulkan', [AdministrasiTenderController::class, 'kumpulkan'])->name('administrasiUp');
Route::post('/administrasi/{id}/kirim', [AdministrasiTenderController::class, 'kirimKePenandatangan'])
    ->name('administrasi.kirim');
Route::get('/administrasi/{id}/checklist', [AdministrasiTenderController::class, 'checklistDokumen'])
    ->name('administrasi.checklist');
Route::get('/administrasi/{id}/checklist', [AdministrasiTenderController::class, 'checklist'])
    ->name('checklist');

// Halaman untuk penandatangan
Route::get('/penandatangan', [PenandatanganController::class, 'index'])->name('penandatangan.index');
Route::get('/penandatangan/{id}', [PenandatanganController::class, 'show'])->name('penandatanganShow');
Route::post('/penandatangan/{id}/approve', [PenandatanganController::class, 'approve'])
    ->name('penandatangan.approve');

Route::resource('surat-keluar', SuratKeluarController::class);
Route::get('/surat-keluar/{id}', [SuratKeluarController::class, 'show']);
Route::get('/surat-keluar/{id}/download', [SuratKeluarController::class, 'download'])->name('surat-keluar.download');
Route::post('/surat-keluar/{id}/kirim', [SuratKeluarController::class, 'kirim'])->name('surat-keluar.kirim');
Route::post('/surat-keluar/{id}/generate-nomor', [SuratKeluarController::class, 'generateNomor'])->name('surat-keluar.generateNomor');

Route::get('/DftrSuratKeluar', [SuratKeluarController::class, 'index'])->name('surat-keluar.index');
Route::get('/master', [masterController::class, 'index'])->name('master.index');

Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
Route::post('/maintenance/toggle', [MaintenanceController::class, 'toggle'])->name('maintenance.toggle');

Route::prefix('admin')->group(function () {
    Route::get('/users/add', [UserController::class, 'add'])->name('admin.users.add');
    Route::post('/users/store', [UserController::class, 'store'])->name('admin.users.store');
});

// routes/web.php
Route::get('/Arsip', [SuratKeluarController::class, 'arsip'])->name('arsip.index');

// Halaman daftar surat siap ditandatangani
Route::get('/SuratSiap', [SuratKeluarController::class, 'suratSiap'])->name('SuratSiap.index');
Route::post('/SuratSiap/{id}/kirim', [SuratKeluarController::class, 'kirim'])->name('SuratSiap.kirim');
Route::post('/SuratSiap/{id}/setujui', [SuratKeluarController::class, 'setujui'])->name('SuratSiap.setujui');
Route::post('/SuratSiap/{id}/tolak', [SuratKeluarController::class, 'tolak'])->name('SuratSiap.tolak');

Route::get('/laporan', [LaporanTenderController::class, 'index'])->name('laporan.index');

Route::get('/monitoring', [masterTenderController::class, 'index'])->name('masterTender.index');
Route::get('/monitoring/{id}', [masterTenderController::class, 'detail'])->name('masterTender.detail');
Route::get('/monitoring', [masterTenderController::class, 'index'])
    ->name('masterTender.index');

Route::get('/monitoring', [masterTenderController::class, 'index'])->name('masterTender.index');
Route::get('/monitoring/{id}', [masterTenderController::class, 'detail'])->name('masterTender.detail');
Route::get('/monitoring/{id}/edit', [masterTenderController::class, 'edit'])->name('masterTender.edit');
Route::put('/monitoring/{id}', [masterTenderController::class, 'update'])->name('masterTender.update');
Route::delete('/monitoring/{id}', [masterTenderController::class, 'destroy'])->name('masterTender.destroy');

Route::resource('master-pengguna', MasterPenggunaController::class);
Route::resource('master-jenis-surat', masterJenisSuratController::class);
Route::resource('master-tujuan-surat', masterTujuanSuratController::class);
Route::resource('master-format-nomor-surat', masterFormatNomorSuratController::class);
Route::resource('master-dokumen-tender', masterDokumenTender::class);
Route::resource('master-tender', masterTenderController::class);
Route::resource('master-proyek', ProyekController::class);

Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/tmbahProyek', [masterTenderController::class, 'create'])->name('tambahProyek');
Route::post('/tmbahProyek', [masterTenderController::class, 'store'])->name('tambahProyek.store');

Route::get('/welcome', [WelcomeController::class, 'index'])
     ->name('welcome')
     ->middleware('auth');

Route::get('/masterTender/{id}/syarat', [masterTenderController::class, 'syarat'])
    ->name('masterTender.syarat');

Route::put('/masterTender/{id}/syarat', [masterTenderController::class, 'updateSyarat'])
    ->name('masterTender.updateSyarat');

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/DftrSuratKeluar', function () {
    return view('DftrSuratKeluar'); 
});

Route::get('/suratKeluar', function () {
    return view('suratKeluar'); 
});

Route::get('/masterData', function () {
    return view('masterData'); 
});

Route::get('/pengaturan', function () {
    return view('pengaturan'); 
});

Route::get('/add', function () {
    return view('add'); 
});

Route::get('/Dftradd', function () {
    return view('Dftradd'); 
});
