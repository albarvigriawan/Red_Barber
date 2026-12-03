<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\BarberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard utama: arahkan pengguna berdasarkan role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('pelanggan.dashboard');
})->middleware('auth')->name('dashboard');

// Route khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/barbers', [BarberController::class, 'index'])
            ->name('barbers.index');

        // Menampilkan form tambah barber
        Route::get('/barbers/create', [BarberController::class, 'create'])
            ->name('barbers.create');

        // Menyimpan barber baru
        Route::post('/barbers', [BarberController::class, 'store'])
            ->name('barbers.store');
    });

// Route khusus Pelanggan
Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pelanggan.dashboard');
        })->name('dashboard');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
    