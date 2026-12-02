<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'orderitems';

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function orders_orderitem_table()
    {
        return $this->belongsTo(Order::class);
    }

    public function product_orderitem_table()
    {
        return $this->belongsTo(Product::class);
    }
}