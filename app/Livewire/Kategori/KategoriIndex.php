<?php

namespace App\Livewire\Kategori;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class KategoriIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editId = null;
    public ?int $deleteId = null;

    // Form fields
    public string $name = '';
    public string $description = '';

    protected function rules(): array
    {
        return [
            'name'        => 'required|string|max:100|unique:categories,name,' . ($this->editId ?? 'NULL'),
            'description' => 'nullable|string|max:500',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'description', 'editId']);
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editId      = $id;
        $this->name        = $category->name;
        $this->description = $category->description ?? '';
        $this->showModal   = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editId) {
            Category::findOrFail($this->editId)->update([
                'name'        => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Kategori berhasil diperbarui!');
        } else {
            Category::create([
                'name'        => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Kategori berhasil ditambahkan!');
        }

        $this->showModal = false;
        $this->reset(['name', 'description', 'editId']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId      = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $category = Category::findOrFail($this->deleteId);

        if ($category->products()->count() > 0) {
            session()->flash('error', 'Kategori tidak bisa dihapus karena masih memiliki produk!');
        } else {
            $category->delete();
            session()->flash('success', 'Kategori berhasil dihapus!');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $categories = Category::withCount('products')
            ->when($this->search, fn($q) => $q->where('name', 'ilike', '%' . $this->search . '%'))
            ->latest()
            ->paginate(10);

        return view('livewire.kategori.kategori-index', compact('categories'))
            ->layout('layouts.app', ['title' => 'Manajemen Kategori']);
    }
}
