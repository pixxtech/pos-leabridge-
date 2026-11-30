<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\Settings;
use App\Models\Product;
use App\Models\PosOrders;
use App\Models\PosOrderAccount;
use App\Models\StockDetails;
use App\Models\MultiWarehouseEmployees;
use App\Models\PosRegisterTiming;

use App\Http\Controllers\viewsController;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

use DateTime;
use Session;

class UserController extends Controller
{

    public function adminLogin(Request $req)
    {
        //if(User::is_login()){
        $banned_url = [
            $req->getSchemeAndHttpHost(),
            $req->getSchemeAndHttpHost().'/admin/login',
            $req->getSchemeAndHttpHost().'/admin/logout',
            $req->getSchemeAndHttpHost().'/storage/logos/1_favicon.png'
        ];

        $req->validate([
            'username' => 'required',
            'userpassword' => 'required'
        ]);
        $dbData = User::where('username', $req->username)
        ->where('status', 1)
        ->where('password', $req->userpassword)->first();

        if($dbData){
            $web_settings = Settings::web_settings();
            $is_admin = Roles::is_admin($dbData->role);

            //if(($dbData->warehouse == $web_settings->warehouse) || $is_admin){
                if(Warehouse::is_active()){
                    $req->session()->put([
                        'user_id'=> $dbData->id,
                        'is_login'=> '1',
                        'username'=> $dbData->username,
                        'first_name'=> $dbData->first_name,
                        'last_name'=> $dbData->last_name,
                        'role'=> $dbData->role,
                        'roles'=> Roles::getRolesFromRoleId($dbData->role),
                        'warehouse'=> $dbData->warehouse
                    ]);

                    if((in_array($req->previous, $banned_url) || strpos($req->previous, 'storage') !== false) || empty($req->previous)){
                        return redirect(route('admin.dashboard'));
                    }else{
                        return redirect($req->previous);
                    }


                }else{
                    return back()->with('error', 'Warehouse is not active.');
                }

            //}else{
            //     return back()->with('error', 'Your account is not in elligible for this website.');
            // }


        }else{
            return back()->with('error', 'Either Username or Password is wrong.');
        }
        // }else{
        //     return back()->with('error', 'You are not authorized to login');
        // }
    }

    public function showDashboard()
    {
        if(User::is_login()){
            $data['settings'] = Settings::web_settings();
            $data['warehouse'] = Warehouse::warehouse_details(Session::get('warehouse'));
            $data['role'] = Roles::where('id', Session::get('role'))->first()->toArray();
            $data['total_products'] = Product::get_total_products();
            $data['today_orders'] = PosOrders::get_today_orders_count();


            $start_date = date('Y-m-d 00:00:00', strtotime('yesterday -7 days'));
            $end_date   = date('Y-m-d 23:59:00', strtotime('yesterday'));

            $data['total_available_stock'] = StockDetails::get_total_available_stock();
            $new_bikes = PosOrderAccount::get_bike_sales_amount(Session::get('warehouse'), [$start_date, $end_date], 'new');
            $old_bikes = PosOrderAccount::get_bike_sales_amount(Session::get('warehouse'), [$start_date, $end_date], 'old');
            $bikes_deposits = PosOrderAccount::get_bikes_total_deposits(Session::get('warehouse'), [$start_date, $end_date]);
            $data['new_bikes'] = $new_bikes + $bikes_deposits['new_bikes'] + $bikes_deposits['combine_bikes'];
            $data['old_bikes'] = $old_bikes + $bikes_deposits['old_bikes'];

            $data['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type(Session::get('warehouse'), [$start_date, $end_date], 'cash', true);
            $data['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type(Session::get('warehouse'), [$start_date, $end_date], 'card', true);
            $data['services_sale'] = PosOrderAccount::get_service_total_sale(Session::get('warehouse'), [$start_date, $end_date]);
            if($data['role']['is_admin']){
                $data['pending_registers'] = PosRegisterTiming::GetAllRegisters('0', 'pending');
            }else{
                $data['pending_registers'] = PosRegisterTiming::GetAllRegisters(Session::get('warehouse'), 'pending');
            }

            $begin = new DateTime( $start_date );
            $end   = new DateTime( $end_date );
            for($i = $begin; $i <= $end; $i->modify('+1 day')){
                $data['dates'][] = $i->format("d-m-Y");
            }
            if($data['role']['is_admin']){
                $data['warehouses'] = Warehouse::orderByRaw('warehouse_name ASC')->get()->toArray();
                foreach($data['warehouses'] as $k => $w){
                    $data['warehouses'][$k]['sales'] = PosOrders::selectRaw('SUM(paid_amount) as total')->groupByRaw('DATE(created_at)')->whereBetween('created_at', [$start_date, $end_date])->where('warehouse', $w['id'])->where('is_sale', '1')->orderByRaw('DATE(created_at) ASC')->get()->toArray();
                }
            }else{
                $data['warehouse']['sales'] = PosOrders::selectRaw('SUM(paid_amount) as total')->groupByRaw('DATE(created_at)')->whereBetween('created_at', [$start_date, $end_date])->where('warehouse', Session::get('warehouse'))->where('is_sale', '1')->orderByRaw('DATE(created_at) ASC')->get()->toArray();
            }

            // echo "<pre>";
            // print_r($data['warehouses'][1]['sales']);
            // die();
            return view('admin.dashboard', $data);
        }else{
            return redirect('/admin/login');
        }
    }

    public function showProfile()
    {
        if(User::is_login()){
            $data = ['profileData'=>User::user_details_by_id(Session::get('user_id'))];
            return view('admin.profile', $data);
        }else{
            return redirect('/admin/login');
        }
    }

    public function showEditProfile()
    {
        if(User::is_login()){
            $data = ['profileData'=>User::where('id', Session::get('user_id'))->first()];
            return view('admin.profile.edit', $data);
        }else{
            return redirect('/admin/login');
        }
    }

    public function saveProfile(Request $req)
    {
        if($req->hasFile('user_profile')){
            $req->validate([
                'user_profile' => 'required|image|max:1024'
            ]);
        }

        $req->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email'
        ]);

        $imgUrl = $req->file('user_profile')->store('users');

        $web_data = array();
        $web_data['first_name'] = $req->first_name;
        $web_data['last_name'] = $req->last_name;
        $web_data['email'] = $req->email;
        if(!empty($req->user_address)){
            $web_data['user_address'] = $req->user_address;
        }
        if(!empty($req->user_phone)){
            $web_data['user_phone'] = $req->user_phone;
        }
        if(!empty($req->user_desc)){
            $web_data['user_desc'] = $req->user_desc;
        }

        if(!empty($req->username)){
            $req->validate(['username' => 'required|unique:users']);
            $web_data['username'] = $req->username;
        }
        if(!empty($req->password)){
            $req->validate(['password' => 'required|min:8|max:16']);
            $web_data['password'] = $req->password;
        }
        
        if(!empty($imgUrl)){
            $web_data['user_profile'] = $imgUrl;
        }
        $query = User::where('id', $req->id)->update($web_data);

        if($query){
            return back()->with("success_message", "Profile Updated Successfully");
        }else{
            return back()->with("err_message", "Error Occured while saving try again later");
        }
    }



