<?php

use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::middleware('auth')->group(function () {
    Route::get('/laporan/temuan', [LaporanController::class, 'temuan'])->name('laporan.temuan');
});
