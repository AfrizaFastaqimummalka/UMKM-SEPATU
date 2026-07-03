<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Transaction;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $today = now()->toDateString();

        $totalProduk    = Product::where('is_active', true)->count();
        $totalTransaksi = Transaction::whereDate('created_at', $today)->count();
        $pendapatan     = Transaction::whereDate('created_at', $today)->where('status', 'completed')->sum('total');
        $stokMenurun    = Product::where('stock', '<=', 5)->where('is_active', true)->count();

        // Grafik penjualan 7 hari terakhir
        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $date   = now()->subDays($i)->toDateString();
            $label  = now()->subDays($i)->translatedFormat('D');
            $total  = Transaction::whereDate('created_at', $date)->where('status', 'completed')->sum('total');
            $grafik[] = ['label' => $label, 'total' => (float) $total, 'date' => $date];
        }

        $transaksiTerbaru = Transaction::with('cashier', 'items')
            ->latest()
            ->take(5)
            ->get();

        $topProduk = Product::withCount(['transactionItems as total_terjual' => function ($q) {
            $q->selectRaw('sum(quantity)');
        }])
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('livewire.dashboard', compact(
            'totalProduk', 'totalTransaksi', 'pendapatan',
            'stokMenurun', 'grafik', 'transaksiTerbaru', 'topProduk'
        ))->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
