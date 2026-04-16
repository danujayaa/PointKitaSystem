<?php

use App\Models\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id', 'category_id', 'name', 'description', 'price',
        'cost_price', 'sku', 'barcode', 'image_url', 'emoji', 'unit',
        'stock', 'min_stock', 'track_stock', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'cost_price'  => 'decimal:2',
        'track_stock' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function store()    { return $this->belongsTo(Store::class); }
    public function category() { return $this->belongsTo(Category::class); }

    public function isLowStock(): bool
    {
        return $this->track_stock && $this->stock <= $this->min_stock;
    }

    public function isOutOfStock(): bool
    {
        return $this->track_stock && $this->stock <= 0;
    }

    // Scope: hanya produk aktif
    public function scopeActive($query) { return $query->where('is_active', true); }

    // Scope: stok menipis
    public function scopeLowStock($query)
    {
        return $query->where('track_stock', true)
                     ->whereColumn('stock', '<=', 'min_stock');
    }
}
