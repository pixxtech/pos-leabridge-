<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\BikesInventory;
use App\Models\StockDetails;
use Session;

class InventoryController extends Controller
{
    public function viewInventory(){
        $roles = Session::get('roles');
        //$data['stocks'] = StockOrder::get_stock_data(),
        $data['warehouses'] = Warehouse::getAllWarehouses();
        foreach ($data['warehouses'] as $k => $w) {
            //$data['warehouses'][$k]['all_other_stock'] = StockDetails::get_warehouse_product_stock_data($w->id, true);
            $data['warehouses'][$k]['new_parts'] = StockDetails::get_warehouse_product_stock_by_type($w->id, 'parts', 'new',true);
            $data['warehouses'][$k]['old_parts'] = StockDetails::get_warehouse_product_stock_by_type($w->id, 'parts', 'old',true);
            $data['warehouses'][$k]['new_accessories'] = StockDetails::get_warehouse_product_stock_by_type($w->id, 'accessories', 'new',true);
            $data['warehouses'][$k]['old_accessories'] = StockDetails::get_warehouse_product_stock_by_type($w->id, 'accessories', 'old',true);
            $data['warehouses'][$k]['box_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($w->id, 'boxed', 'all');
            $data['warehouses'][$k]['hold_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($w->id, 'hold', 'all');
            $data['warehouses'][$k]['produced_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($w->id, 'produced', 'all');

        }

        //dd($data['warehouses']);
        return view('admin.inventory.view_inventory', $data);

    }

    public function viewWarehouseInventory($warehouse){
        $roles = Session::get('roles');
        //$data['stocks'] = StockOrder::get_stock_data(),
            //$data['warehouses'][$k]['all_other_stock'] = StockDetails::get_warehouse_product_stock_data($w->id, true);
        $p['new_parts'] = StockDetails::get_warehouse_product_stock_by_type($warehouse, 'parts', 'new',true);
        $p['old_parts'] = StockDetails::get_warehouse_product_stock_by_type($warehouse, 'parts', 'old',true);
        $p['new_accessories'] = StockDetails::get_warehouse_product_stock_by_type($warehouse, 'accessories', 'new',true);
        $p['old_accessories'] = StockDetails::get_warehouse_product_stock_by_type($warehouse, 'accessories', 'old',true);
        $p['new_box_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'boxed', 'new');
        $p['new_hold_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'hold', 'new');
        $p['new_produced_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'produced', 'new');
        $p['old_box_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'boxed', 'old');
        $p['old_hold_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'hold', 'old');
        $p['old_produced_bikes'] = BikesInventory::get_warehouse_bikes_count_by_status($warehouse, 'produced', 'old');

        $data['total_products'] = array_sum($p);
        $data = array_merge($data, $p);
        $data['warehouse'] = Warehouse::get_warehouse_details($warehouse);
        return view('admin.inventory.view_warehouse_inventory', $data);
    }

    public function viewProducedBikes(){
        if(User::is_login()){
            $data = [
                'stocks'=>StockOrder::get_stock_data(),
                'role' => Roles::where('id', Session::get('role'))->first(),
            ];
            $priv = Roles::is_allowed('is_view_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }
            if($priv || $data['is_admin']){
                return view('admin.stock.view_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function produceBike(Request $req){
        if(User::is_login()){
            $data = [
                'role' => Roles::where('id', Session::get('role'))->first(),
            ];
            $priv = Roles::is_allowed('is_add_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }else{
                $data['warehouse'] = Settings::active_warehouse();
            }
            if($priv || $data['is_admin']){
                if(!empty($req->input())){
                    echo "<pre>";
                    print_r($req->input());
                    die();
                }
                return view('admin.inventory.produce_bike', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


}
