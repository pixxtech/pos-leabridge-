<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductType;
use App\Models\ProductCondition;
use App\Models\POSGeneralProducts;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Country;
use Session;

class posSettingsController extends Controller
{
    public function posSettings(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if ($priv || $is_admin){
                $data['settings'] = Settings::where('id', Settings::web_settings_id())->first();
                $data['countries'] = Country::all();
                $data['warehouses'] = Warehouse::all();
                $data['categories'] = Category::all();
                $data['brands'] = Brand::all();
                $data['types'] = ProductType::all();
                // echo "<pre>";
                // print_r($data['settings']);
                // die();
                return view("admin.settings", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
        
    }

    public function posGeneralProducts(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if ($priv || $is_admin){
                $data['products'] = POSGeneralProducts::all_general_products();
                $data['types'] = ProductType::all();
                $data['conditions'] = ProductCondition::all();
                if(!empty($req->input())){
                    $req->validate([
                        'general_product_name' => 'required',
                    ]);
                    $web_data['general_product_name'] = $req->general_product_name;
                    $web_data['type'] = $req->type;
                    $web_data['product_condition'] = $req->product_condition;
                    $query = POSGeneralProducts::create($web_data);
                    if($query){
                        return back()->with('success', 'Successfully created a General Product');
                    }else{
                        return back()->with('error', 'Product cannot be created');
                    }
                }
                // echo "<pre>";
                // print_r($data['products']);
                // die();
                return view("admin.pos_settings.general_products", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
        
    }
}
