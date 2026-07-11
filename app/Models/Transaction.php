<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use ActivityLogger;

    protected $fillable = [
        'user_id',
        'code',
        'total',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'transaction_id');
    }
}