<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'order_number', 'total', 'status', 'shipping_address'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function order_orderitems()
    {
        return $this->hasMany(OrderItem::class);
    }
}