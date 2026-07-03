<?php

use App\Livewire\Dashboard;
use App\Livewire\Kategori\KategoriIndex;
use App\Livewire\Supplier\SupplierIndex;
use App\Livewire\Produk\ProdukIndex;
use App\Livewire\Kasir\KasirIndex;
use App\Livewire\Transaksi\TransaksiIndex;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

// Landing → redirect ke dashboard atau login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Routes yang membutuhkan autentikasi
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Kategori
    Route::get('/kategori', KategoriIndex::class)->name('kategori.index');

    // Supplier
    Route::get('/supplier', SupplierIndex::class)->name('supplier.index');

    // Produk
    Route::get('/produk', ProdukIndex::class)->name('produk.index');

    // Kasir / POS
    Route::get('/kasir', KasirIndex::class)->name('kasir.index');

    // Transaksi
    Route::get('/transaksi', TransaksiIndex::class)->name('transaksi.index');

    // Struk Transaksi
    Route::get('/transaksi/{id}/struk', function ($id) {
        $transaction = Transaction::with(['cashier', 'items'])->findOrFail($id);
        return view('transaksi.struk', compact('transaction'));
    })->name('transaksi.struk');
});
