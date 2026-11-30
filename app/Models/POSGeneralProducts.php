<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\ProductType;
use App\Models\ProductCondition;

class POSGeneralProducts extends Model
{
    use HasFactory;
    protected $table = "pos_general_products";
    public $timestamps = false;
    protected $fillable = [
        'pos_general_product_id',
        'general_product_name',
        'type',
        'product_condition'
    ];

    public static function all_general_products()
    {
                
        $products = cache()->remember("all_general_products", Carbon::now()->addDays(100), function(){
            $products = POSGeneralProducts::get()->toArray();
            if(!empty($products)){
                foreach($products as $k => $pr){
                    if(!empty($pr['type']) && $pr['type'] != '0' ){
                        $products[$k]['type_name'] = ProductType::where('id', $pr['type'])->first()->type_name;
                    }else{
                        $products[$k]['type_name'] = '-';
                    }
                    if(!empty($pr['product_condition']) && $pr['product_condition'] != '0'){
                        $products[$k]['condition_name'] = ProductCondition::where('id', $pr['product_condition'])->first()->condition_name;
                    }else{
                        $products[$k]['condition_name'] = '-'; 
                    }
                }
                return $products;
            }else{
                return array();
            }
            return $products;
        });
        if(!empty($products)){
            return $products;
        }else{
            return array();
        }
    }
}
