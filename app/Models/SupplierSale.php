<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;

class SupplierSale extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'supplier_id',
        'product_id',
        'qty',
        'price',
        'total',
        'created_by',
        'updated_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
