<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use Carbon\Carbon;

class Category extends Model
{
    use HasFactory;
    protected $table = "product_categories";
    protected $fillable = [
        'category_name',
        'category_image',
        'category_parent',
        'slug',
        'products',
        'for_website'
    ];
    public $timestamps = false;

    public static function check_slug($slug)
    {
        $count = Category::where('slug', $slug)->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }
    public static function get_category_details($cat_id)
    {
        return Category::where('category_id', $cat_id)->first();
    }

    public static function get_child_categories($cat_id)
    {
        $child = cache()->remember("get_child_categories_{$cat_id}", Carbon::now()->addDays(365), function() use($cat_id){
            return Category::where('category_parent', $cat_id)->get();
        });
        if($child->count() > 0){
            return $child;
        }else{
            return false;
        }
    }

    public static function get_parent_categories()
    {
        $child = cache()->remember("get_parent_categories", Carbon::now()->addDays(365), function(){
            return Category::where('category_parent', '0')->get();
        });
        if($child->count() > 0){
            return $child;
        }else{
            return false;
        }
    }

    
    public static function get_child_count($cat_id)
    {
        $child = Category::where('category_parent', $cat_id)->get();
        return $child->count();
    }
    

    public static function store_product_to_category($product_id, $categories)
    {   
        // die($product_id);
        foreach($categories as $cat_id){
            $cat = Category::where('category_id',$cat_id)->first();
            if(!empty($cat['products'])){
                $products = explode(",", $cat['products']);
                if(!in_array($product_id, $products)){
                    $products[] = $product_id;    
                }
                $data['products'] = implode(',', $products);
            }else{
                $data['products'] = $product_id;
            }
            Category::where('category_id',$cat_id)->update($data);
        }
    }

    public static function all_categories()
    {
        return Category::orderBy('category_name', 'ASC')->get();
    }

    //Theme Function
    public static function get_front_parent_categories()
    {
        $child = cache()->remember("get_front_parent_categories", Carbon::now()->addDays(365), function(){
            return Category::where('category_parent', '0')->where('for_website', '1')->get();
        });
        if($child->count() > 0){
            return $child;
        }else{
            return false;
        }
    }

    
    public static function get_front_child_count($cat_id)
    {
        $child = Category::where('category_parent', $cat_id)->where('for_website', '1')->get();
        return $child->count();
    }

    public static function get_front_child_categories($cat_id)
    {
        $child = cache()->remember("get_front_child_categories_{$cat_id}", Carbon::now()->addDays(365), function() use($cat_id){
            return Category::where('category_parent', $cat_id)->where('for_website', '1')->get();
        });
        if($child->count() > 0){
            return $child;
        }else{
            return array();
        }
    }

    public static function all_front_categories()
    {
        $cat = Category::where('for_website', '1')->get();
        if($cat){
            return $cat;
        }else{
            return array();
        }
    }

    
    


}
