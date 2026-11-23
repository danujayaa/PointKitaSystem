<?php

namespace App\Models\Core;

use App\Models\FnB\KitchenStation;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Product\Unit;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Models\Retail\Supplier;
use App\Models\Transaction\Order as TransactionOrder;
use App\Models\Transaction\StorePaymentMethod;
use App\Models\Transaction\StoreQrisSetting;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'store_code',
        'business_type_id',
        'uses_table',
        'uses_kitchen',
        'uses_modifier',
        'uses_variant',
        'uses_purchase_order',
        'address',
        'phone',
        'email',
        'logo_url',
        // --- Pengaturan Operasional Tambahan ---
        'currency',
        'timezone',
        'receipt_prefix',
        'order_prefix',
        'business_date_cutoff',
        // ----------------------------------------
        'tax_rate',
        'tax_enabled',
        'show_tax_on_receipt',
        'service_rate',
        'service_enabled',
        'show_service_on_receipt',
        'show_logo_on_receipt',
        'show_address_on_receipt',
        'show_cashier_on_receipt',
        'digital_receipt_enabled',
        'receipt_footer',
        'is_active',
    ];

    protected $casts = [
        'tax_enabled'             => 'boolean',
        'service_enabled'         => 'boolean',
        'is_active'               => 'boolean',
        'show_tax_on_receipt'     => 'boolean',
        'show_service_on_receipt' => 'boolean',
        'show_logo_on_receipt'    => 'boolean',
        'show_address_on_receipt' => 'boolean',
        'show_cashier_on_receipt' => 'boolean',
        'digital_receipt_enabled' => 'boolean',
        'uses_table'          => 'boolean',
        'uses_kitchen'        => 'boolean',
        'uses_modifier'       => 'boolean',
        'uses_variant'        => 'boolean',
        'uses_purchase_order' => 'boolean',
        'tax_rate'                => 'float',
        'service_rate'            => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function owner()
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }

    public function businessType()
    {
        return $this->belongsTo(BusinessType::class);
    }

    public function members()
    {
        return $this->hasMany(StoreMember::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(StorePaymentMethod::class);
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
        return $this->hasMany(TransactionOrder::class);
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

    public function stockMutations()
    {
        return $this->hasMany(
            StockMutation::class,
            'store_id'
        );
    }

    public function qrisSetting()
    {
        return $this->hasOne(StoreQrisSetting::class);
    }

    public function suppliers()
    {
        return $this->hasMany(Supplier::class, 'store_id');
    }

    public function kitchenStations()
    {
        return $this->hasMany(KitchenStation::class);
    }

    public function effectiveUsesTable(): bool
    {
        return $this->uses_table ?? (bool) $this->businessType?->uses_table;
    }

    public function effectiveUsesKitchen(): bool
    {
        return $this->uses_kitchen ?? (bool) $this->businessType?->uses_kitchen;
    }

    public function effectiveUsesModifier(): bool
    {
        return $this->uses_modifier ?? (bool) $this->businessType?->uses_modifier;
    }

    public function effectiveUsesVariant(): bool
    {
        return $this->uses_variant ?? (bool) $this->businessType?->uses_variant;
    }

    public function effectiveUsesPurchaseOrder(): bool
    {
        return $this->uses_purchase_order ?? (bool) $this->businessType?->uses_purchase_order;
    }
}
