<?php

namespace App\Models;

use App\Models\Store\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'description',
        'price',
        'cost_price',
        'sku',
        'emoji',
        'unit',
        'stock',
        'min_stock',
        'track_stock',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'cost_price'  => 'decimal:2',
        'track_stock' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope: hanya produk aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope: filter berdasarkan kategori
    public function scopeByCategory($query, $categoryId)
    {
        return $categoryId ? $query->where('category_id', $categoryId) : $query;
    }

    // Scope: pencarian nama
    public function scopeSearch($query, $keyword)
    {
        return $keyword
            ? $query->where('name', 'ilike', "%{$keyword}%")
            : $query;
    }

    // Cek stok menipis
    public function isLowStock(): bool
    {
        return $this->track_stock && $this->stock <= $this->min_stock;
    }

    // Format harga rupiah
    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
