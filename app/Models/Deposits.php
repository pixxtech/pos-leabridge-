<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class Deposits extends Model
{
    use HasFactory;
    protected $table ="deposits";
    protected $fillable = [
        'deposit_from',
        'total_items',
        'grand_total',
        'initial_deposit',
        'deposit_date',
        'deposit_completed_date',
        'deposit_status',
        'biller_id',
        'customer_id',
        'warehouse',
    ];
    protected $primaryKey = 'deposit_id';  

    public static function save_multiple_products($products)
    {
        return DB::table('deposit_products')->insert($products);
    }

    public static function get_deposit_products_from_id($id)
    {
        $deposit['deposit'] = Deposits::where('deposit_id', $id)->first();
        $deposit['products'] = DB::table('deposit_products')->select(['item_title AS title', 'quantity', 'unit_price AS price'])
        ->where('deposit_id', $id)
        ->orderBy('product_type', 'ASC')
        ->get();
        return $deposit;
    }

    public static function get_deposit_products($id)
    {
        $products = DB::table('deposit_products')
        ->select(['*','item_title AS name', 'quantity', 'unit_price AS price'])
        ->where('deposit_id', $id)
        ->orderBy('product_type', 'ASC')
        ->get();
        return $products;
    }

    public static function get_all_pos_deposits($warehouse, $date = null, $only_amount = false){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00', strtotime('today'));
            $end = date('Y-m-d 23:59:00', strtotime('today'));
        }
        if($only_amount){
            return Deposits::join('pos_order_products AS pp', 'pp.item_type_id', 'deposits.deposit_id')
                ->join('pos_orders AS po', 'po.id', 'pp.order_id')
                ->where('pp.item_type', 'deposit')
                ->where('deposits.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('deposits.deposit_from', 'pos')
                ->sum('pp.sub_total');
        }else{
            $deposit = Deposits::join('pos_order_products AS pp', 'pp.item_type_id', 'deposits.deposit_id')
                ->join('pos_orders AS po', 'po.id', 'pp.order_id')
                ->where('pp.item_type', 'deposit')
                ->where('deposits.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('deposits.deposit_from', 'pos')
                ->get();
        }
        
        return $deposit;        
    }

    public static function get_all_pos_deposits_products($warehouse, $date = null){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00', strtotime('today'));
            $end = date('Y-m-d 23:59:00', strtotime('today'));
        }
        $deposit = Deposits::select(['dp.*', 'pp.order_id', 'pp.sub_total AS deposit_amount'])
            ->join('deposit_products AS dp', 'dp.deposit_id', 'deposits.deposit_id')
            ->join('pos_order_products AS pp', 'pp.item_type_id', 'deposits.deposit_id')
            ->join('pos_orders AS po', 'po.id', 'pp.order_id')
            ->where('pp.item_type', 'deposit')
            ->where('deposits.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('deposits.deposit_from', 'pos')
            ->get();

        return $deposit;        
    }

}
