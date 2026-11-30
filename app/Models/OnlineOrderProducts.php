<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnlineOrderProducts extends Model
{
    use HasFactory;
    protected $table ="online_order_products";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'order_id',
        'product_id',
        'product_price',
        'product_discount',
        'product_quantity',
        'product_total',
        'product_tax',
    ];
}
