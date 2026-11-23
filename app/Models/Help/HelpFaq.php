<?php

namespace App\Models\Help;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpFaq extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'business_type_id',
        'question',
        'answer',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order'=> 'integer',
    ];

    public function businessType()
    {
        return $this->belongsTo(\App\Models\Core\BusinessType::class);
    }

    /**
     * Filter: tampilkan umum (null) + tipe bisnis spesifik.
     */
    public function scopeForBusinessType($query, ?string $businessTypeId)
    {
        return $query->where(function ($q) use ($businessTypeId) {
            $q->whereNull('business_type_id');

            if ($businessTypeId) {
                $q->orWhere('business_type_id', $businessTypeId);
            }
        });
    }
}
