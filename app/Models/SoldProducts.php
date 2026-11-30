<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoldProducts extends Model
{
    use HasFactory;
    protected $table = "sold_products";

    protected $fillable = [
        'item_type',
        'item_type_id',
        'sold_by',
        'sold_by_id',
        'unit_price',
        'quantity',
        'item_title',
        'sold_date',
        'warehouse',
        'product_type',
        'product_condition',
    ];


    public static function get_product_sold_till_date($type, $type_id, $warehouse = null, $date = null)
    {
        $till = date('Y-m-d 23:59:00', strtotime($date));

        $sold = SoldProducts::where('warehouse', $warehouse)
        ->where('item_type', $type)
        ->where('item_type_id', $type_id)
        ->where('created_at', '<', $till)
        ->get();
        return $sold;
    }

    public static function get_product_sold_stock($type, $type_id, $warehouse = null, $date = null)
    {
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

        $sold = SoldProducts::where('warehouse', $warehouse)
        ->where('item_type', $type)
        ->where('item_type_id', $type_id)
        ->whereBetween('sold_date', [$start, $end])
        ->get();
        return $sold;
    }

    public static function get_sold_products_by_type($warehouse, $date = null, $type='1', $condition = 'new', $only_amount = false, $count = false){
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

        if($condition == 'new'){
            $condition = 1;
        }elseif($condition == 'old'){
            $condition = 2;
        }else{
            return array();
        }
        $products = SoldProducts::selectRaw('item_title AS name, unit_price, quantity, unit_price*quantity AS total, sold_date, sold_by')
        ->where('sold_by', 'pos')
        ->where('warehouse', $warehouse)
        ->where('product_type', $type)
        ->where('product_condition', $condition)
        ->whereBetween('sold_date', [$start, $end])
        ->get();

        if($only_amount){
            return $products->sum('total');
        }
        
        if($count){
            return $products->sum('quantity');
        }
        
        return $products;

    }

}