<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Roles;
use App\Models\DiscountProducts;
use App\Models\Settings;

class Discounts extends Model
{
    protected $table = "discount";
    protected $fillable = [
        'id',
        'discount_title',
        'discount_type',
        'discount_amount',
        'products',
        'warehouse',
        'starts_on',
        'expires_on'
    ];
    use HasFactory;
    public static function discounts_categories($id)
    {
        $d_cat = Discounts::select('categories')->where('id', $id)->first();
        $cat = explode(',', $d_cat['categories']);
        foreach ($cat as $key => $c) {
            $categories[$key] = Category::where('category_id',$c)->first();    
        }
        
        if($categories){
            return $categories;
        }else{
            return false;
        }
    }

    public static function discounts_brands($id)
    {
        $d_br = Discounts::select('brands')->where('id', $id)->first();
        $br = explode(',', $d_br['brands']);
        foreach ($br as $key => $c) {
            $brands[$key] = Brand::where('id',$c)->first();    
        }
        
        if($brands){
            return $brands;
        }else{
            return false;
        }
    }

    public static function get_all_discounts()
    {
        $is_admin = Roles::is_admin(session('role'));
        if($is_admin){
            $d = Discounts::all();
        }else{
            $d = Discounts::where('warehouse', session('warehouse'))->get();
        }
            return $d;
    }

    public static function get_product_discounts($id, $warehouse)
    {
        $discounts = DiscountProducts::join('discount','discount_products.discount_id', 'discount.id')->where('discount_products.product_id', $id)->where('discount.warehouse', $warehouse)->get();
        if($discounts){
            return $discounts;
        }else{
            return false;
        }
    }
    
    public static function get_cart_discounts($id)
    {
        $discounts = DiscountProducts::join('discount','discount_products.discount_id', 'discount.id')->where('discount_products.product_id', $id)->where('discount.warehouse', Settings::active_warehouse())->get();
        if($discounts){
            return $discounts;
        }else{
            return false;
        }
    }
}
