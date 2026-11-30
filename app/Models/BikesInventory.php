<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Warehouse;

class BikesInventory extends Model
{
    use HasFactory;
    protected $table = "bikes_inventory";
    protected $fillable = [
        'bike_status',
        'product_id',
        'db_number',
        'make',
        'model',
        'weight',
        'color',
        'frame_size',
        'initial_cost_price',
        'final_cost_price',
        'sale_pirce',
        'purchase_date',
        'purchase_by', //Can by Direct Purchase, Cash Purchase, Part Exchange
        'purchase_by_id', //For Cash Purchase and Part Ex
        'production_date',
        'sold_date',
        'sold_to', //Customer
        'sold_by', //Biller
        'sold',
    ];
    public static function make_db_num($code, $num){
        return $code.'-'.str_pad((int) $num, 5, '0', STR_PAD_LEFT);
    }

    public static function generate_next_db_num($w){
        $last_record = BikesInventory::join('warehouse AS w', 'w.id', 'bikes_inventory.warehouse')
        ->where('bikes_inventory.warehouse', $w)
        ->orderBy('bikes_inventory.db_number', 'DESC')
        ->first();
        if($last_record){
            $db = explode('-', $last_record->db_number);
            $new_db = BikesInventory::make_db_num($last_record->warehouse_code, (int) ($db[1]) + 1);
        }else{
            $warehouse = Warehouse::get_warehouse_details($w);
            $new_db = $warehouse->warehouse_code.'-00001';
        }
        return $new_db;
    }

    public static function get_last_db_num_data($w, $only_num = false){
        $last_record = BikesInventory::join('warehouse AS w', 'w.id', 'bikes_inventory.warehouse')
        ->where('bikes_inventory.warehouse', $w)
        ->orderBy('bikes_inventory.db_number', 'DESC')
        ->first();
        if($last_record){
            $db = explode('-', $last_record->db_number);
            if($only_num){
                return (int) $db[1];
            }else{
                return $db;
            }
        }
        $warehouse = Warehouse::get_warehouse_details($w);
        if($only_num){
            return 1;
        }else{
            return [
                $warehouse->warehouse_code,
                '00001',
                'new-entry'
            ];
        }        
    }
    
    public static function store_multiple_bikes_from_stock($w, $bikes = array()){
        $inventory = array();
        $n = 0;
        $last_db = BikesInventory::get_last_db_num_data($w);
        if(!empty($db[2])){
            $db_num = $last_db[1];
        }else{
            $db_num = (int) $last_db[1] + 1;
        }
        foreach ($bikes as $k => $bike) {
            for($i = 0; $i < $bike['quantity']; $i++) {
                if($bike['bike_condition'] == 1){
                    $inventory[$n]['bike_status'] = 'Boxed';
                }else{
                    $inventory[$n]['bike_status'] = 'On Hold';
                }
                $inventory[$n]['product_id'] = $bike['product_id'];
                $inventory[$n]['db_number'] = BikesInventory::make_db_num($last_db[0], $db_num);
                $inventory[$n]['initial_cost_price'] = $bike['total_cost']/$bike['quantity'];
                $inventory[$n]['final_cost_price'] = $bike['total_cost']/$bike['quantity'];
                $inventory[$n]['sale_price'] = $bike['total_cost']/$bike['quantity'];
                $inventory[$n]['purchase_date'] = $bike['purchase_date'];
                $inventory[$n]['purchase_by'] = 'Direct';
                $inventory[$n]['purchase_by_id'] = $bike['stock_order_num'];
                $inventory[$n]['bike_condition'] = $bike['bike_condition'];
                $inventory[$n]['warehouse'] = $w;

                if(!empty($bike['make']))
                    $inventory[$n]['make'] = $bike['make'];
                if(!empty($bike['model']))
                    $inventory[$n]['model'] = $bike['model'];
                if(!empty($bike['weight']))
                    $inventory[$n]['weight'] = $bike['weight'];
                if(!empty($bike['color']))
                    $inventory[$n]['color'] = $bike['color'];
                if(!empty($bike['frame_size']))
                    $inventory[$n]['frame_size'] = $bike['frame_size'];
                $n++;
                $db_num++;
            }    
        }
        if(!empty($inventory)){
            BikesInventory::insert($inventory);
            return true;
        }else
            return false;
    }


    public static function get_warehouse_bikes_count_by_status($w, $status='all', $cond = 'all'){
        //Type can be Parts, Accessories
        if($status == 'boxed'){
            $s = 'Boxed';
        }elseif($status == 'hold'){
            $s = 'On Hold';
        }elseif($status == 'produced'){
            $s = 'Produced';
        }

        if($cond == 'new'){
            $c = '1';
        }elseif($cond == 'old'){
            $c = '2';
        }

        if(empty($s) && empty($c)){
            $stock = BikesInventory::join('product AS p', 'p.id', 'bikes_inventory.product_id')
                ->join('warehouse AS w','w.id','bikes_inventory.warehouse')
                ->where('bikes_inventory.warehouse', $w)
                ->orderByRaw('w.id ASC')
                ->count('bike_id');
        }elseif(empty($s) && !empty($c)){
            $stock = BikesInventory::join('product AS p', 'p.id', 'bikes_inventory.product_id')
                ->join('warehouse AS w','w.id','bikes_inventory.warehouse')
                ->where('bikes_inventory.warehouse', $w)
                ->where('bikes_inventory.bike_condition', $c)
                ->orderByRaw('w.id ASC')
                ->count('bike_id');
        }elseif(!empty($s) && empty($c)){
            $stock = BikesInventory::join('product AS p', 'p.id', 'bikes_inventory.product_id')
                ->join('warehouse AS w','w.id','bikes_inventory.warehouse')
                ->where('bikes_inventory.warehouse', $w)
                ->where('bikes_inventory.bike_status', $s)
                ->orderByRaw('w.id ASC')
                ->count('bike_id');
        }else{
            $stock = BikesInventory::join('product AS p', 'p.id', 'bikes_inventory.product_id')
                ->join('warehouse AS w','w.id','bikes_inventory.warehouse')
                ->where('bikes_inventory.warehouse', $w)
                ->where('bikes_inventory.bike_condition', $c)
                ->where('bikes_inventory.bike_status', $s)
                ->orderByRaw('w.id ASC')
                ->count('bike_id');
        }

       
        return $stock;
    }
    
}
