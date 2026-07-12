<?php

namespace App\Models\Help;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HelpArticle extends Model
{
    use HasUuids;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'views',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
