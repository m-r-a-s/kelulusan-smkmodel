<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AnnouncementController::class, 'index'])->name('home');
Route::post('/cek', [AnnouncementController::class, 'check'])->name('check');

Route::prefix('admin-smkmodel')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/import', [AdminController::class, 'import'])->name('admin.import');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    Route::delete('/destroy/{student}', [AdminController::class, 'destroy'])->name('admin.destroy');
});