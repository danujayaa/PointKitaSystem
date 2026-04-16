<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Store extends Model
{
    use HasUuids;

    protected $fillable = [
        'owner_id', 'name', 'business_type', 'address', 'phone',
        'email', 'logo_url', 'timezone', 'currency',
        'tax_rate', 'tax_enabled', 'service_rate', 'receipt_footer', 'is_active',
    ];

    protected $casts = [
        'tax_enabled' => 'boolean',
        'is_active'   => 'boolean',
        'tax_rate'    => 'decimal:2',
    ];

    public function owner()      { return $this->belongsTo(Profile::class, 'owner_id'); }
    public function members()    { return $this->hasMany(StoreMember::class); }
    public function categories() { return $this->hasMany(Category::class); }
    public function products()   { return $this->hasMany(Product::class); }
    public function orders()     { return $this->hasMany(Order::class); }
    public function customers()  { return $this->hasMany(Customer::class); }
    public function inventory()  { return $this->hasMany(InventoryItem::class); }
    public function settings()   { return $this->hasMany(StoreSetting::class); }

    // Ambil satu setting berdasarkan key
    public function getSetting(string $key, $default = null)
    {
        return $this->settings()->where('key', $key)->value('value') ?? $default;
    }
}
