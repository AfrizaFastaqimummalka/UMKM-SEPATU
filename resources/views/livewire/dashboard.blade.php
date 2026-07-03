<div class="fade-in space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Total Produk -->
        <div class="glass-card rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-amber flex items-center justify-center shadow-lg flex-shrink-0">
                <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Produk</p>
                <p class="text-2xl font-bold text-slate-100">{{ number_format($totalProduk) }}</p>
                <p class="text-xs text-amber-400">produk aktif</p>
            </div>
        </div>

        <!-- Transaksi Hari Ini -->
        <div class="glass-card rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-blue flex items-center justify-center shadow-lg flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Transaksi Hari Ini</p>
                <p class="text-2xl font-bold text-slate-100">{{ number_format($totalTransaksi) }}</p>
                <p class="text-xs text-blue-400">transaksi</p>
            </div>
        </div>

        <!-- Pendapatan Hari Ini -->
        <div class="glass-card rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-green flex items-center justify-center shadow-lg flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-slate-100">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
                <p class="text-xs text-emerald-400">total penjualan</p>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="glass-card rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-red flex items-center justify-center shadow-lg flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Stok Menipis</p>
                <p class="text-2xl font-bold text-slate-100">{{ number_format($stokMenurun) }}</p>
                <p class="text-xs text-red-400">produk ≤ 5 stok</p>
            </div>
        </div>
    </div>

    <!-- Grafik + Top Produk -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <!-- Grafik Penjualan 7 Hari -->
        <div class="xl:col-span-2 glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-slate-100">Grafik Penjualan</h3>
                    <p class="text-xs text-slate-500">7 hari terakhir</p>
                </div>
                <span class="badge badge-success">Live</span>
            </div>
            <div style="height: 220px; position: relative;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Top Produk -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-100 mb-4">Top Produk Terlaris</h3>
            <div class="space-y-3">
                @forelse($topProduk as $index => $produk)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full {{ $index === 0 ? 'bg-amber-500 text-black' : ($index === 1 ? 'bg-slate-400 text-black' : 'bg-amber-900/50 text-amber-400') }} flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-200 truncate">{{ $produk->name }}</p>
                        <p class="text-xs text-slate-500">Terjual {{ number_format($produk->total_terjual ?? 0) }} pcs</p>
                    </div>
                </div>
                @empty
                <p class="text-slate-500 text-sm text-center py-4">Belum ada data penjualan</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 flex items-center justify-between border-b border-slate-800">
            <div>
                <h3 class="font-bold text-slate-100">Transaksi Terbaru</h3>
                <p class="text-xs text-slate-500">5 transaksi terakhir</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="text-amber-400 text-sm font-medium hover:text-amber-300 transition-colors">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-dark">
                <thead><tr>
                    <th class="px-6 py-3 text-left">Kode</th>
                    <th class="px-6 py-3 text-left">Pelanggan</th>
                    <th class="px-6 py-3 text-left">Kasir</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3 text-center">Metode</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                    <tr>
                        <td class="px-6 py-4 font-mono text-amber-400 text-sm">{{ $trx->transaction_code }}</td>
                        <td class="px-6 py-4 text-sm text-slate-300">{{ $trx->customer_name ?: '— Umum —' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $trx->cashier->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-slate-100">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge {{ $trx->payment_method === 'cash' ? 'badge-success' : ($trx->payment_method === 'qris' ? 'badge-info' : 'badge-warning') }}">
                                {{ strtoupper($trx->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge {{ $trx->status === 'completed' ? 'badge-success' : ($trx->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank"
                               class="text-xs text-amber-400 hover:text-amber-300 font-medium transition-colors">🧾 Struk</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-slate-500">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    const labels = @json(collect($grafik)->pluck('label'));
    const data   = @json(collect($grafik)->pluck('total'));

    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#f59e0b',
                pointRadius: 5,
                pointHoverRadius: 7,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    borderColor: '#334155',
                    borderWidth: 1,
                    titleColor: '#94a3b8',
                    bodyColor: '#f59e0b',
                    callbacks: {
                        label: (ctx) => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b', font: { size: 11 } } },
                y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b', font: { size: 11 }, callback: (v) => 'Rp ' + (v/1000) + 'k' } }
            }
        }
    });
</script>
@endpush
