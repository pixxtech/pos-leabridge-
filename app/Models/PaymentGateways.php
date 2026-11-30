<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateways extends Model
{
    use HasFactory;
    protected $table ="payment_methods";
    protected $fillable = [
        'id',
        'method_title',
        'method_description',
        'status',
    ];
    public $timestamps = false;

}
