<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ProductType extends Model
{
    use HasFactory;
    protected $table = 'product_type';
    protected $fillable = [
        'type_name',
        'type_code',
    ];
    public $timestamps = false;

    public static function allProductTypes($without_bikes = false){
        if($without_bikes){
            $cached = cache()->remember("product_types", Carbon::now()->addDays(365), function(){
                return ProductType::where('id', '<>', '1')->where('id','<>','4')->get();
            });
        }else{
            $cached = cache()->remember("product_types_all", Carbon::now()->addDays(365), function(){
                return ProductType::where('id','<','4')->get();
            });
        }
        return $cached;

    }

}
