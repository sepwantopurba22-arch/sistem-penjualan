<?php

namespace App\Models;

use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use CreatedByTrait, ActivityLogger;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'created_by',
        'updated_by',
    ];
}
