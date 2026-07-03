<div class="fade-in space-y-6"
    x-data="{
        photoPreview: @entangle('imagePreview').live,
        picking: false,

        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validasi ukuran maks 2MB
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2MB!');
                event.target.value = '';
                return;
            }

            // Validasi tipe
            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar!');
                event.target.value = '';
                return;
            }

            this.picking = true;
            const reader = new FileReader();
            reader.onload = (e) => {
                const base64 = e.target.result;
                this.photoPreview = base64;
                // Kirim ke Livewire
                $wire.set('imageData', base64);
                this.picking = false;
            };
            reader.readAsDataURL(file);
        },

        removePhoto() {
            this.photoPreview = '';
            $wire.call('removePhoto');
            // Reset input file
            const inp = document.getElementById('foto-produk-input');
            if (inp) inp.value = '';
        }
    }"
    @reset-photo-preview.window="photoPreview = ''; const inp = document.getElementById('foto-produk-input'); if (inp) inp.value = '';">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-100">Manajemen Produk</h3>
            <p class="text-sm text-slate-500">Kelola katalog sepatu Anda</p>
        </div>
        <button wire:click="openCreate" class="btn-amber px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Produk
        </button>
    </div>

    <!-- Filters -->
    <div class="glass-card rounded-xl p-4 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2 flex-1 min-w-48">
            <svg class="w-4 h-4 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, SKU, brand..." class="bg-transparent text-slate-200 placeholder-slate-600 flex-1 outline-none text-sm">
        </div>
        <select wire:model.live="filterCategory" class="input-dark text-sm w-44">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterSupplier" class="input-dark text-sm w-44">
            <option value="">Semua Supplier</option>
            @foreach($suppliers as $sup)
            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse($products as $produk)
        <div class="product-card glass-card rounded-2xl overflow-hidden border border-slate-700/50">
            <!-- Image -->
            <div class="h-44 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center relative overflow-hidden">
                @if($produk->image_data)
                    <img src="{{ $produk->image_data }}" alt="{{ $produk->name }}"
                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                @else
                    <div class="flex flex-col items-center gap-2 text-slate-700">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs">Belum ada foto</span>
                    </div>
                @endif

                <!-- Stock badge -->
                <div class="absolute top-2 right-2">
                    @if(!$produk->is_active)
                        <span class="badge badge-danger">Non-aktif</span>
                    @elseif($produk->stock <= 0)
                        <span class="badge badge-danger">Habis</span>
                    @elseif($produk->stock <= 5)
                        <span class="badge badge-warning">Stok {{ $produk->stock }}</span>
                    @else
                        <span class="badge badge-success">Stok {{ $produk->stock }}</span>
                    @endif
                </div>

                <!-- Category badge -->
                <div class="absolute top-2 left-2">
                    <span class="badge badge-info">{{ $produk->category->name ?? '-' }}</span>
                </div>

                <!-- Edit foto overlay on hover -->
                <button wire:click="openEdit({{ $produk->id }})"
                    class="absolute inset-0 bg-black/0 hover:bg-black/50 flex items-center justify-center opacity-0 hover:opacity-100 transition-all duration-200 group">
                    <div class="flex items-center gap-2 text-white font-semibold text-sm bg-amber-500 px-4 py-2 rounded-lg transform translate-y-2 group-hover:translate-y-0 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </div>
                </button>
            </div>

            <div class="p-4 space-y-2">
                <div>
                    <p class="font-semibold text-slate-100 text-sm leading-tight">{{ $produk->name }}</p>
                    <p class="text-xs text-slate-500 font-mono">{{ $produk->sku }}</p>
                    @if($produk->brand) <p class="text-xs text-amber-400/80">{{ $produk->brand }}</p> @endif
                </div>
                @if($produk->size || $produk->color)
                <div class="flex gap-2 flex-wrap">
                    @if($produk->size) <span class="text-xs bg-slate-800 text-slate-400 px-2 py-0.5 rounded">Sz: {{ $produk->size }}</span> @endif
                    @if($produk->color) <span class="text-xs bg-slate-800 text-slate-400 px-2 py-0.5 rounded">{{ $produk->color }}</span> @endif
                </div>
                @endif
                <div class="pt-1">
                    <p class="text-xs text-slate-500">Harga Jual</p>
                    <p class="font-bold text-amber-400 text-base">Rp {{ number_format($produk->sell_price, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-600">Beli: Rp {{ number_format($produk->buy_price, 0, ',', '.') }}</p>
                </div>
                <div class="flex gap-2 pt-2">
                    <button wire:click="openEdit({{ $produk->id }})"
                        class="flex-1 py-2 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition-colors text-xs font-medium">Edit</button>
                    <button wire:click="confirmDelete({{ $produk->id }})"
                        class="flex-1 py-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors text-xs font-medium">Nonaktif</button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-4 py-24 text-center">
            <div class="flex flex-col items-center gap-3">
                <svg class="w-16 h-16 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-slate-500">Belum ada produk</p>
                <button wire:click="openCreate" class="btn-amber px-4 py-2 rounded-lg text-xs">Tambah Produk Pertama</button>
            </div>
        </div>
        @endforelse
    </div>

    @if($products->hasPages())
    <div class="glass-card rounded-xl px-6 py-4">{{ $products->links() }}</div>
    @endif

    <!-- ============================================================ -->
    <!-- Modal Form Produk + Photo Picker                              -->
    <!-- ============================================================ -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay" wire:click.self="$set('showModal', false)">
        <div class="glass-card rounded-2xl w-full max-w-2xl mx-4 shadow-2xl fade-in border border-slate-700"
             style="max-height: 90vh; overflow-y: auto;">

            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-700 flex items-center justify-between sticky top-0 bg-slate-900/95 backdrop-blur-sm z-10">
                <h4 class="font-bold text-slate-100 text-lg">{{ $editId ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' }}</h4>
                <button wire:click="$set('showModal', false)" class="text-slate-500 hover:text-slate-300 p-1 rounded-lg hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-6">

                <!-- ===================== PHOTO PICKER ===================== -->
                <div>
                    <label class="form-label mb-3">📷 Foto Produk</label>

                    <div class="flex items-start gap-4">

                        <!-- Preview Area -->
                        <div class="relative flex-shrink-0">
                            <div class="w-32 h-32 rounded-2xl overflow-hidden border-2 transition-colors duration-200"
                                 :class="photoPreview ? 'border-amber-500/50' : 'border-dashed border-slate-600'">
                                <!-- Jika ada preview -->
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Preview"
                                         class="w-full h-full object-cover">
                                </template>
                                <!-- Placeholder jika belum ada foto -->
                                <template x-if="!photoPreview">
                                    <div class="w-full h-full bg-slate-800 flex flex-col items-center justify-center gap-1">
                                        <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-xs text-slate-600">No photo</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Tombol hapus foto (muncul jika ada foto) -->
                            <template x-if="photoPreview">
                                <button @click="removePhoto()"
                                    class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600 transition-colors shadow-lg"
                                    title="Hapus foto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </template>

                            <!-- Loading indicator saat proses -->
                            <template x-if="picking">
                                <div class="absolute inset-0 rounded-2xl bg-black/60 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-amber-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                    </svg>
                                </div>
                            </template>
                        </div>

                        <!-- Upload Controls -->
                        <div class="flex-1 space-y-3">
                            <!-- Hidden file input -->
                            <input type="file" id="foto-produk-input" accept="image/*"
                                   class="hidden" @change="handleFile($event)">

                            <!-- Tombol pilih foto -->
                            <button type="button"
                                @click="document.getElementById('foto-produk-input').click()"
                                class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-amber-500/40 bg-amber-500/5 hover:bg-amber-500/10 hover:border-amber-500/60 text-amber-400 transition-all duration-200 cursor-pointer group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <div class="text-left">
                                    <p class="font-semibold text-sm" x-text="photoPreview ? '🔄 Ganti Foto' : '📸 Pilih Foto'"></p>
                                    <p class="text-xs text-amber-400/60">JPG, PNG, WebP — Maks. 2MB</p>
                                </div>
                            </button>

                            <!-- Info  -->
                            <div class="bg-slate-800/50 rounded-lg p-3 space-y-1">
                                <p class="text-xs text-slate-400 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                    Foto disimpan langsung di database
                                </p>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Tidak perlu upload ke server terpisah
                                </p>
                                <template x-if="photoPreview">
                                    <p class="text-xs text-emerald-400 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        ✓ Foto siap disimpan
                                    </p>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-slate-700/50"></div>

                <!-- ============== FORM FIELDS ============== -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="form-label">Nama Produk *</label>
                        <input wire:model="name" type="text" class="input-dark" placeholder="cth: Nike Air Max 270">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">SKU *</label>
                        <input wire:model="sku" type="text" class="input-dark" placeholder="cth: NK-AM270-001">
                        @error('sku') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Brand</label>
                        <input wire:model="brand" type="text" class="input-dark" placeholder="Nike, Adidas, Vans...">
                        @error('brand') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Kategori *</label>
                        <select wire:model="category_id" class="input-dark">
                            <option value="0">Pilih Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Supplier</label>
                        <select wire:model="supplier_id" class="input-dark">
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Ukuran</label>
                        <input wire:model="size" type="text" class="input-dark" placeholder="38, 39, 40 / All Size...">
                    </div>

                    <div>
                        <label class="form-label">Warna</label>
                        <input wire:model="color" type="text" class="input-dark" placeholder="Hitam, Putih, Merah...">
                    </div>

                    <div>
                        <label class="form-label">Harga Beli (Rp) *</label>
                        <input wire:model="buy_price" type="number" min="0" step="1000" class="input-dark" placeholder="0">
                        @error('buy_price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Harga Jual (Rp) *</label>
                        <input wire:model="sell_price" type="number" min="0" step="1000" class="input-dark" placeholder="0">
                        @error('sell_price') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Stok *</label>
                        <input wire:model="stock" type="number" min="0" class="input-dark" placeholder="0">
                        @error('stock') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Status</label>
                        <select wire:model="is_active" class="input-dark">
                            <option value="1">Aktif</option>
                            <option value="0">Non-aktif</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">Deskripsi</label>
                        <textarea wire:model="description" rows="3" class="input-dark resize-none"
                                  placeholder="Deskripsi produk, bahan, fitur..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 border-t border-slate-700 flex justify-end gap-3 sticky bottom-0 bg-slate-900/95 backdrop-blur-sm">
                <button wire:click="$set('showModal', false)"
                    class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm font-medium">
                    Batal
                </button>
                <button wire:click="save" wire:loading.attr="disabled"
                    class="btn-amber px-6 py-2.5 rounded-xl text-sm">
                    <span wire:loading.remove wire:target="save">
                        {{ $editId ? '💾 Simpan Perubahan' : '✅ Tambah Produk' }}
                    </span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Konfirmasi Nonaktif -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay">
        <div class="glass-card rounded-2xl w-full max-w-sm mx-4 shadow-2xl fade-in border border-orange-500/20">
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-orange-500/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <h4 class="font-bold text-slate-100 mb-2">Nonaktifkan Produk?</h4>
                <p class="text-slate-400 text-sm mb-6">Produk akan disembunyikan dari kasir tapi data & foto tetap tersimpan di database.</p>
                <div class="flex gap-3 justify-center">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-5 py-2.5 rounded-xl bg-slate-700 text-slate-300 hover:bg-slate-600 transition-colors text-sm">Batal</button>
                    <button wire:click="delete" class="btn-danger px-5 py-2.5 rounded-xl text-sm">Ya, Nonaktifkan</button>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
