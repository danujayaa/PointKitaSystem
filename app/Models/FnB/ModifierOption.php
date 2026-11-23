<?php

namespace App\Models\FnB;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModifierOption extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'modifier_group_id',
        'name',
        'price',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function group()
    {
        return $this->belongsTo(ModifierGroup::class, 'modifier_group_id');
    }
}
