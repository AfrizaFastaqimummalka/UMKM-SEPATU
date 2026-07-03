<?php

namespace App\Livewire\Transaksi;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;

class TransaksiIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterDate = '';
    public string $filterStatus = '';
    public string $filterPayment = '';
    public ?int $viewId = null;
    public bool $showDetailModal = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterDate(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function viewDetail(int $id): void
    {
        $this->viewId          = $id;
        $this->showDetailModal = true;
    }

    public function render()
    {
        $transactions = Transaction::with(['cashier', 'items'])
            ->when($this->search, fn($q) => $q->where('transaction_code', 'ilike', '%' . $this->search . '%')
                ->orWhere('customer_name', 'ilike', '%' . $this->search . '%'))
            ->when($this->filterDate, fn($q) => $q->whereDate('created_at', $this->filterDate))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterPayment, fn($q) => $q->where('payment_method', $this->filterPayment))
            ->latest()
            ->paginate(15);

        $detail = $this->viewId ? Transaction::with(['cashier', 'items.product'])->find($this->viewId) : null;

        return view('livewire.transaksi.transaksi-index', compact('transactions', 'detail'))
            ->layout('layouts.app', ['title' => 'Riwayat Transaksi']);
    }
}
