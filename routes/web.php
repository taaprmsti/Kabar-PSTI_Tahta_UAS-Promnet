<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Pengguna (Mahasiswa & Admin)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Khusus Mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/panduan', function () {
            return view('mahasiswa.panduan');
        })->name('mahasiswa.panduan');

        Route::post('/panduan/setuju', function (\Illuminate\Http\Request $request) {
            $request->session()->put('guide_confirmed', true);

            return redirect()->route('mahasiswa.dashboard');
        })->name('mahasiswa.panduan.setuju');

        // Rute yang butuh persetujuan panduan terlebih dahulu
        Route::middleware('guide.accepted')->group(function () {
            Route::get('/mahasiswa/dashboard', [LaporanController::class, 'dashboardMahasiswa'])->name('mahasiswa.dashboard');
            Route::get('/mahasiswa/laporan/buat', [LaporanController::class, 'create'])->name('mahasiswa.laporan.create');
            Route::post('/mahasiswa/laporan', [LaporanController::class, 'store'])->name('mahasiswa.laporan.store');
            Route::get('/mahasiswa/laporan/{laporan}/edit', [LaporanController::class, 'edit'])->name('mahasiswa.laporan.edit');
            Route::put('/mahasiswa/laporan/{laporan}', [LaporanController::class, 'update'])->name('mahasiswa.laporan.update');
            Route::delete('/mahasiswa/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('mahasiswa.laporan.destroy');
        });
    });

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [LaporanController::class, 'dashboardAdmin'])->name('admin.sementara');
        Route::patch('/admin/laporan/{laporan}', [LaporanController::class, 'updateStatus'])->name('admin.laporan.update');
        Route::delete('/admin/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('admin.laporan.destroy');
    });
});