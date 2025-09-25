<?php

use App\Http\Controllers\MasterPenggunaController;
use App\Http\Controllers\masterTenderController;
use App\Http\Controllers\masterDokumenTenderController;
use App\Http\Controllers\masterTujuanSuratController;
use App\Http\Controllers\masterFormatNomorSuratController;
use App\Http\Controllers\masterJenisSuratController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\ProyekController;


Route::apiResource('masterpengguna', MasterPenggunaController::class);
Route::apiResource('mastertender', masterTenderController::class);
Route::apiResource('masterdokumentender', masterDokumenTenderController::class);
Route::apiResource('mastertujuansurat', masterTujuanSuratController::class);
Route::apiResource('masterformatnomorsurat', masterFormatNomorSuratController::class);
Route::apiResource('masterjenissurat', masterJenisSuratController::class);
Route::apiResource('SuratKeluar', SuratKeluarController::class);
Route::apiResource('proyek', ProyekController::class);