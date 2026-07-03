<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'supplier_id', 'name', 'sku', 'brand',
        'size', 'color', 'buy_price', 'sell_price', 'stock',
        'image_path', 'image_data', 'description', 'is_active',
    ];

    protected $casts = [
        'buy_price'  => 'decimal:2',
        'sell_price' => 'decimal:2',
        'is_active'  => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= 5;
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->buy_price <= 0) return 0;
        return (($this->sell_price - $this->buy_price) / $this->buy_price) * 100;
    }
}
