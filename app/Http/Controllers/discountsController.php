<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles;
use App\Models\User;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\DiscountProducts;
use App\Models\Product;
use App\Models\Settings;


class discountsController extends Controller
{
    //
    public function viewDiscounts(){
        if(User::is_login()){
            $data = [
                'products'=>Product::all(),
                'discounts'=>Discounts::all(),
                'currency'=>Settings::active_currency(),
            ];
            $priv = Roles::is_allowed('is_discounts',session('role'));

            $data['is_admin'] = Roles::is_admin(session('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }
            if($priv || $data['is_admin']){
                return view('admin.discounts.view_discounts', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addDiscounts(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_discounts', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){   
                
                $req->validate([
                    'discount_title'    => 'required|max:100',
                    'discount_type'     => 'required|in:Fix,Percentage',
                    'discount_amount'   => 'required|numeric|min:0',
                    'products'          => 'required|array',
                    'starts_on'         => 'required',
                    'expires_on'        => 'required',

                ]);
                $web_data = [
                    'discount_title'  => $req->discount_title,
                    'discount_type'   => $req->discount_type,
                    'discount_amount' => $req->discount_amount,
                    'starts_on'       => $req->starts_on,
                    'expires_on'      => $req->expires_on,
                ];
                                
                if($req->has('warehouse')){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = session('warehouse');
                }
                $query = Discounts::create($web_data);
                if($query){
                    $latest_id = Discounts::latest('id')->where('warehouse', $web_data['warehouse'])->first();
                    foreach($req->products as $k => $pr){
                        $d[$k]['discount_id'] = $latest_id->id;
                        $d[$k]['product_id'] = $pr;
                    }
                    // return $d;
                    DiscountProducts::insert($d);
                    return back()->with("success", "Discounts Added Successfully.");
                }else{
                    return back()->with("error", "Discounts cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editDiscountsPage($id){
        if(User::is_login()){
            $data = [
                'products'=>Product::all(),
                'discounts'=>Discounts::all(),
                'currency'=>Settings::active_currency(),
                'discount' => Discounts::find($id),
            ];
            $priv = Roles::is_allowed('is_discounts',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }
            if($priv || $data['is_admin']){
                return view('admin.discounts.edit_discounts', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editDiscounts(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_discounts', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){   
                
                $req->validate([
                    'discount_title'    => 'required|max:100',
                    'discount_type'     => 'required|in:Fix,Percentage',
                    'discount_amount'   => 'required|numeric|min:0',
                    'products'          => 'required|array',
                    'starts_on'         => 'required',
                    'expires_on'        => 'required',

                ]);
                $web_data = [
                    'discount_title'  => $req->discount_title,
                    'discount_type'   => $req->discount_type,
                    'discount_amount' => $req->discount_amount,    
                    'starts_on'       => $req->starts_on,
                    'expires_on'      => $req->expires_on,
                ];
                
                // $web_data['products'] = implode(",", $req->products);
                
                if($req->has('warehouse')){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = session('warehouse');
                }
                $query = Discounts::where('id', $req->id)->update($web_data);
                if($query){
                    DiscountProducts::where('discount_id', $req->id)->delete();
                    foreach($req->products as $k => $pr){
                        $d[$k]['discount_id'] = $req->id;
                        $d[$k]['product_id'] = $pr;
                    }
                    DiscountProducts::insert($d);
                    return back()->with("success", "Discounts Updated Successfully.");
                }else{
                    return back()->with("error", "Discounts cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function deleteDiscount($id)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_discounts', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $query = Discounts::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Discount has been deleted.");
                }else{
                    return back()->with("error", "Discount not found.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }



}
