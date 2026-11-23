<?php

namespace App\Models\Core;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessType extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'uses_table',
        'uses_kitchen',
        'uses_modifier',
        'uses_variant',
        'uses_purchase_order',
        'is_active',
        'sort_order',
    ];

    /**
     * Cast attributes agar otomatis dikenali sebagai boolean
     */
    protected $casts = [
        'uses_table' => 'boolean',
        'uses_kitchen' => 'boolean',
        'uses_modifier' => 'boolean',
        'uses_variant' => 'boolean',
        'uses_purchase_order' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Satu business type punya banyak store
     */
    public function stores()
    {
        return $this->hasMany(Store::class);
    }
}
