<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    use HasFactory;
    protected $table = "tax";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'tax_title',
        'tax_percent',
        'for_products',
    ];


    public static function get_product_tax()
    {
        $tax = Tax::where('for_products', '1')->get();
        if($tax){
            return $tax;
        }else{
            return false;
        }
    }
}
