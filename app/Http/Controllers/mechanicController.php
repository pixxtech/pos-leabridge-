<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Settings;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\Mechanic;
use Session;

class mechanicController extends Controller
{
    
    public function addMechanic(Request $req)
    {
        if(User::is_login()){
            if(!empty($req->input())){
                $is_admin = Roles::is_admin(Session::get('role'));
                $req->validate([
                    'employee' => 'required|numeric|min:1',
                    'title'    => 'array'
                ]);
                Mechanic::where('mechanic_id', $req->employee)->delete();
                if(empty($req->title)){
                    return back()->with('error', 'No Timing was selected');
                }

                foreach($req->title as $k=>$v){
                        $web_data[$k]['warehouse_id'] = $req->warehouse;
                        $web_data[$k]['mechanic_id'] = $req->employee;
                        $web_data[$k]['description'] = $req->desc;
                        $web_data[$k]['slot_title'] = $v;
                        $start = explode('(', $req->start_time[$k]);
                        $web_data[$k]['start_time'] = $start[0];
                        if($req->end_time[$k] != 'null'){
                            // print_r($req->end_time[$k]);
                            // die();
                            $end = explode('(', $req->end_time[$k]);
                            $web_data[$k]['end_time'] = $req->end_time[$k];
                        }else{
                            $web_data[$k]['end_time'] = '';
                        }
                        $web_data[$k]['class_name'] = $req->class_names[$k];                   
                    
                }

                

                if(!empty($web_data)){
                    $query = Mechanic::insert($web_data);
                }elseif($up){
                    return back()->with('success', 'Successfully Updated Timings');
                }else{
                    return back()->with('error', 'Something went wrong');
                }
                

                
                if($query){
                    return back()->with('success', 'Successfully Updated Timings');    
                }else{
                    return back()->with('error', 'Something went wrong.');
                }
            }
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            // die($data['is_admin']);
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }else{
                $data['users'] = User::all_user_details(Session::get('warehouse'));
                $data['warehouse'] = Warehouse::get_warehouse_details(Session::get('warehouse'));
            }
            
            $data['settings'] = Settings::web_settings();
            
            return view('admin.mechanic.add_mechanic', $data);
        }else{
            return redirect('/');
        }
    }

    public function getMechanicTimings(Request $req){
        $data = Mechanic::where('warehouse_id', $req->warehouse)->where('mechanic_id', $req->emp)->get()->toArray();
        if(!empty($data)){
            return $data;
        }else{
            return null;
        }
        
    }

   

}
