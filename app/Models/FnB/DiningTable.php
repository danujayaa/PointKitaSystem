<?php

namespace App\Models\FnB;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiningTable extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'dining_area_id',
        'table_number',
        'capacity',
        'status',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function area()
    {
        return $this->belongsTo(DiningArea::class, 'dining_area_id');
    }
}
