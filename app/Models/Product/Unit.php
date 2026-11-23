<?php

namespace App\Models\Product;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'code',
        'symbol',
        'decimal_precision',
        'base_unit_id',
        'conversion_factor',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'decimal_precision' => 'integer',
        'conversion_factor' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function baseUnit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function subUnits()
    {
        return $this->hasMany(Unit::class, 'base_unit_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'unit_id');
    }
}
