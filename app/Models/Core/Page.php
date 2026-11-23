<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'section_id',
        'panel',
        'parent_id',
        'name',
        'route_name',
        'icon',
        'badge_type',
        'requires_capability',
        'sort_order',
        'is_active',
        'is_ready',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_ready' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(
            PageSection::class,
            'section_id'
        );
    }

    public function parent()
    {
        return $this->belongsTo(
            Page::class,
            'parent_id'
        );
    }

    public function children()
    {
        return $this->hasMany(
            Page::class,
            'parent_id'
        )->orderBy('sort_order');
    }

    public function storeMembers()
    {
        return $this->belongsToMany(
            StoreMember::class,
            'page_store_members'
        )
            ->using(PageStoreMember::class)
            ->withTimestamps();
    }
}
