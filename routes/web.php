<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/jadwal', [StudentController::class, 'schedule'])->name('jadwal');

Route::get('peserta/export', [StudentController::class, 'export'])->name('peserta.export');

Route::resource('peserta', StudentController::class)->parameters([
    'peserta' => 'student',
]);

Route::get('/sertifikat/{student}', [CertificateController::class, 'show'])->name('certificates.show');
Route::get('/sertifikat/{student}/pdf', [CertificateController::class, 'downloadPdf'])->name('certificates.pdf');
