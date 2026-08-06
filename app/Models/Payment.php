<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'bank_account_id',
        'amount',
        'payment_method',
        'status',
        'proof',
        'notes',
        'verified_at',
        'verified_by',
        'created_by',
        'updated_by',
        'jenis_kartu',
        'nomor_kartu',
        'nama_pemilik_kartu',
        'bank_edc',
        'merchant_id',
        'approval_code',
        'qris_code',
        'qris_expires_at',
        'paid_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'qris_expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
}