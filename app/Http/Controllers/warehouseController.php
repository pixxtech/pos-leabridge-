<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\WarehouseTimings;
use App\Models\PosOrders;
use App\Http\Controllers\Files;

class warehouseController extends Controller
{

    public function checkProducts()
    {
        //return 'working';
    //    $wa = Warehouse::all();
    //     $type = ['C','C3','CR','C3R','CP','C3P','M','P','G'];
    //     foreach($wa as $w){
    //         echo $w->warehouse_name.$w->id.'<br>';
    //         foreach ($type as $t) {
    //             echo $t.'<br>';
    //             $n = 1;
    //             $orders = PosOrders::where('warehouse', $w->id)
    //             ->where('invoice_no', 'LIKE', "%INV-".$t.'-%')
    //             ->orderBy('id', 'ASC')
    //             ->get();

    //             foreach ($orders as $o) {
    //                 echo $o->id.'<br>';
    //                 $invoice_no = 'INV-'.$t.'-'.$n;
    //                 $c = PosOrders::where('id', $o->id)
    //                 ->update([
    //                     'invoice_no' => $invoice_no
    //                 ]);
    //                 echo $c.'-'.$n.'<br>';
    //                 if($c){
    //                     //echo $n.'<br>';
    //                     $n++;
    //                 }
    //             }
    //         }

    //     }
    }


    public function warehousePage()
    {
        if(User::is_login()){
            $data = ['warehouses'=>Warehouse::all()];
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                return view('admin.warehouse.view_warehouse', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    public function addWarehousePage()
    {
        if(User::is_login()){
            $data = [
                'warehouses'=>Warehouse::all()
            ];
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                return view('admin.warehouse.add_warehouse', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addWarehouse(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){

                $req->validate([
                    'warehouse_name' => 'required|max:100',
                    'warehouse_email' => 'email'
                ]);

                $web_data['warehouse_name'] = $req->warehouse_name;
                $web_data['warehouse_code'] = $req->warehouse_code;
                $web_data['warehouse_phone'] = $req->warehouse_phone;
                $web_data['warehouse_address'] = $req->warehouse_address;
                $web_data['warehouse_email'] = $req->warehouse_email;
                $web_data['warehouse_website'] = $req->warehouse_website;
                if($req->status){
                    $web_data['status'] = '1';
                }else{
                    $web_data['status'] = '0';
                }

                if($req->hasFile('warehouse_image')){
                    $web_data['warehouse_image'] = Files::saveWarehouseImage($req->file('warehouse_image'), $req->warehouse_name);
                }

                if($req->hasFile('print_logo')){
                    $web_data['print_logo'] = Files::saveWarehouseImage($req->file('print_logo'), $req->warehouse_name.'_print');
                }

                $query = Warehouse::create($web_data);
                if($query){
                    return back()->with("success", "Warehouse Added Successfully.");
                }else{
                    return back()->with("error", "Warehouse cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editWarehousePage($id)
    {
        if(User::is_login()){
            $data = [
                'warehouse'     =>  Warehouse::where('id', $id)->first(),
                'warehouses'    =>  Warehouse::all()
            ];
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                return view('admin.warehouse.edit_warehouse', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editWarehouse(Request $req)
    {
        if(User::is_login()){
             $is_admin = Roles::is_admin(session('role'));

            if($is_admin){

                $req->validate([
                    'warehouse_name' => 'required|max:100',
                    'warehouse_email' => 'email'
                ]);

                $web_data['warehouse_name'] = $req->warehouse_name;
                $web_data['warehouse_code'] = $req->warehouse_code;
                $web_data['warehouse_phone'] = $req->warehouse_phone;
                $web_data['warehouse_address'] = $req->warehouse_address;
                $web_data['warehouse_email'] = $req->warehouse_email;
                $web_data['warehouse_website'] = $req->warehouse_website;
                if($req->status){
                    $web_data['status'] = '1';
                }else{
                    $web_data['status'] = '0';
                }
                if($req->hasFile('warehouse_image')){
                    $web_data['warehouse_image'] = Files::saveWarehouseImage($req->file('warehouse_image'), $req->warehouse_name);
                }

                if($req->hasFile('print_logo')){
                    $web_data['print_logo'] = Files::saveWarehouseImage($req->file('print_logo'), $req->warehouse_name.'_print');
                }

                $query = Warehouse::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Warehouse Updated Successfully.");
                }else{
                    return back()->with("error", "Warehouse cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteWarehouse($id)
    {
        if($id != "1"){
            if(User::is_login()){
                $is_admin = Roles::is_admin(session('role'));

                if($is_admin){
                    $cat=Warehouse::where("id", $id)->delete();
                    if($cat){
                        return back()->with("success", "Warehouse has been deleted.");
                    }else{
                        return back()->with("error", "Warehouse not found.");
                    }

                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return redirect('/admin/login');
            }
        }else{
            return  redirect('/admin/login');
        }
    }

    public function warehouseTimingsPage()
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                $data['warehouses'] = Warehouse::all();
                return view('admin.warehouse.warehouse_timings', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function warehouseTimings(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                $req->validate([
                    'sun_opening' => 'required',
                    'sun_closing' => 'required',
                    'mon_opening' => 'required',
                    'mon_closing' => 'required',
                    'tue_opening' => 'required',
                    'tue_closing' => 'required',
                    'wed_opening' => 'required',
                    'wed_closing' => 'required',
                    'thu_opening' => 'required',
                    'thu_closing' => 'required',
                    'fri_opening' => 'required',
                    'fri_closing' => 'required',
                    'sat_opening' => 'required',
                    'sat_closing' => 'required',
                    'warehouse_id'=> 'required|numeric|min:1',
                ]);
                foreach($req->input() as $k => $d){
                    if($k != '_token'){
                        $data[$k] = $d;
                    }
                }
                $q = WarehouseTimings::updateOrCreate(['warehouse_id' => $req->warehouse_id] , $data);
                return back()->with("success", "Timings Saved for the warehouse");

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function getWarehouseTimings($id)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            if($is_admin){
                $timings = WarehouseTimings::where('warehouse_id', $id)->first();
                return $timings;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function getAllWarehouses(){
        return Warehouse::getAllWarehouses();
    }



}
