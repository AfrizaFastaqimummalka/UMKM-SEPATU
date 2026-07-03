<?php

namespace App\Livewire\Kasir;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class KasirIndex extends Component
{
    public string $search = '';
    public array $cart = [];
    public string $customerName = '';
    public string $customerPhone = '';
    public string $paymentMethod = 'cash';
    public string $discount = '0';
    public string $paidAmount = '0';
    public string $notes = '';

    public ?int $lastTransactionId = null;

    public function addToCart(int $productId): void
    {
        $product = Product::find($productId);
        if (!$product || $product->stock <= 0) return;

        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['qty'] < $product->stock) {
                $this->cart[$productId]['qty']++;
                $this->cart[$productId]['subtotal'] = $this->cart[$productId]['qty'] * $this->cart[$productId]['price'];
            }
        } else {
            $this->cart[$productId] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'sku'      => $product->sku,
                'price'    => (float) $product->sell_price,
                'stock'    => $product->stock,
                'qty'      => 1,
                'subtotal' => (float) $product->sell_price,
            ];
        }
    }

    public function updateQty(int $productId, int $qty): void
    {
        if ($qty <= 0) {
            $this->removeFromCart($productId);
            return;
        }
        $stock = Product::find($productId)?->stock ?? 0;
        $this->cart[$productId]['qty']      = min($qty, $stock);
        $this->cart[$productId]['subtotal'] = $this->cart[$productId]['qty'] * $this->cart[$productId]['price'];
    }

    public function removeFromCart(int $productId): void
    {
        unset($this->cart[$productId]);
    }

    public function clearCart(): void
    {
        $this->cart          = [];
        $this->customerName  = '';
        $this->customerPhone = '';
        $this->paymentMethod = 'cash';
        $this->discount      = '0';
        $this->paidAmount    = '0';
        $this->notes         = '';
    }

    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum('subtotal');
    }

    public function getDiscountAmountProperty(): float
    {
        return (float) $this->discount;
    }

    public function getTotalProperty(): float
    {
        return max(0, $this->subtotal - $this->discountAmount);
    }

    public function getChangeProperty(): float
    {
        return max(0, (float) $this->paidAmount - $this->total);
    }

    public function processTransaction(): void
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang belanja kosong!');
            return;
        }

        if ((float) $this->paidAmount < $this->total) {
            session()->flash('error', 'Pembayaran kurang dari total!');
            return;
        }

        DB::transaction(function () {
            $transaction = Transaction::create([
                'transaction_code' => Transaction::generateCode(),
                'cashier_id'       => Auth::id(),
                'customer_name'    => $this->customerName,
                'customer_phone'   => $this->customerPhone,
                'payment_method'   => $this->paymentMethod,
                'subtotal'         => $this->subtotal,
                'discount'         => $this->discountAmount,
                'tax'              => 0,
                'total'            => $this->total,
                'paid_amount'      => (float) $this->paidAmount,
                'change_amount'    => $this->change,
                'notes'            => $this->notes,
                'status'           => 'completed',
            ]);

            foreach ($this->cart as $productId => $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $productId,
                    'product_name'   => $item['name'],
                    'product_sku'    => $item['sku'],
                    'quantity'       => $item['qty'],
                    'unit_price'     => $item['price'],
                    'subtotal'       => $item['subtotal'],
                ]);

                // Kurangi stok
                Product::find($productId)->decrement('stock', $item['qty']);
            }

            $this->lastTransactionId = $transaction->id;
        });

        $this->clearCart();
        $this->dispatch('transaction-success', id: $this->lastTransactionId);
        session()->flash('success', 'Transaksi berhasil! Silakan cetak struk.');
    }

    public function render()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($this->search, fn($q) => $q->where('name', 'ilike', '%' . $this->search . '%')
                ->orWhere('sku', 'ilike', '%' . $this->search . '%')
                ->orWhere('brand', 'ilike', '%' . $this->search . '%'))
            ->latest()
            ->take(24)
            ->get();

        return view('livewire.kasir.kasir-index', compact('products'))
            ->layout('layouts.app', ['title' => 'Kasir / POS']);
    }
}
