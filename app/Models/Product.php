<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'barcode',
        'category_id',
        'distributor_id',
        'name',
        'unit',
        'purchase_price',
        'selling_price',
        'stock',
        'created_by',
        'updated_by',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function supplierSales()
    {
        return $this->hasMany(SupplierSale::class);
    }

    public function memberSales()
    {
        return $this->hasMany(MemberSale::class);
    }


}