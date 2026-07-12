<?php

namespace App\Models\Help;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HelpVideo extends Model
{
    use HasUuids;

    protected $fillable = [
        'title',
        'category',
        'thumbnail',
        'video_url',
        'duration',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
