<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Brand extends Model
{
    use HasFactory;
    protected $table = "product_brands";
    protected $fillable = ['brand_name', 'slug' ,'brand_image', 'for_website'];
    public $timestamps = false;

    public static function check_slug($slug)
    {
        $count = Brand::where('slug', $slug)->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }

    public static function brand_details_by_id($id)
    {
        $brand = cache()->remember("brand_details_by_id_{$id}", Carbon::now()->addDays(365), function() use($id){
            return Brand::where('id', $id)->first();
        });
        if($brand){
            return $brand;
        }else{
            return false;
        }
    }

    public static function all_brands()
    {
        
            return Brand::all();
        
    }

    public static function all_front_brands()
    {
        $brands = cache()->remember("all_front_brands", Carbon::now()->addDays(365), function(){
            return Brand::where('for_website', '1')->get();
        });
        if($brands){
            return $brands;
        }else{
            return array();
        }
    }
}
