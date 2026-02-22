<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryaController;
use Illuminate\Support\Facades\Route;

use App\Models\Karya;

Route::get('/', function () {
    $latestKaryas = Karya::with('user')->where('status', 'approved')->latest()->take(3)->get();
    return view('welcome', compact('latestKaryas'));
});

Route::get('/karyas', [KaryaController::class, 'index'])->name('karya.index');
Route::get('/karyas/{karya}', [KaryaController::class, 'show'])->name('karya.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/karya/{karya}/approve', [AdminController::class, 'approve'])->name('admin.karya.approve');
    Route::post('/karya/{karya}/reject', [AdminController::class, 'reject'])->name('admin.karya.reject');
});

Route::middleware('auth')->group(function () {
    Route::resource('karya', KaryaController::class)->except(['index', 'show']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
