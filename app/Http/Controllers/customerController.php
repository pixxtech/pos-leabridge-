<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Crypt;
use Session;
use App\Models\Customer;
use App\Models\Settings;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;

class customerController extends Controller
{
    
    public function register(Request $req)
    {
        if(!Customer::is_login()){
            $req->validate([ 
                'customer_name'             =>  'required',
                'customer_postal_address'   =>  'required',
                'customer_phone'            =>  'required',
                'customer_email'            =>  'required|email|unique:customer,customer_email',
                'customer_username'         =>  'required|unique:customer,customer_username',
                'customer_password'         =>  'required|required_with:customer_confirm_password|same:customer_confirm_password',
                'customer_postcode'         =>  'required',
                'country'                   =>  'required|numeric|min:1',
                'state'                     =>  'required|numeric|min:1',
            ]);
            foreach($req->input() as $k => $d){
                $data[$k] = $d;
            }
            $data['customer_password'] = $req->customer_password;
            $data['warehouse'] = Settings::active_warehouse();
            $query = Customer::create($data);
            if($query){
                return back()->with('success', 'Successfully Regsitered');    
            }else{
                return back()->with('error', 'Either Username or Password is wrong.');
            }
        }else{
            return redirect('/');
        }
    }

    public function login(Request $req)
    {
        $req->validate([
            'email_username' => 'required',
            'password' => 'required',
        ]);
        $dbData = Customer::where('customer_email', $req->email_username)->orWhere('customer_username', $req->email_username)->first();
        if(!empty($dbData)){
            if($req->password == $dbData['customer_password']){ 
                Session::put([
                    'customer_id'=> $dbData->id,
                    'is_customer_login'=> '1',
                    'customer_name'=> $dbData->customer_name,
                    'warehouse' => $dbData->warehouse
                ]);
                return redirect("/");            
            }else{
                return back()->with('error', 'Password Mismatched');    
            }            
        }else{
            return back()->with('error', 'Username or Email not Found');
        }        
    }

    public function customerPage(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_view_customers', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
                if(!empty($req->input())){
                    $data['all_customers'] = Customer::select(['customer.id AS customer_id','customer.*','w.warehouse_name'])->where('customer.warehouse', $req->warehouse)->join('warehouse AS w', 'w.id', 'customer.warehouse')->orderByRaw('customer.created_at DESC')->get();
                }

                // echo "<pre>";
                // print_r($data['all_customers']);
                // die();

                return view('admin.customers.all_customers', $data);
            }elseif($priv){
                $data['all_customers'] = Customer::where('warehouse', Settings::active_warehouse())->get();
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
            
        }
    }    


    public function addCustomer(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_customers', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['settings'] = Settings::web_settings();
            if($data['is_admin'] || $priv){
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }
                if(!empty($req->input())){
                    $req->validate([ 
                        'customer_name'      =>  'required',
                        'customer_phone'     =>  'required',
                        'customer_email'     =>  'required|email|unique:customer,customer_email',
                        'customer_username'  =>  'required|unique:customer,customer_username',
                        'customer_password'  =>  'required',
                        'country'            =>  'required|numeric|min:1',
                        'state'              =>  'required|numeric|min:1',
                        'warehouse'          =>  'required|numeric|min:1'
                    ]);
                    foreach($req->input() as $k => $d){
                        $web_data[$k] = $d;
                    }
                    $web_data['customer_password'] = $req->customer_password;
                    
                    $query = Customer::create($web_data);
                    if($query){
                        return back()->with('success', 'Successfully Regsitered');    
                    }else{
                        return back()->with('error', 'Either Username or Password is wrong.');
                    }

                }else{

                    return view('admin.customers.add_customer', $data);
                }

                // echo "<pre>";
                // print_r($data['all_customers']);
                // die();

                
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
            
        }
    } 
    
    
    public function addInstantCustomer(Request $req)
    {
        
        if(User::is_login()){
        if(!empty($req->input())){
            $req->validate([ 
                'customer_name'      =>  'required',
                'customer_phone'     =>  'required',
                'customer_email'     =>  'required|email|unique:customer,customer_email',
            ]);

            $web_data['customer_name'] = $req->customer_name;
            $web_data['customer_phone'] = $req->customer_phone;
            $web_data['customer_email'] = $req->customer_email;
            $web_data['customer_address'] = $req->customer_address;
            $web_data['customer_postal_address'] = $req->customer_address;
            $user = explode('@', $req->customer_email);
            $web_data['customer_username'] = $user[0];
            $web_data['customer_password'] = $req->customer_email;
            $web_data['customer_username'] = $req->warehouse;

            $query = Customer::create($web_data);
            if($query){
                return true;
            }else{
                return false;
            }

        }else{

            return false;
        }

                // echo "<pre>";
                // print_r($data['all_customers']);
                // die();
            
        }
    } 
    
    public function logout()
    {
        Session::flush();
        return redirect("/");            
    
    }

}
