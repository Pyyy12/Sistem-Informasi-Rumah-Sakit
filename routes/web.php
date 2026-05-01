<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicalRecordController;

Route::get('/', function () {
    return view('welcome');
});

// Resource Routes
Route::resource('patients', PatientController::class);
Route::resource('medical-records', MedicalRecordController::class);

// Route khusus Download PDF
Route::get('medical-records/{id}/pdf', [MedicalRecordController::class, 'downloadPdf'])->name('medical-records.pdf');