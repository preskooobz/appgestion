<?php

use App\Http\Controllers\CVController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('cv.index');
    }
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/cv', [CVController::class, 'index'])->name('cv.index');
    Route::get('/cv/create', [CVController::class, 'create'])->name('cv.create');
    Route::post('/cv', [CVController::class, 'store'])->name('cv.store');
    Route::get('/cv/{cv}', [CVController::class, 'show'])->name('cv.show');
    Route::get('/cv/{cv}/edit', [CVController::class, 'edit'])->name('cv.edit');
    Route::put('/cv/{cv}', [CVController::class, 'update'])->name('cv.update');
    Route::delete('/cv/{cv}', [CVController::class, 'destroy'])->name('cv.destroy');
    Route::get('/cv/{cv}/pdf', [CVController::class, 'downloadPdf'])->name('cv.pdf');
});

require __DIR__.'/auth.php';
