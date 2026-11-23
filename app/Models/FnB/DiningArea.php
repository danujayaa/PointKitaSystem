<?php

namespace App\Models\FnB;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiningArea extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'name',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function tables()
    {
        return $this->hasMany(DiningTable::class)->orderBy('sort_order');
    }
}
