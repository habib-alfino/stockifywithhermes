<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'sku',
        'description',
        'purchase_price',
        'selling_price',
        'image',
        'minimum_stock',
        'zero_stock_since',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'minimum_stock' => 'integer',
            'zero_stock_since' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function getCurrentStockAttribute(): int
    {
        if (array_key_exists('stock_in_sum', $this->attributes) || array_key_exists('stock_out_sum', $this->attributes)) {
            $in = (int) ($this->attributes['stock_in_sum'] ?? 0);
            $out = (int) ($this->attributes['stock_out_sum'] ?? 0);

            return max(0, $in - $out);
        }

        $in = (int) $this->stockTransactions()->where('status', 'completed')->where('type', 'in')->sum('quantity');
        $out = (int) $this->stockTransactions()->where('status', 'completed')->where('type', 'out')->sum('quantity');

        return max(0, $in - $out);
    }

    public function stockStatus(): string
    {
        $stock = $this->current_stock;
        if ($stock <= 0) {
            return 'habis';
        }
        if ($stock <= $this->minimum_stock) {
            return 'menipis';
        }

        return 'aman';
    }
}
