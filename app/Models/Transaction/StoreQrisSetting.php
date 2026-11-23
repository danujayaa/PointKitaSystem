<?php

namespace App\Models\Transaction;

use App\Models\Core\Store;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreQrisSetting extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'store_id',
        'image_path',
        'qris_payload',
        'merchant_name',
        'is_active',
    ];

    protected $hidden = ['qris_payload'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
