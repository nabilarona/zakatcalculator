<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZakatController;

Route::get('/', [ZakatController::class, 'index'])->name('zakat.index');

Route::post('/hitung/fitrah', [ZakatController::class, 'hitungFitrah'])->name('zakat.hitung.fitrah');

Route::post('/hitung/penghasilan', [ZakatController::class, 'hitungPenghasilan'])->name('zakat.hitung.penghasilan');

Route::post('/hitung/logam-mulia', [ZakatController::class, 'hitungLogamMulia'])->name('zakat.hitung.logam_mulia');

Route::post('/hitung/perniagaan', [ZakatController::class, 'hitungPerniagaan'])->name('zakat.hitung.perniagaan');

Route::post('/hitung/saham', [ZakatController::class, 'hitungSaham'])->name('zakat.hitung.saham');

