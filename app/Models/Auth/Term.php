<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Term extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'type',
        'title',
        'version',
        'content',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function userTerms(): HasMany
    {
        return $this->hasMany(UserTerm::class);
    }
}
