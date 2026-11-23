<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PageStoreMember extends Pivot
{
    use HasUuids, HasFactory;

    protected $table = 'page_store_members';

    protected $fillable = [
        'store_member_id',
        'page_id',
    ];

    /**
     * Pivot ini punya primary key UUID sendiri (bukan composite key
     * store_member_id + page_id seperti pivot Laravel pada umumnya),
     * jadi wajib dinonaktifkan auto-increment-nya.
     */
    public $incrementing = false;

    protected $keyType = 'string';
}
