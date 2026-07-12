<?php

namespace App\Models\Help;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SupportTicketAttachment extends Model
{
    use HasUuids;

    protected $table = 'support_attachment_tickets';

    protected $fillable = [
        'ticket_id',
        'file_path',
    ];


    /**
     * Relasi ke tiket
     */
    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class);
    }


    /**
     * URL file attachment
     */
    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }
}
