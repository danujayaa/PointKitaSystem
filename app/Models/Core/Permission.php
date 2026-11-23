<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'action_name',
        'label',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pages()
    {
        return $this->belongsToMany(Page::class, 'page_permission');
    }

    public function storeMembers()
    {
        return $this->belongsToMany(
            StoreMember::class,
            'store_member_permissions',
            'permission_id',
            'store_member_id'
        )->withTimestamps();
    }
}
