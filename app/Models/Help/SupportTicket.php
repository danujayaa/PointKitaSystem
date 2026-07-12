<?php

namespace App\Models\Help;

use App\Models\Store\Store;
use App\Models\Help\SupportCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasUuids;

    protected $appends = ['status_label', 'status_color'];

    protected $fillable = [
        'store_id',
        'user_id',
        'ticket_no',
        'support_category_id',
        'subject',
        'description',
        'status',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(
            SupportCategory::class,
            'support_category_id'
        );
    }

    public function attachments()
    {
        return $this->hasMany(SupportTicketAttachment::class, 'ticket_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Status Badge
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'sent' => 'Terkirim',
            'open' => 'Dibaca',
            'process' => 'Diproses',
            'resolved' => 'Selesai',
            'closed' => 'Dibatalkan',
            default => '-',
        };
    }


    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'sent' => [
                'bg' => 'var(--a50)',
                'tc' => 'var(--a600)',
                'dot' => 'var(--a400)',
            ],

            'open' => [
                'bg' => 'var(--b50)',
                'tc' => 'var(--b600)',
                'dot' => 'var(--b400)',
            ],

            'process' => [
                'bg' => 'var(--b50)',
                'tc' => 'var(--b600)',
                'dot' => 'var(--b400)',
            ],

            'resolved' => [
                'bg' => 'var(--g50)',
                'tc' => 'var(--g600)',
                'dot' => 'var(--g400)',
            ],

            'closed' => [
                'bg' => 'var(--gray-100)',
                'tc' => 'var(--gray-600)',
                'dot' => 'var(--gray-400)',
            ],

            default => [
                'bg' => 'var(--gray-50)',
                'tc' => 'var(--gray-500)',
                'dot' => 'var(--gray-400)',
            ],
        };
    }
}
