<?php

namespace App\Models;

use App\Models\Store\Store;
use App\Models\Store\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_id',
        'name',
        'start_time',
        'end_time',
        'is_active',
    ];

    public function storeMember()
    {
        return $this->hasMany(StoreMember::class);
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
