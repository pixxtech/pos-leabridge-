<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Settings;
use App\Models\Gallery;
use App\Models\Warehouse;
use App\Models\ProductCondition;
use App\Models\ProductType;
use App\Models\Supplier;
use App\Models\StockDetails;

use Session;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Files;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Imports\VariationImport;

class productController extends Controller
{
    //Product Pages for all Pages
    public function allProductPage()
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_view_product', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));

            if($priv || $data['is_admin']){

                $data['all_products']      = Product::all_products(12);
                $data['currency']          = Settings::active_currency();
                $data['parent_categories'] = Category::get_parent_categories();
                $data['brands']            = Brand::all();
                $data['warehouse']         = Session::get('warehouse');
            // echo "<pre>";
            // print_r($data['all_products']['data']);
            // die();

                return view('admin.product.view_product', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    //Products When Catgeory is selected
    public function catProductPage($id)
    {
        if(User::is_login()){
            $data = [
                'all_products'      => Product::all_products_by_category($id),
                'currency'          => Settings::active_currency(),
                'parent_categories' => Category::get_parent_categories(),
                'brands'            => Brand::all(),
                'warehouse'         => Session::get('warehouse'),
            ];
            $priv = Roles::is_allowed('is_view_product', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.product.view_product', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    //Products When Brand is selected
    public function brandProductPage($id)
    {
        if(User::is_login()){
            $data = [
                'all_products'      => Product::all_products_by_brand($id),
                'currency'          => Settings::active_currency(),
                'parent_categories' => Category::get_parent_categories(),
                'brands'            => Brand::all(),
                'warehouse'         => Session::get('warehouse'),
            ];
            // echo "<pre>";
            // print_r($data['all_products']);
            // die();
            $priv = Roles::is_allowed('is_view_product', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.product.view_product', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    //Products When Search is done
    public function searchProductPage(Request $req)
    {
        if(User::is_login()){
            $data = [
                'all_products'      => Product::all_products_by_search($req->search_term),
                'currency'          => Settings::active_currency(),
                'warehouse'         => Session::get('warehouse'),
                'search_term'       => $req->search_term,
                'parent_categories' => Category::get_parent_categories(),
                'brands'            => Brand::all(),
            ];
            $priv = Roles::is_allowed('is_view_product', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.product.search_view_product', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function addInstantProduct(Request $req)
    {
        if(User::is_login()){
            $data = [
                 'categories'=>Category::all(),
                 'brands'=>Brand::all(),
                 'settings'=>Settings::web_settings(),
                 'conditions'=>ProductCondition::allConditions(),
                 'types'=>ProductType::allProductTypes(),
            ];
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }
            if(!empty($req->input())){
                // echo "<pre>";
                // print_r($req->input());
                // die();
                $req->validate([
                    'product_code' => 'required',
                    'product_name' => 'required',
                    'brand' => 'required',
                    'category' => 'required',
                    'product_type' => 'required',
                    'product_condition' => 'required',
                    'sale_price' => 'required',
                    'available_quantity' => 'required',
                ]);

                if($req->already_in_use){
                    $web_data = [
                        'prefered_code'   => $req->prefered_code,
                        'product_code'   => $req->product_code,
                        'brand'          => $req->brand,
                        'product_condition'   => $req->product_condition,
                        'product_type'   => $req->product_type,
                        'category'   => $req->category,
                    ];

                    if(isset($req->is_taxable)){
                        $web_data['is_taxable'] = 1;
                    }else{
                        $web_data['is_taxable'] = 0;
                    }

                    Product::where('id', $req->product_id)->update($web_data);
                    $variation = [
                        'pos_code' => $req->product_code,
                        'variation_name'   => $req->product_name,
                        'sale_price'   => $req->sale_price,
                        'cost_price'   => $req->cost_price
                    ];
                    $query = ProductVariation::where('variation_id', $req->variation_id)->update($variation);

                    $stock_details['product_id'] = $req->product_id;
                    $stock_details['quantity'] = $req->available_quantity;
                    $stock_details['variation_id'] = $req->variation_id;
                    if(isset($req->warehouse)){
                        $stock_details['warehouse'] = $req->warehouse;
                    }else{
                        $stock_details['warehouse'] = Session::get('warehouse');
                    }

                    $s['available_stock']   = $stock_details['quantity'];
                    $q = StockDetails::where('product_id','=',$stock_details['product_id'])
                    ->where('variation_id','=',$stock_details['variation_id'])
                    ->where('warehouse','=',$stock_details['warehouse'])
                    ->update($s);
                    //StockDetails::update_stock($stock_details);
                    return back()->with("success", "Product Updated Successfully.");

                }else{
                    $web_data = [
                        'product_name'   => $req->product_name,
                        'product_slug'   => $req->product_slug,
                        'product_code'   => $req->product_code,
                        'prefered_supplier'   => 8,
                        'prefered_code'   => $req->product_code,
                        'brand'          => $req->brand,
                        'product_condition'   => $req->product_condition,
                        'product_type'   => $req->product_type,
                        'category'   => $req->category,
                        'is_featured'   => 0,
                        'for_website'   => 0,
                        'meta_title' => $req->product_name,
                        'product_description' => $req->product_name,
                    ];
                    if(isset($req->is_taxable)){
                        $web_data['is_taxable'] = 1;
                    }else{
                        $web_data['is_taxable'] = 0;
                    }
                    $pr = Product::create($web_data);
                    if($pr){
                        $variation = [
                            'pos_code' => $req->product_code,
                            'variation_name'   => $req->product_name,
                            'cost_price'   => $req->cost_price,
                            'sale_price'   => $req->sale_price,
                            'product_id'   => $pr->id,
                        ];
                        $v = DB::table('product_variation')->insertGetId($variation);

                        $stock_details['product_id'] = $pr->id;
                        $stock_details['quantity'] = $req->available_quantity;
                        $stock_details['variation_id'] = $v;
                        if(isset($req->warehouse)){
                            $stock_details['warehouse'] = $req->warehouse;
                        }else{
                            $stock_details['warehouse'] = Session::get('warehouse');
                        }

                        StockDetails::update_stock($stock_details);
                    }else{
                        return back()->with("error", "Product cannot be created contact IT.");
                    }
                    return back()->with("success", "Product Updated Successfully.");
                }

            }

            return view('admin.product.add_instant_product', $data);
        }else{
            return redirect(route('admin.login'));
        }
    }


    public function v2importProducts()
    {
          
        foreach ($req->products as $p){
            $cat = Category::updateOrCreate([
                'category_name' => $p['category_name']
            ], [
                'category_name' => $p['category_name']
            ]);
             $web_data = [
                'product_name' => $p['product_name'],
                'new_product_id' => $p['product_id'],
                'prefered_code' => $p['product_code'],
                'product_code' => $p['barcode'],
                'brand'          => 1,
                'product_condition'   => 1,
                'product_type'   => 3,
                'category'   => 1,
                'updated_at'   => date("Y-m-d H:i:s"),
            ];
            $web_data['is_taxable'] = 1;
            if($cat){
                $web_data['category'] = $cat->catgeory_id;    
            }
            
            if($cat->category_name =='bike' || $cat->category_name == 'bikes' || $p['type'] == 'Bike'){
                $web_data['product_type'] = 1;
            }
            
            if(str_contains($cat->category_name, 'part') || str_contains($p['product_name'], 'parts')){
                $web_data['product_type'] = 2;
            }
            
            if(str_contains($cat->category_name, 'accessories') || str_contains($p['product_name'], 'accessories')){
                $web_data['product_type'] = 3;
            }
            
            $pro = Product::updateOrCreate([
                'new_product_id' => $p['product_id'],
            ],$web_data);
            $variation = [
                'product_id' => $pro->id,
                'variation_name' => $p['product_name'],
                'pos_code' => $p['barcode'],
                'cost_price' => $p['cost_price'],
                'sale_price' => $p['unit_price'],
            ];
            ProductVariation::updateOrCreate([
                'product_id' => $pro->id,
            ],$variation);
       }
       
        return "Done All Products Synced";
    }

    public function syncProducts()
    {
        return back()->with('info', 'Product sync from external server is disabled for security.');
        
        // $url = 'https://posv2.pixxtech.com/api/get-products-for-v1';
        // $response = Http::post($url);
        
        // print(count($response["products"]));
        // Session::get('done');
        
        foreach ($response["products"] as $p){
            $pr = Product::where('product_name', $p['product_name'])
            ->orWhere('product_name', $p['vendor_product_name'])
            ->orWhere('new_product_id', $p['product_id']);
            if($p['product_code']){
                $pr = $pr->orWhere('product_code', $p['product_code']);    
            }
            if($p['barcode']){
                $pr = $pr->orWhere('product_code', $p['barcode']);    
            }
            $pr = $pr->first();    
            if($pr){
                Product::where('id', $pr['id'])->update([
                    'new_product_id' => $p['product_id'],
                    'product_name' => $p['product_name'],
                    'product_code' => $p['barcode'],
                    'prefered_code' => $p['product_code'],
                ]);
                
                ProductVariation::updateOrCreate([
                        'product_id' => $pr['id']
                    ],[
                    'product_id' => $pr['id'],
                    'variation_name' => $p['product_name'],
                    'pos_code' => $p['barcode'],
                    'cost_price' => $p['cost_price'],
                    'sale_price' => $p['unit_price'],
                ]);
                
            }else{
                $cat = Category::where('category_name', $p['category_name'])->first();
                 $web_data = [
                    'product_name' => $p['product_name'],
                    'new_product_id' => $p['product_id'],
                    'prefered_code' => $p['product_code'],
                    'product_code' => $p['barcode'],
                    'brand'          => 1,
                    'product_condition'   => 1,
                    'product_type'   => 3,
                    'category'   => 1,
                    'updated_at'   => date("Y-m-d H:i:s"),
                ];
                $web_data['is_taxable'] = 1;
                if($cat){
                    $web_data['category'] = $cat->catgeory_id;    
                }
                $pro = Product::create($web_data);
                $variation = [
                    'product_id' => $pro->id,
                    'variation_name' => $p['product_name'],
                    'pos_code' => $p['barcode'],
                    'cost_price' => $p['cost_price'],
                    'sale_price' => $p['unit_price'],
                ];
                $query =  ProductVariation::updateOrCreate([
                        'product_id' => $pro->id
                    ], $variation);
            }
        }

        return "Done All Products Synced";
    }

    public function addProduct(Request $req)
    {
        $has_err = false;
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_product', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                // echo "<pre>";
                // print_r($req->input());
                // die();
                $req->validate([
                    'product_name'   => 'required|max:100',
                    'brand'          => 'required|numeric|min:1',
                    'product_slug'   => 'required',
                    'variation'      => 'required',
                ]);
                $web_data = [
                    'product_name'   => $req->product_name,
                    'product_code'   => $req->product_code,
                    'prefered_supplier'   => $req->prefered_supplier,
                    'prefered_code'   => $req->prefered_code,
                    'brand'          => $req->brand,
                    'product_slug'   => $req->product_slug,
                    'product_condition'   => $req->product_condition,
                    'product_type'   => $req->product_type,
                ];

                if(!empty($req->category)){
                    $web_data['category']  = implode(",",$req->category);
                }
                if($req->hasFile('product_image')){
                    $req->validate([
                        'product_image' => 'required|image|max:2048'
                    ]);
                    $web_data['product_image'] = Files::saveProductImage($req->file('product_image'), $req->product_slug);
                }

                if($req->has('is_featured')){
                    $web_data['is_featured'] = $req->is_featured;
                }else{
                    $web_data['is_featured'] = '0';
                }

                if($req->has('for_website')){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }

                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                if ($req->has('gallery_image')){
                    $web_data['is_gallery'] = '1';
                }
                $web_data['product_description']     = $req->product_description;
                $query = Product::create($web_data);
                if($query){
                    if(!empty($req->variation)){
                        $variation_query = Product::add_product_variations($query->id, $req->variation);
                    }else{
                        $variation_query = false;
                    }
                    if(!empty($req->category)){
                        Category::store_product_to_category($query->id, $req->category);
                    }
                    if($variation_query){
                        if(isset($req->gallery_image) && sizeof($req->gallery_image) > '0'){
                            $files = Files::saveProductGalleryImages($query->id, $query->slug ,$req->gallery_image);
                            if(!$files){
                                return back()->with([
                                    "success"=>"Product Added Successfully.",
                                    "error" =>"Gallery images were not added.",
                                ]);
                            }
                        }
                    }else{
                        Product::where('id',$query->id)->delete();
                        return back()->with("error", "Product Variations cannot be added Successfully.");
                    }
                    return back()->with("success", "Product Added Successfully.");
                }else{
                    return back()->with("error", "Product cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    
    public function v2addProduct(Request $req)
    {
        
        $p = $req->product;
        
        $cat = Category::updateOrCreate([
            'category_name' => $p['category_name']
        ], [
            'category_name' => $p['category_name']
        ]);
         $web_data = [
            'product_name' => $p['product_name'],
            'new_product_id' => $p['product_id'],
            'prefered_code' => $p['product_code'],
            'product_code' => $p['barcode'],
            'brand'          => 1,
            'product_condition'   => 1,
            'product_type'   => 3,
            'category'   => 1,
            'updated_at'   => date("Y-m-d H:i:s"),
        ];
        $web_data['is_taxable'] = $p['taxable'] ? 1 : 0;
        if($cat){
            $web_data['category'] = $cat->catgeory_id;    
        }
        if($cat->category_name == 'bike' || $cat->category_name == 'bikes' || $p['type'] == 'Bike'){
            $web_data['product_type'] = 1;
        }
        
        if(str_contains($cat->category_name, 'parts') || str_contains($p['product_name'], 'parts')){
            $web_data['product_type'] = 2;
        }
        
        if(str_contains($cat->category_name, 'accessories') || str_contains($p['product_name'], 'accessories')){
            $web_data['product_type'] = 3;
        }
        

        $pro = Product::create($web_data);
        $variation = [
            'product_id' => $pro->id,
            'variation_name' => $p['product_name'],
            'pos_code' => $p['barcode'],
            'cost_price' => $p['cost_price'],
            'sale_price' => $p['unit_price'],
        ];
        $query = ProductVariation::create($variation);
                
        return ['status' => 'success'];
                
    }
    
    public function editProductPage($id)
    {
        if(User::is_login()){
            $data = [
                'product'    =>  Product::where('id', $id)->first(),
                'categories' => Category::all(),
                'brands' => Brand::all(),
                'settings' => Settings::web_settings(),
                'conditions' => ProductCondition::all(),
                'types' => ProductType::all(),
                'suppliers'=>Supplier::all(),
            ];
            if(!empty($data['product'])){
                $data['variations'] = Product::get_product_variations($data['product']->id);
            }else{
                return redirect(route('view.product'))->with('error', 'No Product Found.');
            }

            // echo "<pre>";
            // print_r($data['variations']);
            // die();
            if(!empty($data['product'])){
                $priv = Roles::is_allowed('is_edit_product', Session::get('role'));
                $is_admin = Roles::is_admin(Session::get('role'));
                if($priv || $is_admin){
                    return view('admin.product.edit_product', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return view('admin.errors.404');
            }

        }else{
            return redirect('/admin/login');
        }
    }

    public function editproduct(Request $req)
    {
        $has_err = false;
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_product', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){

                $req->validate([
                    'product_name'   => 'required|max:100',
                    'product_code'   => 'required|max:100|unique:product,product_code,'. $req->id,
                    'brand'          => 'required|numeric|min:1',
                    'product_slug'   => 'required',
                ]);


                $web_data = [
                    'product_name'   => $req->product_name,
                    'product_code'   => $req->product_code,
                    'prefered_supplier'   => $req->prefered_supplier,
                    'prefered_code'   => $req->prefered_code,
                    'brand'          => $req->brand,
                    'product_slug'   => $req->product_slug,
                    //'product_condition'   => $req->product_condition,
                    'product_type'   => $req->product_type,
                    'updated_at'   => date('Y-m-d H:i:s', strtotime('now')),
                ];

                if(!empty($req->category)){
                    $web_data['category']  = implode(",",$req->category);
                }


                if($req->hasFile('product_image')){
                    $req->validate([
                        'product_image' => 'required|image|max:1024'
                    ]);
                    $web_data['product_image'] = Files::saveProductImage($req->file('product_image'), $req->product_slug);
                }

                if($req->is_featured == '1'){
                    $web_data['is_featured'] = $req->is_featured;
                }else{
                    $web_data['is_featured'] = '0';
                }

                if($req->for_website == '1'){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }

                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                if ($req->has('gallery_image')){
                    $web_data['is_gallery'] = '1';
                }
                $web_data['product_description']     = $req->product_description;
                $query = Product::where('id', $req->id)->update($web_data);
                if($query){
                    if(!empty($req->variation)){
                        $variation_query = Product::update_product_variations($req->id, $req->variation);
                    }
                    if(!empty($req->category)){
                        Category::store_product_to_category($req->id, $req->category);
                    }

                    if(isset($req->gallery_image) && sizeof($req->gallery_image) > '0'){
                        $q  = Gallery::where("product_id", $req->id)->delete();
                        $files = Files::saveProductGalleryImages($req->id, $req->product_slug ,$req->gallery_image);
                        if($files){
                            return back()->with([
                                "success"=>"Product was Updated Successfully.",
                                "error" =>"Gallery images were not added.",
                            ]);
                        }
                     }
                    return back()->with("success", "Product Updated Successfully.");
                }else{
                    return back()->with("error", "Product cannot be Updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    
    
    public function v2editProduct(Request $req)
    {
        $p = $req->product;
        if(!$p['product_id']) return false;
        
        $cat = Category::updateOrCreate([
            'category_name' => $p['category_name']
        ], [
            'category_name' => $p['category_name']
        ]);
         $web_data = [
            'product_name' => $p['product_name'],
            'new_product_id' => $p['product_id'],
            'prefered_code' => $p['product_code'],
            'product_code' => $p['barcode'],
            'brand'          => 1,
            'product_condition'   => 1,
            'product_type'   => 3,
            'category'   => 1,
            'updated_at'   => date("Y-m-d H:i:s"),
        ];
        $web_data['is_taxable'] = $p['taxable'] ? 1 : 0;
        if($cat){
            $web_data['category'] = $cat->catgeory_id;    
        }
        if($cat->category_name == 'bike' || $cat->category_name == 'bikes' || $p['type'] == 'Bike'){
            $web_data['product_type'] = 1;
        }
        
        if(str_contains($cat->category_name, 'parts') || str_contains($p['product_name'], 'parts')){
            $web_data['product_type'] = 2;
        }
        
        if(str_contains($cat->category_name, 'accessories') || str_contains($p['product_name'], 'accessories')){
            $web_data['product_type'] = 3;
        }
        $pro = Product::updateOrCreate([
            'new_product_id' => $p['product_id']  
        ], $web_data);
        $variation = [
            'product_id' => $pro->id,
            'variation_name' => $p['product_name'],
            'pos_code' => $p['barcode'],
            'cost_price' => $p['cost_price'],
            'sale_price' => $p['unit_price'],
        ];
        ProductVariation::updateOrCreate([
            'product_id' => $pro->id
        ], $variation);
        
                
        return ['status' => 'success'];
    }
    
    public function v2editBulkProducts()
    {
          
        foreach ($req->products as $p){
            $cat = Category::updateOrCreate([
                'category_name' => $p['category_name']
            ], [
                'category_name' => $p['category_name']
            ]);
             $web_data = [
                'product_name' => $p['product_name'],
                'new_product_id' => $p['product_id'],
                'prefered_code' => $p['product_code'],
                'product_code' => $p['barcode'],
                'brand'          => 1,
                'product_condition'   => 1,
                'product_type'   => 3,
                'category'   => 1,
                'updated_at'   => date("Y-m-d H:i:s"),
            ];
            $web_data['is_taxable'] = $p['taxable'] ? 1 : 0;
            if($cat){
                $web_data['category'] = $cat->catgeory_id;    
            }
            if($cat->category_name == 'bike'  || $cat->category_name == 'bikes' || $p['type'] == 'Bike'){
                $web_data['product_type'] = 1;
            }
            
            if(str_contains($cat->category_name, 'parts') || str_contains($p['product_name'], 'parts')){
                $web_data['product_type'] = 2;
            }
            
            if(str_contains($cat->category_name, 'accessories') || str_contains($p['product_name'], 'accessories')){
                $web_data['product_type'] = 3;
            }
            $pro = Product::updateOrCreate([
                'new_product_id' => $p['product_id']  
            ], $web_data);
            $variation = [
                'product_id' => $pro->id,
                'variation_name' => $p['product_name'],
                'pos_code' => $p['barcode'],
                'cost_price' => $p['cost_price'],
                'sale_price' => $p['unit_price'],
            ];
             ProductVariation::updateOrCreate([
            'product_id' => $pro->id
        ], $variation);
            
       }
       
        return "Done All Products Synced";
    }
    
    

    public function deleteProduct($id)
    {
        if(User::is_login()){

            $priv = Roles::is_allowed('is_delete_product', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Product::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "product has been deleted.");
                }else{
                    return back()->with("error", "product not found.");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteProductVariation(Request $req)
    {
        $query = Product::delete_product_variations($req->var_id);
        return "Variation Deleted";
    }

    public function createSlug(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_product', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));

            if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Product::check_slug($slug)){
                        $unique_slug = 1;
                    }else{
                        $slug = Str::slug($title." ".$i, "-");
                        $i++;
                    }
                }

                return $slug;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function barcodeScan(Request $req)
    {
        //$url = 'https://api.upcdatabase.org/product/'.$req->code.'?apikey=07F6C7A05902C12077B1838E36E331B3';
        $url = 'https://api.upcitemdb.com/prod/trial/lookup?upc='.$req->code;
        $response = Http::get($url);
        return $response;
    }

    public static function checkPosCode(Request $req)
    {
        if($req->warehouse == '0' || $req->warehouse == null){
            $w = Session::get('warehouse');
        }else{
            $w = $req->warehouse;
        }

        $data['barcode'] =  $req->code;
        $product = Product::get_pos_product_details_from_barcode($req->code, $w);
        $data['product'] = $product['product'];
        if(!empty($data['product'])){
            $data['product_stock'] = StockDetails::check_warehouse_stock_by_product_id($data['product']['variation_id'], $w);
            return $data;
        }else{
            return false;
        }
    }

    public static function checkPreferedCode(Request $req)
    {
        $w = Session::active_warehouse();
        $q = Product::where('warehouse', $w)->where('prefered_code', $req->code)->count();
        if($q == '0'){
            return 'true';
        }else{
            return 'false';
        }
    }


    public static function getProductVariation(Request $req)
    {
        return Product::get_variation_by_id($req->variation_id);
    }

    public static function addInsantProductType(Request $req)
    {
        $req->validate([
            'type_name'   => 'required|max:100',
        ]);


        $web_data['type_name'] = $req->type_name;
        $web_data['type_code'] = strtoupper($web_data['type_name'][0]);
        $query = ProductType::create($web_data);
        $types = ProductType::all();
        $data = '';
        foreach ($types as $k => $v) {
            $data .= '<option value="'.$v->id.'">'.$v->type_name.'</option>';
        }
        return $data;
    }

    public function addExcelProductPage(Request $req)
    {
        if(User::is_login()){
            if(!empty($req->input())){
                echo "<pre>";
                Excel::import(new ProductsImport,request()->file('excel_file'));
                // , function ($reader) {

                //     foreach ($reader->toArray() as $row) {
                //         print_r($row);
                //     }
                // });

                die();
            }else{
                $data['is_admin'] = Roles::is_admin(Session::get('role'));

                if($data['is_admin']){
                    return view('admin.product.add_excel_product', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addExcelVariation(Request $req)
    {
        if(User::is_login()){
            if(!empty($req->input())){
                echo '<pre>';
                Excel::import(new VariationImport,request()->file('excel_file'));
                return back()->with("success", "Variations have successfully been created");
            }else{
                $data['is_admin'] = Roles::is_admin(Session::get('role'));

                if($data['is_admin']){
                    return view('admin.product.add_excel_product', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function get_warehouse_new_bikes_list(Request $req)
    {
        // return $req->input();
        //load New Bikes
        $products = Product::warehouse_products($req->warehouse, $req->term);
        if(!empty($products)){
            //$data = '';
            $arr = [];
            foreach ($products as $k => $p){
                //$data .= '<option value="'.$p->variation_id.'" data-product_id="'.$p->p_id.'">'.$p->variation_name.' ('. $p->pos_code .') - '.$p->condition_code.' - '.$p->prefered_code.' </option>';
                $arr['items'][$k]['id'] = $p->variation_id;
                $arr['items'][$k]['text'] = $p->variation_name.' ('. $p->pos_code .') - '.$p->condition_code.' - '.$p->prefered_code;
            }
            return $arr;
        }else{
            return 0;
        }
    }

    public function get_search_warehouse_product(Request $req){
        $products = Product::all_pos_search_products($req->warehouse, $req->term);
        $data = '';
        if(!empty($products)){
            foreach ($products as $p){
                $data .= '<option value="'.$p->variation_id.'" data-pos="'.$p->pos_code.'" data-price="'.$p->sale_price.'">'.$p->variation_name.' ('. $p->pos_code .') - '.$p->condition_code.' </option>';
            }
        }
        return $data;
    }

    public function get_search_all_product(Request $req){
        return Product::search_all_products($req->term);
    }
}
