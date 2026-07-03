<div class="fade-in h-full" x-data="{ showStruk: @entangle('lastTransactionId').live }"
    x-on:transaction-success.window="showStruk = $event.detail.id">

    <div class="grid grid-cols-1 xl:grid-cols-5 gap-6 h-full">

        <!-- Kiri: Katalog Produk -->
        <div class="xl:col-span-3 space-y-4">
            <!-- Search bar produk -->
            <div class="glass-card rounded-xl p-4 flex items-center gap-3">
                <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input wire:model.live.debounce.200ms="search" type="text" placeholder="Cari produk, SKU, brand..." class="bg-transparent text-slate-200 placeholder-slate-600 flex-1 outline-none text-sm">
                @if($search)
                <button wire:click="$set('search', '')" class="text-slate-500 hover:text-slate-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                @endif
            </div>

            <!-- Grid produk -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" style="max-height: calc(100vh - 250px); overflow-y: auto;">
                @forelse($products as $produk)
                <button wire:click="addToCart({{ $produk->id }})"
                    class="product-card glass-card rounded-xl p-3 text-left border border-slate-700/50 hover:border-amber-500/40 group relative">
                    <!-- Gambar -->
                    <div class="h-24 rounded-lg bg-slate-800 flex items-center justify-center mb-3 overflow-hidden">
                        @if($produk->image_data)
                            <img src="{{ $produk->image_data }}" alt="{{ $produk->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-10 h-10 text-slate-700 group-hover:text-slate-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>
                    <p class="text-xs font-semibold text-slate-200 leading-tight mb-0.5 line-clamp-2">{{ $produk->name }}</p>
                    @if($produk->brand) <p class="text-xs text-slate-500 mb-1">{{ $produk->brand }}</p> @endif
                    <p class="text-sm font-bold text-amber-400">Rp {{ number_format($produk->sell_price, 0, ',', '.') }}</p>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-xs text-slate-600">Stok: {{ $produk->stock }}</span>
                        @if($produk->stock <= 5 && $produk->stock > 0)
                        <span class="badge badge-warning text-xs">Low</span>
                        @endif
                    </div>
                    <!-- Add indicator -->
                    <div class="absolute top-2 right-2 w-6 h-6 rounded-full bg-amber-500 text-black flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                </button>
                @empty
                <div class="col-span-3 py-20 text-center">
                    <p class="text-slate-500">{{ $search ? 'Produk tidak ditemukan' : 'Tidak ada produk tersedia' }}</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Kanan: Keranjang & Pembayaran -->
        <div class="xl:col-span-2 flex flex-col glass-card rounded-2xl overflow-hidden border border-slate-700/50">
            <!-- Header Keranjang -->
            <div class="p-4 border-b border-slate-800 flex items-center justify-between bg-slate-800/50">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="font-bold text-slate-100">Keranjang</span>
                    @if(count($cart) > 0)
                    <span class="bg-amber-500 text-black text-xs font-bold px-2 py-0.5 rounded-full">{{ count($cart) }}</span>
                    @endif
                </div>
                @if(count($cart) > 0)
                <button wire:click="clearCart" class="text-xs text-red-400 hover:text-red-300 transition-colors">Bersihkan</button>
                @endif
            </div>

            <!-- Items -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3" style="max-height: 280px;">
                @forelse($cart as $id => $item)
                <div class="cart-item pb-3 flex items-start gap-3 fade-in" wire:key="cart-{{ $id }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-200 truncate">{{ $item['name'] }}</p>
                        <p class="text-xs text-amber-400">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <button wire:click="updateQty({{ $id }}, {{ $item['qty'] - 1 }})"
                            class="w-7 h-7 rounded-full bg-slate-700 hover:bg-slate-600 text-slate-300 flex items-center justify-center text-sm transition-colors">−</button>
                        <span class="w-6 text-center text-sm font-semibold text-slate-100">{{ $item['qty'] }}</span>
                        <button wire:click="updateQty({{ $id }}, {{ $item['qty'] + 1 }})"
                            class="w-7 h-7 rounded-full bg-slate-700 hover:bg-slate-600 text-slate-300 flex items-center justify-center text-sm transition-colors">+</button>
                        <button wire:click="removeFromCart({{ $id }})" class="w-7 h-7 rounded-full bg-red-500/10 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p class="text-slate-600 text-sm">Klik produk untuk menambahkan</p>
                </div>
                @endforelse
            </div>

            <!-- Info Pelanggan & Pembayaran -->
            <div class="p-4 border-t border-slate-800 space-y-3 bg-slate-800/30">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="form-label">Nama Pelanggan</label>
                        <input wire:model="customerName" type="text" class="input-dark text-sm py-2" placeholder="Opsional">
                    </div>
                    <div>
                        <label class="form-label">No. HP</label>
                        <input wire:model="customerPhone" type="text" class="input-dark text-sm py-2" placeholder="Opsional">
                    </div>
                </div>

                <div>
                    <label class="form-label">Metode Pembayaran</label>
                    <div class="flex gap-2">
                        @foreach(['cash' => '💵 Tunai', 'transfer' => '🏦 Transfer', 'qris' => '📱 QRIS'] as $val => $label)
                        <button wire:click="$set('paymentMethod', '{{ $val }}')"
                            class="flex-1 py-2 rounded-lg text-xs font-medium transition-all border {{ $paymentMethod === $val ? 'bg-amber-500/20 border-amber-500 text-amber-400' : 'bg-slate-800 border-slate-700 text-slate-400 hover:border-slate-600' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="bg-slate-900 rounded-xl p-3 space-y-1.5">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Subtotal</span>
                        <span class="text-slate-200">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm items-center">
                        <span class="text-slate-400">Diskon</span>
                        <input wire:model.lazy="discount" type="number" min="0" class="w-28 bg-transparent text-right text-amber-400 outline-none text-sm border-b border-slate-700 focus:border-amber-500 py-0.5" placeholder="0">
                    </div>
                    <div class="flex justify-between font-bold text-base pt-1 border-t border-slate-700">
                        <span class="text-slate-100">TOTAL</span>
                        <span class="text-amber-400">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div>
                    <label class="form-label">Bayar (Rp)</label>
                    <input wire:model.lazy="paidAmount" type="number" min="{{ $this->total }}" class="input-dark text-xl font-bold text-amber-400 text-center" placeholder="0">
                    @if((float)$paidAmount >= $this->total && $this->total > 0)
                    <p class="text-center text-emerald-400 font-bold text-sm mt-1">Kembalian: Rp {{ number_format($this->change, 0, ',', '.') }}</p>
                    @endif
                </div>

                <button wire:click="processTransaction" wire:loading.attr="disabled"
                    class="w-full btn-amber py-4 rounded-xl font-bold text-base flex items-center justify-center gap-2 disabled:opacity-50">
                    <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <svg wire:loading class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    <span wire:loading.remove>Proses Transaksi</span>
                    <span wire:loading>Memproses...</span>
                </button>
            </div>
        </div>
    </div>

</div>
