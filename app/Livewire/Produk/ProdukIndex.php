<?php

namespace App\Livewire\Produk;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class ProdukIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterCategory = '';
    public string $filterSupplier = '';
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editId = null;
    public ?int $deleteId = null;

    // Form fields
    public int $category_id = 0;
    public ?int $supplier_id = null;
    public string $name = '';
    public string $sku = '';
    public string $brand = '';
    public string $size = '';
    public string $color = '';
    public string $buy_price = '0';
    public string $sell_price = '0';
    public int $stock = 0;
    public string $description = '';
    public bool $is_active = true;

    // Foto base64 — dikirim dari JavaScript via Livewire JS API
    public string $imageData = '';
    public string $imagePreview = '';  // Untuk preview saat edit

    protected function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'name'        => 'required|string|max:200',
            'sku'         => 'required|string|max:50|unique:products,sku,' . ($this->editId ?? 'NULL'),
            'brand'       => 'nullable|string|max:100',
            'size'        => 'nullable|string|max:20',
            'color'       => 'nullable|string|max:50',
            'buy_price'   => 'required|numeric|min:0',
            'sell_price'  => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ];
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterCategory(): void { $this->resetPage(); }
    public function updatingFilterSupplier(): void { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['name', 'sku', 'brand', 'size', 'color', 'buy_price', 'sell_price',
            'description', 'editId', 'imageData', 'imagePreview']);
        $this->category_id = 0;
        $this->supplier_id = null;
        $this->stock       = 0;
        $this->buy_price   = '0';
        $this->sell_price  = '0';
        $this->is_active   = true;
        $this->showModal   = true;

        // Reset JS preview setelah modal dibuka
        $this->dispatch('reset-photo-preview');
    }

    public function openEdit(int $id): void
    {
        $p = Product::findOrFail($id);
        $this->editId       = $id;
        $this->category_id  = $p->category_id;
        $this->supplier_id  = $p->supplier_id;
        $this->name         = $p->name;
        $this->sku          = $p->sku;
        $this->brand        = $p->brand ?? '';
        $this->size         = $p->size ?? '';
        $this->color        = $p->color ?? '';
        $this->buy_price    = (string) $p->buy_price;
        $this->sell_price   = (string) $p->sell_price;
        $this->stock        = $p->stock;
        $this->description  = $p->description ?? '';
        $this->is_active    = $p->is_active;
        $this->imageData    = ''; // Foto baru belum dipilih
        $this->imagePreview = $p->image_data ?? ''; // Tampilkan foto lama sebagai preview
        $this->showModal    = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'category_id' => $this->category_id,
            'supplier_id' => $this->supplier_id,
            'name'        => $this->name,
            'sku'         => $this->sku,
            'brand'       => $this->brand,
            'size'        => $this->size,
            'color'       => $this->color,
            'buy_price'   => $this->buy_price,
            'sell_price'  => $this->sell_price,
            'stock'       => $this->stock,
            'description' => $this->description,
            'is_active'   => $this->is_active,
        ];

        // Simpan foto baru jika ada yang dipilih
        if (!empty($this->imageData)) {
            $data['image_data'] = $this->imageData;
        }

        if ($this->editId) {
            Product::findOrFail($this->editId)->update($data);
            session()->flash('success', 'Produk berhasil diperbarui!');
        } else {
            Product::create($data);
            session()->flash('success', 'Produk berhasil ditambahkan!');
        }

        $this->showModal = false;
        $this->reset(['name', 'sku', 'brand', 'size', 'color', 'buy_price', 'sell_price',
            'description', 'editId', 'imageData', 'imagePreview']);
        $this->is_active = true;
    }

    public function removePhoto(): void
    {
        $this->imageData    = '';
        $this->imagePreview = '';

        if ($this->editId) {
            Product::findOrFail($this->editId)->update(['image_data' => null]);
        }

        $this->dispatch('reset-photo-preview');
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId        = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $product = Product::findOrFail($this->deleteId);
        $product->update(['is_active' => false]);
        session()->flash('success', 'Produk berhasil dinonaktifkan!');
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $products = Product::with(['category', 'supplier'])
            ->when($this->search, fn($q) => $q->where('name', 'ilike', '%' . $this->search . '%')
                ->orWhere('sku', 'ilike', '%' . $this->search . '%')
                ->orWhere('brand', 'ilike', '%' . $this->search . '%'))
            ->when($this->filterCategory, fn($q) => $q->where('category_id', $this->filterCategory))
            ->when($this->filterSupplier, fn($q) => $q->where('supplier_id', $this->filterSupplier))
            ->latest()
            ->paginate(12);

        $categories = Category::orderBy('name')->get();
        $suppliers  = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('livewire.produk.produk-index', compact('products', 'categories', 'suppliers'))
            ->layout('layouts.app', ['title' => 'Manajemen Produk']);
    }
}
