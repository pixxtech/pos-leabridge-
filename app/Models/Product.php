<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Gallery;
use App\Models\Tax;
use App\Models\Supplier;
use App\Models\Settings;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;
    protected $table = "product";
    protected $fillable = [
        'product_name',
        'product_code',
        'prefered_supplier',
        'prefered_code',
        'brand',
        'category',
        'product_description',
        'product_image',
        'product_type',
        'product_condition',
        'is_featured',
        'is_gallery',
        'product_slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'for_website',
        'warehouse',
        'is_variation',
        'is_taxable',
        'new_product_id',
    ];
    public $timestamps = false;



    public static function all_products($count, $w=0)
    {
        if($w == 0){
            $w = Settings::active_warehouse();
        }

        // $products = cache()->remember("all_products_$w", Carbon::now()->addDays(10), function() use($w, $count){
        $products = Product::where('warehouse', $w)->paginate($count)->toArray();
        //});
        foreach($products['data'] as $k => $p){
            $products['data'][$k]['variations'] = Product::get_product_variations($p['id']);
        }
        if(!empty($products)){
            return $products;
        }else{
            return false;
        }
    }
    public static function all_products_by_category_id($id, $limit='')
    {
        $w = Settings::active_warehouse();
        $pr = cache()->remember("product_list_category_id_{$id}", Carbon::now()->addDays(30), function() use($id){
            return Category::select('products')->where('category_id', $id)->first();
        });
        if(!empty($limit)){
            $products = cache()->remember("all_products_by_category_id_{$id}_{$limit}", Carbon::now()->addDays(30), function() use($id, $limit, $pr, $w){
                $pro = Product::where('warehouse', $w)->whereIn('id', explode(',',$pr->products))->limit($limit)->get();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }else{
            $products = cache()->remember("all_products_by_category_id_{$id}", Carbon::now()->addDays(30), function() use($id, $pr, $w){
                $pro = Product::where('warehouse', $w)->whereIn('id', explode(',',$pr->products))->get();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }
        if($products->count() > 0){
            return $products;
        }else{
            return false;
        }
    }

    public static function all_products_by_category($id)
    {
        $w = Settings::active_warehouse();
        $pr = cache()->remember("product_list_category_id_{$id}", Carbon::now()->addDays(30), function() use($id){
            return Category::select('products')->where('category_id', $id)->first();
        });

        if(!empty($pr)){
            $products = Product::where('warehouse', $w)->whereIn('id', explode(',',$pr->products))->paginate(12)->toArray();
            foreach($products['data'] as $k => $p){
                $products['data'][$k]['variations'] = Product::get_product_variations($p['id']);
            }
            if(!empty($products)){
                return $products;
            }else{
                return false;
            }
        }else{
            return false;
        }

    }

    public static function all_products_by_brand($id)
    {
        $w = Settings::active_warehouse();
        $products = cache()->remember("all_products_by_brand_{$id}", Carbon::now()->addDays(30), function() use($id, $w){
            $pro = Product::where('warehouse', $w)->where('brand', $id)->paginate(12)->toArray();
            foreach($pro['data'] as $k => $p){
                $pro['data'][$k]['variations'] = Product::get_product_variations($p['id']);
            }
            return $pro;
        });
        if(!empty($products)){
            return $products;
        }else{
            return false;
        }
    }

    public static function all_products_by_search($term)
    {
        $w = Settings::active_warehouse();
        $products = cache()->remember("all_products_by_search_{$term}", Carbon::now()->addDays(10), function() use($term, $w){
            $pro = Product::where('warehouse', $w)->where('product_name', 'LIKE', '%' . $term . '%')->orWhere('product_code', 'LIKE', '%' . $term . '%')->paginate(12)->toArray();
            foreach($pro['data'] as $k => $p){
                $pro['data'][$k]['variations'] = Product::get_product_variations($p['id']);
            }
            return $pro;
        });
        if(!empty($products)){
            return $products;
        }else{
            return false;
        }
    }

    public static function get_featured_products($offset='', $limit='')
    {
        $w = Settings::active_warehouse();
        if(!empty($offset) && !empty($limit)){
            $products = cache()->remember("get_featured_products_o_{$offset}_l_{$limit}", Carbon::now()->addDays(30), function() use($offset, $limit){
                $pro =  Product::where('is_featured', '1')->where('for_website', '1')->offset($offset)->limit($limit)->get()->toArray();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }elseif(!empty($offset) && empty($limit)){
            $products = cache()->remember("get_featured_products_o_{$offset}", Carbon::now()->addDays(30), function() use($offset){
                $pro = Product::where('is_featured', '1')->where('for_website', '1')->offset($offset)->get()->toArray();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }elseif(empty($offset) && !empty($limit)){
            $products = cache()->remember("get_featured_products_l_{$limit}", Carbon::now()->addDays(30), function() use($limit){
                $pro = Product::where('is_featured', '1')->where('for_website', '1')->limit($limit)->get()->toArray();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }elseif(empty($offset) && empty($limit)){
            $products = cache()->remember("get_featured_products", Carbon::now()->addDays(30), function(){
                $pro = Product::where('is_featured', '1')->where('for_website', '1')->get()->toArray();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }
        if(sizeof($products) > 0){
            return $products;
        }else{
            return false;
        }
    }

    /* --------------------------------------
      Webiste Functions
      ------------------------------------*/



      public static function web_get_featured_products($offset='', $limit='')
    {
        $w = Settings::active_warehouse();

        if(!empty($offset) && !empty($limit)){
            $products = cache()->remember("web_get_featured_products_o_{$offset}_l_{$limit}", Carbon::now()->addDays(30), function() use($offset, $limit){
                return Product::where('is_featured', '1')->where('warehouse', $w)->where('for_website', '1')->offset($offset)->limit($limit)->get();
            });
        }elseif(!empty($offset) && empty($limit)){
            $products = cache()->remember("web_get_featured_products_o_{$offset}_", Carbon::now()->addDays(30), function() use($offset){
                return Product::where('is_featured', '1')->where('warehouse', $w)->where('for_website', '1')->offset($offset)->get();
            });
        }elseif(empty($offset) && !empty($limit)){
            $products = cache()->remember("web_get_featured_products_l_{$limit}", Carbon::now()->addDays(30), function() use($limit){
                return Product::where('is_featured', '1')->where('warehouse', $w)->where('for_website', '1')->limit($limit)->get();
            });
        }elseif(empty($offset) && empty($limit)){
            $products = cache()->remember("web_get_featured_products", Carbon::now()->addDays(30), function(){
                return Product::where('is_featured', '1')->where('warehouse', $w)->where('for_website', '1')->get();
            });
        }
        if($products->count() > 0){
            return $products;
        }else{
            return false;
        }
    }

    public static function get_variation_by_id($variation_id)
    {
        return DB::table('product_variation')->where('variation_id', $variation_id)->first();
    }


    public static function add_product_variations($product_id, $variations)
    {   foreach($variations as $k => $v){
            $variations[$k]['product_id'] = $product_id;
        }
        $query = DB::table('product_variation')->insert($variations);
        if($query){
            return true;
        }else{
            return false;
        }
    }

    public static function add_excel_product_variation($variation)
    {
        $query = DB::table('product_variation')->insert($variation);
        if($query){
            return $query;
        }else{
            return false;
        }
    }

    public static function get_product_variations($product_id, $skip = false, $var_id = '0')
    {
        if($skip){
            $var = DB::table('product_variation')->where('product_id', $product_id)->whereNotIn('variation_id', explode(',', $var_id))->get()->toArray();
            if(empty($var)){
                $var[0] = new \stdClass();
                $var[0]->sale_price = 0;
                $var[0]->pos_code = '';
                $var[0]->cost_price = 0;
                $var[0]->product_weight = '';
                $var[0]->frame_size = '';
                $var[0]->wheel_size = '';
                $var[0]->colour = '';
                $var[0]->variation_name = '';
                $var[0]->variation_id = '';
                $var[0]->product_id = '';


            }
            return $var;
        }else{
            $var = DB::table('product_variation')->where('product_id', $product_id)->get()->toArray();
            if(empty($var)){
                $var[0] = new \stdClass();
                $var[0]->sale_price = 0;
                $var[0]->pos_code = '';
                $var[0]->cost_price = 0;
                $var[0]->product_weight = '';
                $var[0]->frame_size = '';
                $var[0]->wheel_size = '';
                $var[0]->colour = '';
                $var[0]->variation_name = '';
                $var[0]->variation_id = '';
                $var[0]->product_id = '';


            }
            return $var;
        }

    }
    public static function update_product_single_variation($variation_id, $data)
    {
        return DB::table('product_variation')->where('variation_id', $variation_id)->update($data);
    }

    public static function update_product_variations($product_id, $variations)
    {
        foreach($variations as $k => $v){
            $v['product_id'] = $product_id;
            if(empty($v['variation_id'])){
                DB::table('product_variation')->insert($v);
            }else{
                DB::table('product_variation')->where('product_id', $product_id)->where('variation_id',$v['variation_id'])->update($v);
            }
        }
       return true;
    }

    public static function delete_product_variations($variation_id)
    {
        DB::table('product_variation')->where('variation_id', $variation_id)->delete();
        return true;
    }


    /* --------------------------------------
      Webiste Functions
      ------------------------------------*/
      public static function web_all_products($count)
      {
        $w = Settings::active_warehouse();
        // $products = cache()->remember("all_products_$w", Carbon::now()->addDays(10), function() use($w, $count){
        $products = Product::where('warehouse', $w)->where('for_website', '1')->paginate($count);
        //});
        foreach($products as $k => $p){
            $p->variations = Product::get_product_variations($p->id);
        }
        if(!empty($products)){
            return $products;
        }else{
            return false;
        }
      }


    public static function get_product_details_by_variation_id($id)
    {
        //return $id;
        $product = cache()->remember("get_product_details_by_id_{$id}", Carbon::now()->addDays(30), function() use($id){
            return Product::select(['product.*', 'product.id AS p_id', 'v.*' ,'br.*','br.id AS brand_id'])->join('product_brands AS br', 'br.id', 'product.brand')->join('product_variation AS v', 'v.product_id', 'product.id')->where('v.variation_id', $id)->where('product.for_website', '1')->first();
        });
        if($product){
            return $product;
        }else{
            return false;
        }

    }

    public static function get_cart_product_details($arr)
    {
        $products  = Product::select(['product.*', 'v.*', 'product.id AS p_id', 'br.*','br.id AS brand_id'])->join('product_brands AS br', 'br.id', 'product.brand')->join('product_variation AS v', 'v.product_id', 'product.id')->whereIn('v.variation_id', $arr)->get();
        if($products){
            return $products;
        }else{
            return false;
        }

    }

    public static function get_cart_product_details_by_id($id)
    {
        $p_data['product']  = Product::select(['product.*', 'product.id AS p_id', 'br.*','br.id AS brand_id'])->join('product_brands AS br', 'br.id', 'product.brand')->where('product.id', $id)->where('product.for_website', '1')->first();
        $p_data['discount'] = Discounts::join('discount_products AS dp', 'dp.discount_id', 'discount.id')->where('dp.product_id', $id)->where('discount.warehouse', Settings::active_warehouse())->get();
        $p_data['tax']      = Tax::where('for_products', '1');
        return $p_data;
    }


    public static function get_product_details_by_slug($slug)
    {
        return cache()->remember("get_product_details_by_slug_{$slug}", Carbon::now()->addDays(60), function() use($slug){
            $p_data['product'] = Product::select(['product.*', 'product.id AS p_id', 'br.*','br.id AS brand_id'])->join('product_brands AS br', 'br.id', 'product.brand')->where('product.for_website', '1')->where('product_slug', $slug)->first();
            if(empty($p_data['product'])){
                return false;
            }
            $p_data['variations'] = Product::get_product_variations($p_data['product']->p_id);
            $p_data['categories'] = Category::whereIn('category_id', explode(',',$p_data['product']->category))->get();
            $p_data['gallery'] = Gallery::where('product_id', $p_data['product']->p_id)->get();
            $p_data['discount'] = Discounts::join('discount_products AS dp', 'dp.discount_id', 'discount.id')->where('dp.product_id', $p_data['product']->p_id)->where('discount.warehouse', Settings::active_warehouse())->get();
            return $p_data;
        });
    }


    public static function get_product_categories_name($id)
    {
        return cache()->remember("get_product_categories_name_{$id}", Carbon::now()->addDays(60), function() use($id){
            $cat = Product::select('category')->where('id', $id)->first();
            $category_name = Category::select('category_name')->whereIn('category_id', explode(',',$cat->category))->get();
            $c = array();
            foreach($category_name as $c_name){
                if(!empty($c_name['category_name'])){
                    $c[] = $c_name['category_name'];
                }
            }
            $result = implode(',', $c);
            return $result;
        });

    }

    public static function get_products_from_category_slug($slug)
    {
        return cache()->remember("get_products_from_category_slug_{$slug}", Carbon::now()->addDays(30), function() use($slug){
            $product_list = Category::select('products')->where('slug', $slug)->first();
            $products = Product::join('product_brands AS br','br.id','product.brand')->whereIn('product.id', explode(',', $product_list['products']))->where('product.for_website', '1')->paginate(10);
            foreach($products as $k => $p){
                $p->variations = Product::get_product_variations($p->p_id);
            }
            return $products;
        });
    }

    public static function get_products_from_brand_slug($slug)
    {
        return cache()->remember("get_products_from_brand_slug_{$slug}", Carbon::now()->addDays(30), function() use($slug){
            $pro = Product::select(['product.*', 'product.id AS p_id', 'br.*'])->join('product_brands AS br','br.id','product.brand')->where('br.slug', $slug)->where('product.for_website', '1')->paginate(10);
            foreach($pro as $k => $p){
                $p->variations = Product::get_product_variations($p->p_id);
            }
            return $pro;
        });
    }

    public static function web_all_products_by_search($term)
    {
        $w = Settings::active_warehouse();
        $products = cache()->remember("all_products_by_search_{$term}", Carbon::now()->addDays(10), function() use($term, $w){
            $pro = Product::select(['product.*', 'product.id AS p_id', 'br.*'])->join('product_brands AS br','br.id','product.brand')->where('product.for_website', '1')->where('warehouse', $w)->where('product_name', 'LIKE', '%' . $term . '%')->orWhere('product_code', 'LIKE', '%' . $term . '%')->paginate(12);
            foreach($pro as $k => $p){
                $p->variations = Product::get_product_variations($p->p_id);
            }
            return $pro;
        });
        if(!empty($products)){
            return $products;
        }else{
            return false;
        }
    }

    public static function web_all_products_by_category_id($id, $limit='')
    {
        $w = Settings::active_warehouse();
        $pr = cache()->remember("product_list_category_id_{$id}", Carbon::now()->addDays(30), function() use($id){
            return Category::select('products')->where('category_id', $id)->first();
        });
        if(!empty($limit)){
            $products = cache()->remember("web_all_products_by_category_id_{$id}_{$limit}", Carbon::now()->addDays(30), function() use($id, $limit, $pr, $w){
                $pro = Product::where('warehouse', $w)->where('product.for_website', '1')->whereIn('id', explode(',',$pr->products))->limit($limit)->get();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }else{
            $products = cache()->remember("web_all_products_by_category_id_{$id}", Carbon::now()->addDays(30), function() use($id, $pr, $w){
                $pro = Product::where('warehouse', $w)->where('product.for_website', '1')->whereIn('id', explode(',',$pr->products))->get();
                foreach($pro as $k => $p){
                    $pro[$k]['variations'] = Product::get_product_variations($p['id']);
                }
                return $pro;
            });
        }
        if($products->count() > 0){
            return $products;
        }else{
            return false;
        }
    }

    /******************************************
     Website Functions End
     ***********************************/


    public static function get_pos_products_from_type_id($id)
    {
        return cache()->remember("get_pos_products_from_type_id_{$id}", Carbon::now()->addDays(1), function() use($id){
            $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->where('product_type', $id)->get();
            if(sizeof($products) <= 0){
                return 0;
            }
            return $products;
        });
    }


    public static function get_pos_products_from_category_id($id)
    {
        return cache()->remember("get_pos_products_from_category_id_{$id}", Carbon::now()->addDays(1), function() use($id){
            $product_list = Category::select('products')->where('category_id', $id)->first();
            if(empty($product_list)){
                return 0;
            }
            $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->whereIn('product.id', explode(',', $product_list['products']))->get();
            return $products;
        });
    }

    public static function get_pos_products_from_brand_id($id)
    {
        return cache()->remember("get_pos_products_from_brand_id_{$id}", Carbon::now()->addDays(1), function() use($id){
            $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_brands AS br','br.id','product.brand')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('br.id', $id)->get();
            return $products;
        });
    }

    public static function get_product_count_by_archive($archive_id, $archive_type)
    {
        return cache()->remember("get_product_count_by_archive_{$archive_id}_type_{$archive_type}", Carbon::now()->addDays(30), function() use($archive_id, $archive_type){
            if($archive_type == 'category'){
                $archive = Category::select('products')->where('category_id', $archive_id)->first();
                $products_list = explode(',',$archive['products']);
                $p_data = array();
                foreach($products_list as $p){
                    if(!empty($p)){
                        $p_data[] = $p;
                    }
                }
                return sizeof($p_data);
            }elseif($archive_type == 'brand'){
                $archive = Product::where('brand', $archive_id)->get();
                return $archive->count();
            }
        });
    }



    public static function get_archive_details_from_slug($slug, $type)
    {
        return cache()->remember("get_archive_details_from_slug_{$slug}_type_{$type}", Carbon::now()->addDays(30), function() use($slug, $type){
            if($type == "category"){
                $archive = Category::select(['category_id AS id', 'category_name AS name'])->where('slug', $slug)->first();
            }elseif($type == "brand"){
                $archive = Brand::select(['id', 'brand_name AS name'])->where('slug', $slug)->first();
            }else{
                $archive = array();
            }

            return $archive;
        });
    }


    public static function check_slug($slug)
    {
        $count = Product::where('product_slug', $slug)->where('warehouse', Settings::active_warehouse())->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }

    public static function get_total_products($w = 1)
    {
        return cache()->remember("get_total_products_{$w}", Carbon::now()->addDays(30), function() use($w){
            return Product::join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('product.warehouse', $w)->count();
        });
    }




    //Reports Functions
    public static function report_get_warehouse_products_list()
    {
        $products = Product::select(['product.id AS p_id', 'product.product_name', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*', 'pt.*' ])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_type AS pt', 'pt.id', 'product.product_type')->orderByRaw('product.product_name ASC')->get();
        return $products;
    }

    public static function report_category_products($w=1)
    {
        $categories = Category::get()->toArray();
        if(!empty($categories)){
            foreach($categories as $k => $cat){
                $categories[$k]['products_list'] = Product::select(['product.id AS p_id', 'product.product_name', 'product.prefered_code', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->whereIn('product.id', explode(',', $cat['products']))->where('product.warehouse', $w)->get()->toArray();
            }
        }

        return $categories;
    }

    public static function report_category_products_count($w=null)
    {
        $categories = Category::get()->toArray();
        if(!empty($categories)){
            foreach($categories as $k => $cat){
                $categories[$k]['total_products'] = Product::join('product_brands AS br','br.id','product.brand')
                                                            ->join('product_condition AS c', 'c.id', 'product.product_condition')
                                                            ->join('product_variation AS v', 'v.product_id', 'product.id')
                                                            ->whereIn('product.category', explode(',', $cat['category_id']))
                                                            ->count();
            }
        }

        return $categories;
    }

    public static function report_category_wise_purchase($w=1, $date='')
    {
        $categories = Category::get()->toArray();

        if(!empty($categories)){
            if(empty($date)){
                foreach($categories as $k => $cat){
                    $categories[$k]['products_list'] = Product::select(['product.id AS p_id', 'product.product_name', 'product.prefered_code', 'c.condition_name', 'c.condition_code', 'v.*', 'ps.*','so.*' ])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_stock AS ps', 'ps.variation_id', 'v.variation_id')->join('stock_order AS so', 'so.ref_num', 'ps.ref_num')->whereIn('product.id', explode(',', $cat['products']))->where('product.warehouse', $w)->get()->toArray();
                }
            }else{
                $order_date = date('Y-m-d', strtotime($date));
                foreach($categories as $k => $cat){
                    $categories[$k]['products_list'] = Product::select(['product.id AS p_id', 'product.product_name', 'product.prefered_code', 'c.condition_name', 'c.condition_code', 'v.*', 'ps.*','so.*' ])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_stock AS ps', 'ps.variation_id', 'v.variation_id')->join('stock_order AS so', 'so.ref_num', 'ps.ref_num')->where('order_date', $order_date)->whereIn('product.id', explode(',', $cat['products']))->where('product.warehouse', $w)->get()->toArray();
                }
            }

            return $categories;
        }

        return 0;
    }


    public static function report_supplier_wise_purchase($w=1, $date='', $supplier = 0)
    {
        if(empty($supplier) || $supplier == '0'){
            $suppliers = Supplier::get()->toArray();
        }else{
            $suppliers = Supplier::where('id', $supplier)->get()->toArray();
        }

        if(!empty($suppliers)){
            if(empty($date)){
                foreach($suppliers as $k => $sup){
                    $suppliers[$k]['products_list'] = Product::select(['product.id AS p_id', 'product.product_name', 'product.prefered_code', 'c.condition_name', 'c.condition_code', 'v.*', 'ps.*','so.*' ])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_stock AS ps', 'ps.variation_id', 'v.variation_id')->join('stock_order AS so', 'so.ref_num', 'ps.ref_num')->where('so.supplier_id', $sup['id'])->where('product.warehouse', $w)->get()->toArray();
                }
            }else{
                $order_date = date('Y-m-d', strtotime($date));
                foreach($suppliers as $k => $sup){
                    $suppliers[$k]['products_list'] = Product::select(['product.id AS p_id', 'product.product_name', 'product.prefered_code', 'c.condition_name', 'c.condition_code', 'v.*', 'ps.*','so.*' ])->join('product_brands AS br','br.id','product.brand')->join('product_condition AS c', 'c.id', 'product.product_condition')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_stock AS ps', 'ps.variation_id', 'v.variation_id')->join('stock_order AS so', 'so.ref_num', 'ps.ref_num')->where('so.supplier_id', $sup['id'])->where('order_date', $order_date)->where('product.warehouse', $w)->get()->toArray();
                }
            }

            return $suppliers;
        }

        return 0;
    }





    //POS Functions
    public static function get_warehouse_products($w)
    {
        $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*' ,'sd.*'])->join('stock_details AS sd','sd.product_id','product.id')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('sd.warehouse', $w)->get();
        return $products;
    }

    public static function get_warehouse_featured_products($w)
    {
        $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*' ,'sd.*'])->join('stock_details AS sd','sd.product_id','product.id')->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('sd.warehouse', $w)->where('product.is_featured', '1')->get();
        return $products;
    }

    public static function get_pos_product_details($variation, $w)
    {
        $data['product']   = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_type', 'product.product_condition', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*' ,'sd.*'])->join('product_variation AS v', 'v.product_id', 'product.id')->join('stock_details AS sd','sd.variation_id','v.variation_id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('sd.warehouse', $w)->where('v.variation_id', $variation)->first();
        //$data['product']   = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_type', 'product.product_condition', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*' ])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('v.variation_id', $variation)->first();
        if(empty($data['product'])){
            $data['product']   = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_type', 'product.product_condition', 'product.product_image', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*' ])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('v.variation_id', $variation)->first();
            $data['product']->available_stock = 0;
        }
        if(!empty($data['product'])){
            $data['discount'] = Discounts::join('discount_products AS dp', 'dp.discount_id', 'discount.id')->where('dp.product_id', $data['product']->p_id)->where('discount.warehouse', Settings::active_warehouse())->get();
        }
        return $data;
    }

    public static function get_pos_product_details_from_barcode($barcode, $w = null)
    {
        $data['product']   = Product::select([
            'product.id AS p_id',
            'product.warehouse',
            'product.product_type',
            'product.product_condition',
            'product.product_image',
            'product.brand',
            'product.category',
            'product.product_slug',
            'c.condition_name',
            'c.condition_code',
            'v.*',
            //'sd.*'
            ])
            ->join('product_variation AS v', 'v.product_id', 'product.id')
            // ->join('stock_details AS sd','sd.variation_id','v.variation_id')
            ->join('product_condition AS c', 'c.id', 'product.product_condition')
            //->where('sd.warehouse', $w)
            ->where(function($query) use ($barcode){
                $query->where('product.product_code', 'LIKE', '%'.$barcode.'%');
                $query->orWhere('product.prefered_code', 'LIKE', '%'.$barcode.'%');
                $query->orWhere('v.pos_code', 'LIKE', '%'.$barcode.'%');
            })->first();
        if(!empty($data['product'])){
            $data['discount'] = Discounts::join('discount_products AS dp', 'dp.discount_id', 'discount.id')->where('dp.product_id', $data['product']->p_id)->where('discount.warehouse', $w)->get();
        }
        return $data;
    }

    public static function all_pos_products($w)
    {
        $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_code', 'product.brand', 'product.product_slug', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('product.warehouse', $w)->get();
        return $products;
    }

    public static function all_pos_search_products($w, $term)
    {
        //$products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'product.product_condition', 'c.condition_name', 'c.condition_code', 'v.*'])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('product.warehouse', $w)->where(function($query) use ($term){
            $products = Product::select([
                'product.id AS p_id',
                'product.warehouse',
                'product.product_image',
                'product.brand',
                'pb.brand_name',
                'product.product_slug',
                'product.product_condition',
                'c.condition_name',
                'c.condition_code',
                'v.*',
              //  'sd.*'
            ])
            ->join('product_variation AS v', 'v.product_id', 'product.id')
            ->join('product_condition AS c', 'c.id', 'product.product_condition')
            ->join('product_brands AS pb', 'pb.id', 'product.brand')
            //->join('stock_details AS sd', 'sd.variation_id', 'v.variation_id')
            //->where('sd.warehouse', $w)
            ->where(function($query) use ($term){
                $query->where('product.product_name', 'LIKE', '%'.$term.'%');
                $query->orWhere('product.product_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('product.prefered_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.variation_name', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.pos_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.colour', 'LIKE', '%'.$term.'%');
            })
            //->orderBy('sd.available_stock', 'DESC')
            ->get();


        return $products;
    }

    public static function search_all_products($term)
    {
        $products = Product::select([
            'product.id AS p_id',
            'product.warehouse',
            'product.prefered_code',
            'product.brand',
            'product.product_condition',
            'product.product_type',
            'c.condition_name',
            'c.condition_code',
            'v.*'])
            ->join('product_variation AS v', 'v.product_id', 'product.id')
            ->join('product_condition AS c', 'c.id', 'product.product_condition')
            ->where(function($query) use ($term){
                $query->where('product.product_name', 'LIKE', '%'.$term.'%');
                $query->orWhere('product.product_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('product.prefered_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.variation_name', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.pos_code', 'LIKE', '%'.$term.'%');
                $query->orWhere('v.colour', 'LIKE', '%'.$term.'%');
            })->get();
        return $products;
    }

    public static function warehouse_products($w, $term, $type=1, $cond = 1)
    {
        $products = Product::select(['product.id AS p_id', 'product.warehouse', 'product.product_image', 'product.brand', 'product.product_slug', 'product.product_condition', 'product.prefered_code','c.condition_name', 'c.condition_code', 'v.*'])->join('product_variation AS v', 'v.product_id', 'product.id')->join('product_type AS pt', 'pt.id', 'product.product_type')->join('product_condition AS c', 'c.id', 'product.product_condition')->where('product.warehouse', $w)->where('pt.id', $type)->where('product.product_condition', $cond)->where(function($query) use ($term){
            $query->where('product.product_name', 'LIKE', '%'.$term.'%');
            $query->orWhere('product.product_code', 'LIKE', '%'.$term.'%');
            $query->orWhere('product.prefered_code', 'LIKE', '%'.$term.'%');
            $query->orWhere('v.variation_name', 'LIKE', '%'.$term.'%');
            $query->orWhere('v.pos_code', 'LIKE', '%'.$term.'%');
            $query->orWhere('v.colour', 'LIKE', '%'.$term.'%');
        })->get();
        return $products;
    }

}
