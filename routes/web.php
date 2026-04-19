<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AdminSiswaController;
use App\Models\Pengaduan;

/* ================= PUBLIC ================= */
Route::get('/', function () {
    return view('home');
});

/* ================= ADMIN LOGIN ================= */
Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'loginProcess']);

/* ================= SISWA LOGIN ================= */
Route::get('/siswa/login', [SiswaAuthController::class, 'login'])->name('siswa.login');
Route::post('/siswa/login', [SiswaAuthController::class, 'loginProcess']);

// For backwards compatibility with welcome.blade.php
Route::get('/login', [SiswaAuthController::class, 'login'])->name('login');
Route::post('/login', [SiswaAuthController::class, 'loginProcess']);

/* ================= LOGOUT ================= */
Route::post('/logout', function () {
    Auth::guard('admin')->logout();
    Auth::guard('siswa')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('ceklevel:admin,user')->name('logout');

/* ================= ADMIN ================= */
Route::middleware(['ceklevel:admin'])->group(function () {
    Route::get('/dashboard', function () {
        $total = Pengaduan::count();
        $menunggu = Pengaduan::where('status', 'menunggu')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();
        $recent = Pengaduan::with(['siswa', 'kategoriRef'])->latest()->limit(5)->get();
        return view('admin.dashboard', compact('total','menunggu','diproses','selesai','recent'));
    });

    // Admin — pengaduan management
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
    Route::get('/admin/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('admin.pengaduan.show');
    Route::put('/admin/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'update'])->name('admin.pengaduan.update');
    Route::delete('/admin/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'destroy'])->name('admin.pengaduan.destroy');

    // aspirasi/feedback terpisah
    Route::post('/admin/pengaduan/{pengaduan}/aspirasi', [AdminPengaduanController::class, 'storeAspirasi'])
        ->name('admin.pengaduan.aspirasi.store');

    Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori.index');
    Route::post('/admin/kategori', [AdminKategoriController::class, 'store'])->name('admin.kategori.store');
    Route::put('/admin/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    Route::get('/admin/siswa', [AdminSiswaController::class, 'index'])->name('admin.siswa.index');
    Route::post('/admin/siswa', [AdminSiswaController::class, 'store'])->name('admin.siswa.store');
    Route::put('/admin/siswa/{siswa}', [AdminSiswaController::class, 'update'])->name('admin.siswa.update');
    Route::delete('/admin/siswa/{siswa}', [AdminSiswaController::class, 'destroy'])->name('admin.siswa.destroy');
});

/* ================= USER / SISWA ================= */
Route::middleware(['ceklevel:user'])->group(function () {
    Route::get('/dashboard-us', [PengaduanController::class, 'dashboard'])->name('dashboard.us');


    // siswa pengaduan (named siswa.pengaduan.*)
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::resource('pengaduan', PengaduanController::class);
    });
});
