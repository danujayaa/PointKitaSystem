<?php

namespace App\Models\Transaction;

use App\Models\Core\StoreMember;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'order_id',
        'store_payment_method_id',
        'amount_paid',
        'payment_status', // pending_verification, verified, rejected
        'reference_number',   // Foto bukti transfer / struk QRIS manual
        'proof_image_path',   // Foto bukti transfer / struk QRIS manual
        'verified_by',    // Kasir/Manager yang memverifikasi
        'verified_at',
        'notes',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function storePaymentMethod()
    {
        return $this->belongsTo(StorePaymentMethod::class);
    }

    public function verifier()
    {
        return $this->belongsTo(StoreMember::class, 'verified_by');
    }
}
