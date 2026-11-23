<?php

namespace App\Models\FnB;

use App\Models\Core\Store;
use App\Models\Product\Product;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModifierGroup extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'is_required',
        'min_selection',
        'max_selection',
        'is_active',
    ];

    protected $casts = [
        'is_required'   => 'boolean',
        'min_selection' => 'integer',
        'max_selection' => 'integer',
        'is_active'     => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function options()
    {
        return $this->hasMany(ModifierOption::class)->orderBy('sort_order');
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_modifier_groups',
            'modifier_group_id',
            'product_id'
        );
    }
}
