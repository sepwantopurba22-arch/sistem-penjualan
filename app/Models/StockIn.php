<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;


class StockIn extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'product_id',
        'distributor_id',
        'qty',
        'price',
        'date',
        'created_by',
        'updated_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }
}
