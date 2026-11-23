<?php

namespace App\Models\Help;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpArticle extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'business_type_id',
        'title',
        'slug',
        'content',
        'views',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views'     => 'integer',
        'sort_order'=> 'integer',
    ];

    public function businessType()
    {
        return $this->belongsTo(\App\Models\Core\BusinessType::class);
    }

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
