<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'description',
        'price',
        'quantity',
        'image',
    ];

    public function Category()
    {
        return $this->belongsTo(Category::class);
    }

    public function Seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function product_orderitems()
    {
        return $this->hasMany(OrderItem::class);
    }
}