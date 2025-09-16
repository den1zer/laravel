<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LabController;
use Illuminate\Support\Facades\Route;
Route::get('/', [LabController::class, 'index']);

/*Route::get('/', function () {
    return view('welcome');
});
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['query.mode'])->group(function () {
    Route::get('/about', [LabController::class, 'about']);
    Route::get('/status', [LabController::class, 'status']);
    Route::get('/echo', [LabController::class, 'echo']);
});

require __DIR__.'/auth.php';
