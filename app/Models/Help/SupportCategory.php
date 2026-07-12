<?php

namespace App\Models\Help;

use App\Models\Help\SupportTicket;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SupportCategory extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function tickets()
    {
        return $this->hasMany(
            SupportTicket::class,
            'support_category_id'
        );
    }
}
