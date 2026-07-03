<div class="fade-in space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-100">Riwayat Transaksi</h3>
            <p class="text-sm text-slate-500">Semua riwayat penjualan</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-card rounded-xl p-4 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2 flex-1 min-w-48">
            <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kode transaksi atau pelanggan..." class="bg-transparent text-slate-200 placeholder-slate-600 flex-1 outline-none text-sm">
        </div>
        <input wire:model.live="filterDate" type="date" class="input-dark text-sm w-40">
        <select wire:model.live="filterStatus" class="input-dark text-sm w-36">
            <option value="">Semua Status</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <select wire:model.live="filterPayment" class="input-dark text-sm w-36">
            <option value="">Semua Metode</option>
            <option value="cash">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="qris">QRIS</option>
        </select>
        @if($search || $filterDate || $filterStatus || $filterPayment)
        <button wire:click="$set('search', ''); $set('filterDate', ''); $set('filterStatus', ''); $set('filterPayment', '')"
            class="px-3 py-2 rounded-lg bg-slate-700 text-slate-400 hover:bg-slate-600 text-xs transition-colors">Reset</button>
        @endif
    </div>

    <!-- Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-dark">
                <thead><tr>
                    <th class="px-6 py-4 text-left">Kode</th>
                    <th class="px-6 py-4 text-left">Pelanggan</th>
                    <th class="px-6 py-4 text-left">Kasir</th>
                    <th class="px-6 py-4 text-center">Item</th>
                    <th class="px-6 py-4 text-right">Total</th>
                    <th class="px-6 py-4 text-center">Metode</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-left">Tanggal</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr wire:key="trx-{{ $trx->id }}">
                        <td class="px-6 py-4 font-mono text-amber-400 text-sm font-bold">{{ $trx->transaction_code }}</td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-200">{{ $trx->customer_name ?: '— Umum —' }}</p>
                            @if($trx->customer_phone) <p class="text-xs text-slate-500">{{ $trx->customer_phone }}</p> @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $trx->cashier->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center text-sm text-slate-300">{{ $trx->items->count() }}</td>
                        <td class="px-6 py-4 text-right font-bold text-slate-100">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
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
                        <td class="px-6 py-4 text-xs text-slate-400">
                            <p>{{ $trx->created_at->format('d/m/Y') }}</p>
                            <p>{{ $trx->created_at->format('H:i') }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="viewDetail({{ $trx->id }})"
                                    class="p-2 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition-colors" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank"
                                   class="p-2 rounded-lg bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 transition-colors" title="Cetak Struk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="text-slate-500">Belum ada transaksi</p>
                            <a href="{{ route('kasir.index') }}" class="btn-amber px-4 py-2 rounded-lg text-xs">Buat Transaksi</a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="px-6 py-4 border-t border-slate-800">{{ $transactions->links() }}</div>
        @endif
    </div>

    <!-- Modal Detail -->
    @if($showDetailModal && $detail)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay" wire:click.self="$set('showDetailModal', false)">
        <div class="glass-card rounded-2xl w-full max-w-lg mx-4 shadow-2xl fade-in border border-slate-700" style="max-height: 90vh; overflow-y: auto;">
            <div class="p-6 border-b border-slate-700 flex items-center justify-between sticky top-0 bg-slate-900/90 backdrop-blur-sm">
                <div>
                    <h4 class="font-bold text-amber-400 font-mono">{{ $detail->transaction_code }}</h4>
                    <p class="text-xs text-slate-500">{{ $detail->created_at->format('d F Y, H:i') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('transaksi.struk', $detail->id) }}" target="_blank" class="btn-amber px-3 py-1.5 rounded-lg text-xs flex items-center gap-1">
                        🧾 Cetak Struk
                    </a>
                    <button wire:click="$set('showDetailModal', false)" class="text-slate-500 hover:text-slate-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <!-- Info transaksi -->
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-slate-500 text-xs">Kasir</p><p class="text-slate-200 font-medium">{{ $detail->cashier->name ?? '-' }}</p></div>
                    <div><p class="text-slate-500 text-xs">Pelanggan</p><p class="text-slate-200 font-medium">{{ $detail->customer_name ?: 'Umum' }}</p></div>
                    <div><p class="text-slate-500 text-xs">Metode Bayar</p><p class="text-slate-200 font-medium">{{ $detail->payment_method_label }}</p></div>
                    <div><p class="text-slate-500 text-xs">Status</p>
                        <span class="badge {{ $detail->status === 'completed' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($detail->status) }}</span>
                    </div>
                </div>

                <!-- Items -->
                <div class="bg-slate-900 rounded-xl overflow-hidden">
                    <div class="px-4 py-2 bg-slate-800 text-xs text-slate-500 font-semibold uppercase tracking-wider grid grid-cols-12">
                        <span class="col-span-6">Produk</span>
                        <span class="col-span-2 text-center">Qty</span>
                        <span class="col-span-2 text-right">Harga</span>
                        <span class="col-span-2 text-right">Subtotal</span>
                    </div>
                    @foreach($detail->items as $item)
                    <div class="px-4 py-3 grid grid-cols-12 text-sm border-b border-slate-800">
                        <div class="col-span-6">
                            <p class="text-slate-200 font-medium text-xs">{{ $item->product_name }}</p>
                            <p class="text-slate-600 font-mono text-xs">{{ $item->product_sku }}</p>
                        </div>
                        <div class="col-span-2 text-center text-slate-300">{{ $item->quantity }}</div>
                        <div class="col-span-2 text-right text-slate-400 text-xs">{{ number_format($item->unit_price, 0, ',', '.') }}</div>
                        <div class="col-span-2 text-right text-amber-400 text-xs font-semibold">{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>

                <!-- Ringkasan -->
                <div class="space-y-1.5">
                    <div class="flex justify-between text-sm"><span class="text-slate-400">Subtotal</span><span class="text-slate-200">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span></div>
                    @if($detail->discount > 0)
                    <div class="flex justify-between text-sm"><span class="text-slate-400">Diskon</span><span class="text-red-400">- Rp {{ number_format($detail->discount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between font-bold text-base pt-1 border-t border-slate-700">
                        <span class="text-slate-100">Total</span><span class="text-amber-400">Rp {{ number_format($detail->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm"><span class="text-slate-400">Bayar</span><span class="text-slate-200">Rp {{ number_format($detail->paid_amount, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-sm"><span class="text-slate-400">Kembalian</span><span class="text-emerald-400 font-semibold">Rp {{ number_format($detail->change_amount, 0, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