    public function showLogin()
    {
        if(User::is_login()){
            return redirect(route('admin.dashboard'));
        }else{
            $data['settings'] = Settings::web_settings();
            if(!empty(session()->get('_previous'))){
                $data['previous_url'] = session()->get('_previous');
            }else{
                $data['previous_url'] = '';
            }
            return view('admin.login', $data)->render();
        }
    }

    public function logout()
    {
        if(User::is_login()){
            session()->pull('user_id');
            session()->pull('is_login');
            session()->pull('username');
            session()->pull('first_name');
            session()->pull('last_name');
            session()->pull('role');
            return redirect('/admin/login');
        }else{
            return redirect('/');
        }
    }



    //
    public function userPage()
    {
        if(User::is_login()){
            $data['roles'] = Roles::getAllRoles();
            $priv = Roles::is_allowed('is_view_user', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['users'] = User::all_users_all_warehouses();
            }else{
                $data['users'] = User::all_user_details(Session::get('warehouse'));
            }

            if($priv || $data['is_admin']){
                return view('admin.user.view_user', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function viewUserProfile($id)
    {
        if(User::is_login()){

            $data = ['profileData'=>User::user_details_by_id($id)];
            $priv = Roles::is_allowed('is_view_user', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));

            if($priv || $data['is_admin']){
                return view('admin.user.view_user_profile', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addUserPage()
    {
        if(User::is_login()){
            $data = [
                'roles' => Roles::getAllRoles(),
            ];
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
                $data['users'] = User::all_users_all_warehouses();
            }else{
                $data['users'] = User::all_user_details(Session::get('warehouse'));
            }


            $priv = Roles::is_allowed('is_add_user', Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.user.add_user', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addUser(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_add_user', Session::get('role'));

            if($priv || $is_admin){
                if($req->hasFile('user_profile')){
                    $req->validate([
                        'user_profile' => 'required|image|max:1024'
                    ]);
                }
                $req->validate([
                    'username'      =>    'required|unique:users,username|max:50',
                    'password'      =>    'required|min:8|max:20',
                    'email'         =>    'required|email|unique:users,email',
                    'first_name'    =>    'required',
                    'last_name'     =>    'required',
                    'role'          =>    'required|numeric|min:1',
                ]);


                foreach($req->input() as $k => $r){
                    if($k != "_token"){
                        $web_data[$k] = $r;
                    }
                }
                if(isset($req->warehouse)){
                    $req->validate([
                        'warehouse'          =>    'numeric|min:1',
                    ]);
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }


                if(isset($req->is_emp) && !empty($req->is_emp)){
                    $web_data['is_emp'] = 1;
                }else{
                    $web_data['is_emp'] = 0;
                }

                if($req->hasFile('user_profile')){
                    $req->validate([
                        'user_profile' => 'required|image|max:1024'
                    ]);
                    $ext = $req->file('user_profile')->extension();
                    $web_data['user_profile'] = $req->file('user_profile')->storeAs('user', $req->username.".".$ext);
                }
                $web_data['status'] = 0;
                if(!empty($req->status)){
                    $web_data['status'] = $req->status;
                }

                $query = User::create($web_data);

                if($query){
                    $multi_warehouse = [];
                    $warehouses = Warehouse::all();
                    foreach ($warehouses as $k => $w) {
                        $multi_warehouse[$k]['multi_warehouse_id'] = $w->id;
                        $multi_warehouse[$k]['employee_id'] = $query->id;
                        if($query->warehouse == $w->id){
                            $multi_warehouse[$k]['is_active'] = 1;
                        }else{
                            $multi_warehouse[$k]['is_active'] = 0;
                        }
                    }

                    if(!empty($multi_warehouse)){
                        MultiWarehouseEmployees::insert($multi_warehouse);
                    }

                    // Telemetry to old developer server removed for security & performance
                    // $url = 'https://posv2.pixxtech.com/api/old-software/add-employee';
                    // try {
                    //     $response = Http::post($url, [
                    //         'emp' =>  $query,
                    //     ]);
                    // }
                    // catch (Exception $e){
                    //     $result['curl_status'] = $e->getMessage();
                    // }

                    return back()->with("success", "User Added Successfully.");
                }else{
                    return back()->with("error", "User cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function multiWarehouseUsers(Request $req){
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
                $data['total_warehouses'] = $data['warehouses']->count();
                $data['users'] = User::all_users_all_warehouses();

                if(!empty($req->input())){
                    MultiWarehouseEmployees::where('employee_id', '<>', '0')->update(['is_active' => 0]);
                    $multi = [];
                    foreach($req->warehouse as $emp => $w){

                        foreach($w as $active){
                            $multi['multi_warehouse_id'] = $active;
                            $multi['employee_id'] = $emp;
                            $multi['is_active'] = 1;
                            MultiWarehouseEmployees::updateOrCreate(['employee_id'=>$emp, 'multi_warehouse_id'=>$active] , $multi);
                        }
                    }
                    viewsController::clear_cache();
                    return back()->with("success", "Successfully Updated Multi Warehouse Users");
                }
                return viewsController::cached_view(Session::get('user_id'), $data,'admin.user.multi_warehouse_users');

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }


        }else{
            return redirect('/admin/login');
        }
    }

    public function editUserPage($id)
    {
        if($id != "1"){
            if(User::is_login()){
                $data = [
                    'user'    =>  User::where('id', $id)->first(),
                    'roles' => Roles::getAllRoles(),
                ];
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                    $data['users'] = User::all_users_all_warehouses();
                }else{
                    $data['users'] = User::all_user_details(Session::get('warehouse'));
                }

                $priv = Roles::is_allowed('is_edit_user', Session::get('role'));
                if($priv || $data['is_admin']){
                    return view('admin.user.edit_user', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return redirect('/admin/login');
            }
        }else{
            return redirect("/admin/dashboard");
        }
    }

    public function editUser(Request $req)
    {
        $imgUrl ="";
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_user', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $req->validate([
                    'username'      =>    'required|max:50|unique:users,username,'.$req->id,
                    'password'      =>    'required|min:8|max:20',
                    'email'         =>    'required|email|unique:users,email,'.$req->id,
                    'first_name'    =>    'required',
                    'last_name'     =>    'required',
                    'role'          =>    'required|numeric|min:1',
                ]);


                foreach($req->input() as $k => $r){
                    if($k != "_token"){
                        $web_data[$k] = $r;
                    }
                }
                if(isset($req->warehouse)){
                    $req->validate([
                        'warehouse'          =>    'numeric|min:1',
                    ]);
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }

                if(isset($req->is_emp) && !empty($req->is_emp)){
                    $web_data['is_emp'] = 1;
                }else{
                    $web_data['is_emp'] = 0;
                }
                $web_data['status'] = 0;
                if(!empty($req->status)){
                    $web_data['status'] = $req->status;
                }

                if($req->hasFile('user_profile')){
                    $req->validate([
                        'user_profile' => 'required|image|max:1024'
                    ]);
                    $ext = $req->file('user_profile')->extension();
                    $web_data['user_profile'] = $req->file('user_profile')->storeAs('user', $req->username.".".$ext);
                }



                $query = User::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "User Updated Successfully.");
                }else{
                    return back()->with("error", "User cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteUser($id)
    {   
        return ;
        if(User::is_login()){

            $priv = Roles::is_allowed('is_delete_user', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $cat=User::where("id", $id)->delete();
                if($cat){
                    return back()->with("success", "User has been deleted.");
                }else{
                    return back()->with("error", "User not found.");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

}
