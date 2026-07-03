<div class="fade-in space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-100">Manajemen Kategori</h3>
            <p class="text-sm text-slate-500">Kelola kategori produk sepatu</p>
        </div>
        <button wire:click="openCreate" class="btn-amber px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Kategori
        </button>
    </div>

    <!-- Search -->
    <div class="glass-card rounded-xl p-4 flex items-center gap-3">
        <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kategori..." class="bg-transparent text-slate-200 placeholder-slate-600 flex-1 outline-none text-sm">
    </div>

    <!-- Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-dark">
                <thead><tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Kategori</th>
                    <th class="px-6 py-4 text-left">Slug</th>
                    <th class="px-6 py-4 text-left">Deskripsi</th>
                    <th class="px-6 py-4 text-center">Jumlah Produk</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr wire:key="cat-{{ $cat->id }}">
                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-slate-100">{{ $cat->name }}</span>
                        </td>
                        <td class="px-6 py-4 font-mono text-amber-400/80 text-xs">{{ $cat->slug }}</td>
                        <td class="px-6 py-4 text-slate-400 text-sm max-w-xs truncate">{{ $cat->description ?: '—' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge {{ $cat->products_count > 0 ? 'badge-success' : 'badge-info' }}">
                                {{ $cat->products_count }} produk
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="openEdit({{ $cat->id }})"
                                    class="p-2 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $cat->id }})"
                                    class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <p class="text-slate-500">Belum ada kategori</p>
                            <button wire:click="openCreate" class="btn-amber px-4 py-2 rounded-lg text-xs">Tambah Sekarang</button>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-slate-800">
            {{ $categories->links() }}
        </div>
        @endif
    </div>

    <!-- Modal Form -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay" wire:click.self="$set('showModal', false)">
        <div class="glass-card rounded-2xl w-full max-w-md mx-4 shadow-2xl fade-in border border-slate-700">
            <div class="p-6 border-b border-slate-700 flex items-center justify-between">
                <h4 class="font-bold text-slate-100">{{ $editId ? 'Edit Kategori' : 'Tambah Kategori' }}</h4>
                <button wire:click="$set('showModal', false)" class="text-slate-500 hover:text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="form-label">Nama Kategori *</label>
                    <input wire:model="name" type="text" class="input-dark" placeholder="cth: Sneakers, Formal, Sandal...">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea wire:model="description" rows="3" class="input-dark resize-none" placeholder="Deskripsi kategori..."></textarea>
                    @error('description') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="p-6 border-t border-slate-700 flex justify-end gap-3">
                <button wire:click="$set('showModal', false)" class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm font-medium">Batal</button>
                <button wire:click="save" wire:loading.attr="disabled" class="btn-amber px-5 py-2.5 rounded-xl text-sm">
                    <span wire:loading.remove>{{ $editId ? 'Simpan Perubahan' : 'Tambah Kategori' }}</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay" wire:click.self="$set('showDeleteModal', false)">
        <div class="glass-card rounded-2xl w-full max-w-sm mx-4 shadow-2xl fade-in border border-red-500/20">
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-red-500/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h4 class="font-bold text-slate-100 mb-2">Hapus Kategori?</h4>
                <p class="text-slate-400 text-sm mb-6">Tindakan ini tidak bisa dibatalkan. Kategori yang masih memiliki produk tidak bisa dihapus.</p>
                <div class="flex gap-3 justify-center">
                    <button wire:click="$set('showDeleteModal', false)" class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm font-medium">Batal</button>
                    <button wire:click="delete" class="btn-danger px-5 py-2.5 rounded-xl text-sm">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
