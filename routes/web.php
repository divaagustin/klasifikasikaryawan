<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\ApplicantController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/presentation', [DashboardController::class, 'presentation'])->name('presentation');

    // Kriteria
    Route::get('/criterias', [CriteriaController::class, 'index'])->name('criterias.index');
    Route::patch('/criterias/{criteria}', [CriteriaController::class, 'update'])->name('criterias.update');

    // Calon Karyawan
    Route::get('/applicants/import', [ApplicantController::class, 'showImport'])->name('applicants.import');
    Route::post('/applicants/import', [ApplicantController::class, 'import'])->name('applicants.import.store');
    Route::get('/applicants/export', [ApplicantController::class, 'exportCsv'])->name('applicants.export');
    Route::get('/applicants/report', [ApplicantController::class, 'report'])->name('applicants.report');
    Route::post('/applicants/train', [ApplicantController::class, 'trainModel'])->name('applicants.train');
    Route::post('/applicants/bulk-screen', [ApplicantController::class, 'bulkScreen'])->name('applicants.bulk-screen');
    Route::post('/applicants/delete-all', [ApplicantController::class, 'deleteAll'])->name('applicants.delete-all');
    
    Route::get('/applicants/{applicant}/screening', [ApplicantController::class, 'showScreening'])->name('applicants.screening');
    Route::post('/applicants/{applicant}/screening', [ApplicantController::class, 'screen'])->name('applicants.screening.store');

    Route::resource('applicants', ApplicantController::class)->except(['edit', 'update']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
