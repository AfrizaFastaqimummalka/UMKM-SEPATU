<?php

namespace App\Livewire\Supplier;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $showDeleteModal = false;
    public ?int $editId = null;
    public ?int $deleteId = null;

    // Form fields
    public string $name = '';
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $contact_person = '';
    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'name'           => 'required|string|max:150',
            'phone'          => 'nullable|string|max:20',
            'email'          => 'nullable|email|max:100',
            'address'        => 'nullable|string|max:500',
            'contact_person' => 'nullable|string|max:100',
            'is_active'      => 'boolean',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'phone', 'email', 'address', 'contact_person', 'editId']);
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $s = Supplier::findOrFail($id);
        $this->editId         = $id;
        $this->name           = $s->name;
        $this->phone          = $s->phone ?? '';
        $this->email          = $s->email ?? '';
        $this->address        = $s->address ?? '';
        $this->contact_person = $s->contact_person ?? '';
        $this->is_active      = $s->is_active;
        $this->showModal      = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = [
            'name'           => $this->name,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'address'        => $this->address,
            'contact_person' => $this->contact_person,
            'is_active'      => $this->is_active,
        ];

        if ($this->editId) {
            Supplier::findOrFail($this->editId)->update($data);
            session()->flash('success', 'Supplier berhasil diperbarui!');
        } else {
            Supplier::create($data);
            session()->flash('success', 'Supplier berhasil ditambahkan!');
        }

        $this->showModal = false;
        $this->reset(['name', 'phone', 'email', 'address', 'contact_person', 'editId']);
        $this->is_active = true;
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId        = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $supplier = Supplier::findOrFail($this->deleteId);

        if ($supplier->products()->count() > 0) {
            session()->flash('error', 'Supplier tidak bisa dihapus karena masih memiliki produk!');
        } else {
            $supplier->delete();
            session()->flash('success', 'Supplier berhasil dihapus!');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $suppliers = Supplier::withCount('products')
            ->when($this->search, fn($q) => $q->where('name', 'ilike', '%' . $this->search . '%')
                ->orWhere('phone', 'ilike', '%' . $this->search . '%')
                ->orWhere('email', 'ilike', '%' . $this->search . '%'))
            ->latest()
            ->paginate(10);

        return view('livewire.supplier.supplier-index', compact('suppliers'))
            ->layout('layouts.app', ['title' => 'Manajemen Supplier']);
    }
}
