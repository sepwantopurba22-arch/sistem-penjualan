<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'company_name',
        'created_by',
        'updated_by',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}