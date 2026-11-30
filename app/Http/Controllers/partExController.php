<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\PosCustomers;
use App\Models\Settings;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\CustomerCustomFields;
use App\Models\PartEx;


class partExController extends Controller
{
    public function viewPartEx(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));

            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['current_month'] = date('M', strtotime('this month'));
                $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::all();
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                    ]);
                    if(!empty($req->month)){
                        $data['month'] = date('Y-m', strtotime($req->month));
                        $start = date('Y-m-d', strtotime('first day of '.$data['month']));
                        $end = date('Y-m-d', strtotime('last day of '.$data['month']));
                        $data['part_exs'] = PartEx::join('pos_customers AS pc', 'pc.id', 'pos_part_ex.customer_id')
                        ->where('pc.warehouse', $req->warehouse)
                        ->whereBetween('pos_part_ex.part_ex_time', [$start, $end])
                        ->get();
                    }else{
                        $data['part_exs'] = PartEx::join('pos_customers AS pc', 'pc.id', 'pos_part_ex.customer_id')
                        ->where('pc.warehouse', $req->warehouse)
                        ->get();
                    }

                    foreach($data['part_exs'] as $k => $p){
                        $data['part_exs'][$k]['basic'] = PartEx::part_ex_basic_details($p->part_ex_id);
                    }
                }
                return view('admin.part_ex.view_part_ex', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function viewSinglePartEx(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            if($priv || $data['is_admin']){
                if(empty($req->id) || $req->id <= 0){
                    abort(404);
                }
                $data['settings'] = Settings::web_settings();
                $data['part_ex'] = PartEx::join('pos_customers AS pc', 'pc.id', 'pos_part_ex.customer_id')->where('pos_part_ex.part_ex_id', $req->id)->first();
                if(!empty($data['part_ex'])){
                    $data['warehouse'] = Warehouse::warehouse_details($data['part_ex']->warehouse_id);
                    $data['part_ex']['details'] = CustomerCustomFields::get_part_ex_answers_from_part_id($data['part_ex']->part_ex_id);
                    return view('admin.part_ex.view_single_part_ex', $data);
                }else{
                    abort(404);
                }
                
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
}
