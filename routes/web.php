<?php

use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV PENGUNJUNG: BERANDA (terbuka untuk umum) =====
Route::get('/', [HomeController::class, 'index'])->name('user.beranda');

// ===== PENGARAH SETELAH LOGIN / REGISTER =====
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (admin dan user, wajib login) =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ===== POV PENGUNJUNG: KERANJANG & CHECKOUT (wajib login DAN role user) =====
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::delete('/keranjang/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/checkout', [KeranjangController::class, 'checkout'])->name('checkout');
});

// ===== POV ADMIN (wajib login DAN role admin) =====
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Setelah login, admin langsung diarahkan ke daftar produk
    Route::get('/dashboard', function () {
        return redirect()->route('admin.produk.index');
    })->name('dashboard');

    Route::resource('produk', ProdukController::class)->except('show');

    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
});

// ===== LOGIN, REGISTER, LOGOUT (dari Breeze) =====
require __DIR__.'/auth.php';
