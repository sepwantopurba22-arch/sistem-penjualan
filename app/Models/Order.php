<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
    use ActivityLogger;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'product_id',
        'product_name',
        'qty',
        'price',
        'total',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
