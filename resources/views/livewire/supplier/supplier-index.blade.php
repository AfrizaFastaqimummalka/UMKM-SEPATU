<div class="fade-in space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-100">Manajemen Supplier</h3>
            <p class="text-sm text-slate-500">Kelola data pemasok sepatu</p>
        </div>
        <button wire:click="openCreate" class="btn-amber px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Supplier
        </button>
    </div>

    <!-- Search -->
    <div class="glass-card rounded-xl p-4 flex items-center gap-3">
        <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari supplier, telepon, atau email..." class="bg-transparent text-slate-200 placeholder-slate-600 flex-1 outline-none text-sm">
    </div>

    <!-- Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-dark">
                <thead><tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Supplier</th>
                    <th class="px-6 py-4 text-left">Kontak</th>
                    <th class="px-6 py-4 text-left">Alamat</th>
                    <th class="px-6 py-4 text-center">Produk</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr></thead>
                <tbody>
                    @forelse($suppliers as $sup)
                    <tr wire:key="sup-{{ $sup->id }}">
                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-100">{{ $sup->name }}</p>
                            @if($sup->contact_person)
                            <p class="text-xs text-slate-500">CP: {{ $sup->contact_person }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($sup->phone) <p class="text-sm text-slate-300">📞 {{ $sup->phone }}</p> @endif
                            @if($sup->email) <p class="text-xs text-slate-500">✉ {{ $sup->email }}</p> @endif
                        </td>
                        <td class="px-6 py-4 text-slate-400 text-sm max-w-xs truncate">{{ $sup->address ?: '—' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge badge-info">{{ $sup->products_count }} produk</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge {{ $sup->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $sup->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="openEdit({{ $sup->id }})"
                                    class="p-2 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $sup->id }})"
                                    class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p class="text-slate-500">Belum ada supplier</p>
                            <button wire:click="openCreate" class="btn-amber px-4 py-2 rounded-lg text-xs">Tambah Sekarang</button>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
        <div class="px-6 py-4 border-t border-slate-800">{{ $suppliers->links() }}</div>
        @endif
    </div>

    <!-- Modal Form Supplier -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay" wire:click.self="$set('showModal', false)">
        <div class="glass-card rounded-2xl w-full max-w-lg mx-4 shadow-2xl fade-in border border-slate-700 max-h-screen overflow-y-auto">
            <div class="p-6 border-b border-slate-700 flex items-center justify-between sticky top-0 bg-slate-800/80 backdrop-blur-sm">
                <h4 class="font-bold text-slate-100">{{ $editId ? 'Edit Supplier' : 'Tambah Supplier' }}</h4>
                <button wire:click="$set('showModal', false)" class="text-slate-500 hover:text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nama Supplier *</label>
                        <input wire:model="name" type="text" class="input-dark" placeholder="Nama perusahaan/supplier">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">No. Telepon</label>
                        <input wire:model="phone" type="text" class="input-dark" placeholder="08xx...">
                        @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input wire:model="email" type="email" class="input-dark" placeholder="supplier@email.com">
                        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Contact Person</label>
                        <input wire:model="contact_person" type="text" class="input-dark" placeholder="Nama PIC">
                        @error('contact_person') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select wire:model="is_active" class="input-dark">
                            <option value="1">Aktif</option>
                            <option value="0">Non-aktif</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Alamat</label>
                        <textarea wire:model="address" rows="3" class="input-dark resize-none" placeholder="Alamat lengkap supplier..."></textarea>
                        @error('address') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-slate-700 flex justify-end gap-3">
                <button wire:click="$set('showModal', false)" class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm font-medium">Batal</button>
                <button wire:click="save" wire:loading.attr="disabled" class="btn-amber px-5 py-2.5 rounded-xl text-sm">
                    <span wire:loading.remove>{{ $editId ? 'Simpan Perubahan' : 'Tambah Supplier' }}</span>
                    <span wire:loading>Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay">
        <div class="glass-card rounded-2xl w-full max-w-sm mx-4 shadow-2xl fade-in border border-red-500/20">
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-red-500/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h4 class="font-bold text-slate-100 mb-2">Hapus Supplier?</h4>
                <p class="text-slate-400 text-sm mb-6">Supplier yang masih memiliki produk tidak bisa dihapus.</p>
                <div class="flex gap-3 justify-center">
                    <button wire:click="$set('showDeleteModal', false)" class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm">Batal</button>
                    <button wire:click="delete" class="btn-danger px-5 py-2.5 rounded-xl text-sm">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
