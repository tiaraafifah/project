<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'product_variant_id',
        'order_id',
        'type',
        'quantity',
        'note',
    ];
}
