<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');
Route::middleware(['auth', 'role:owner'])
    ->get('/owner/dashboard', function () {
        return view('owner.dashboard');
    });
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
Route::middleware(['auth', 'role:kasir'])
    ->get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route::middleware(['auth', 'role:owner'])
//     ->get('/owner-test', function () {
//         return 'Owner OK';
//     });

require __DIR__.'/auth.php';
