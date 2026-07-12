<?php

namespace App\Models;

use App\Models\Store\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Attendances extends Model
{
    use HasUuids;

    protected $fillable = [
        'store_member_id',
        'attendance_date',
        'check_in_at',
        'check_out_at',
        'status',
        'notes',
    ];

    public function storeMember()
    {
        return $this->belongsTo(StoreMember::class);
    }
}
