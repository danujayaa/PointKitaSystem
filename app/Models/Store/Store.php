<?php

namespace App\Models\Store;

use App\Models\Category;
use App\Models\Help\SupportTicket;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Inventory\Unit;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shift;
use App\Models\Store\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasUuids;

    protected $fillable = [
        'owner_id',
        'name',
        'business_type_id',
        'address',
        'phone',
        'email',
        'logo_url',
        'website',
        'tax_rate',
        'tax_enabled',
        'show_tax_on_receipt',
        'service_rate',
        'service_enabled',
        'show_service_on_receipt',
        'receipt_footer',
        'is_active',
    ];

    protected $casts = [
        'tax_enabled'  => 'boolean',
        'service_enabled'  => 'boolean',
        'is_active'    => 'boolean',
        'show_tax_on_receipt' => 'boolean',
        'show_service_on_receipt' => 'boolean',
        'tax_rate'     => 'float',
        'service_rate' => 'float',
    ];

    // ── Relasi ──────────────────────────────────────────────

    public function businessType()
    {
        return $this->belongsTo(BusinessType::class);
    }

    public function members()
    {
        return $this->hasMany(StoreMember::class);
    }

    public function payment()
    {
        return $this->hasMany(StorePaymentMethod::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(
            StorePaymentMethod::class
        );
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tickets()
    {
        return $this->hasMany(
            SupportTicket::class
        );
    }

    public function inventoryCategories()
    {
        return $this->hasMany(
            InventoryCategory::class,
            'store_id'
        );
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'store_id');
    }

    public function inventoryItems()
    {
        return $this->hasMany(
            InventoryItem::class,
            'store_id'
        );
    }
    
    public function shifts()
    {
        return $this->hasMany(
            Shift::class,
            'store_id'
        );
    }

    public function stockmutations()
    {
        return $this->hasMany(
            StockMutation::class,
            'store_id'
        );
    }

    // ── Helper ──────────────────────────────────────────────

    // Apakah user ini adalah owner toko?
    public function isOwnedBy(string $userId): bool
    {
        return $this->owner_id === $userId;
    }

    // Format tax_rate: "10%"
    public function taxLabel(): string
    {
        return $this->tax_enabled
            ? number_format($this->tax_rate, 0) . '%'
            : 'Tidak aktif';
    }
}
