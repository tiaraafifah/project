<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'customer_name',
        'shipping_address',
        'courier',
        'shipping_cost',
        'total_price',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getJumlahProdukAttribute()
    {
        return $this->items()->sum('quantity');
    }

    public function getSubtotalProdukAttribute()
    {
        return $this->items()->sum('subtotal');
    }

    public function getTotalPembayaranAttribute()
    {
        return $this->items()->sum('subtotal') + (float) $this->shipping_cost;
    }
}