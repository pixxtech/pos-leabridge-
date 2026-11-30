<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Roles;
use App\Models\Warehouse;
use Session;


class Stock extends Model
{
    use HasFactory;

    protected $table = "product_stock";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'product_code',
        'variation_id',
        'product_id',
        'quantity',
        'product_condition',
        'product_type',
        'quantity',
        'unit_price',
        'tax_paid',
        'total_bill',
        'description',
        'ref_num',
        'supplier_id',
        'warehouse',
    ];

    public static function get_total_available_stock($warehouse = null)
    {
        if($warehouse == null || $warehouse == '0' || empty($warehouse)){
            $warehouse = Session::get('warehouse');
        }
        $count = StockDetails::where('warehouse', $warehouse)->sum('available_stock');
        return $count;
    }

    public static function get_total_sold_stock($warehouse = null)
    {
        if($warehouse == null || $warehouse == '0' || empty($warehouse)){
            $warehouse = Session::get('warehouse');
        }
        $count = StockDetails::where('warehouse', $warehouse)->sum('sold_stock');
        return $count;
    }
   
    public static function get_product_stock_order_data($product = null, $warehouse = 0, $date=null, $only_total = false)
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

        $order = Stock::join('stock_order AS so', 'so.ref_num', 'product_stock.ref_num')
        ->where('product_stock.variation_id', $product)
        ->where('product_stock.warehouse', $warehouse)
        ->whereBetween('so.order_date', [$start, $end])
        ->get()->toArray();
        return $order;
    }

    public static function get_available_stock_by_type($warehouse = null, $type = null, $condition = 'new', $only_count = false)
    {
        switch ($condition) {
            case 'new':
                $c = 1;
                break;
            case 'old':
                $c = 2;
                break;
            
            default:
                $c = null;
                break;
        }
        switch ($type) {
            case 'parts':
                $t = 2;
                break;
            case 'accessories':
                $t = 3;
                break;
            case 'gears':
                $t = 4;
                break;
            
            default:
                $t = null;
                break;
        }
        if($only_count){
            if($c == null){
                return StockDetails::where('stock_details.warehouse', $warehouse)
                ->join('product_variartion AS pv', 'pv.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'stock_details.product_id')
                ->where('p.product_type', $t)
                ->where('p.product_condition', $c)
                ->sum('stock_details.available_stock');    
            }else{
                return StockDetails::where('stock_details.warehouse', $warehouse)
                ->join('product_variartion AS pv', 'pv.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'stock_details.product_id')
                ->where('p.product_type', $t)
                ->sum('stock_details.available_stock');    
            }
            
        }else{
            if($c == null){
                $count = StockDetails::where('stock_details.warehouse', $warehouse)
                ->join('product_variartion AS pv', 'pv.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'stock_details.product_id')
                ->where('p.product_type', $t)
                ->where('p.product_condition', $c)
                ->get();
            }else{
                $count = StockDetails::where('stock_details.warehouse', $warehouse)
                ->join('product_variartion AS pv', 'pv.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'stock_details.product_id')
                ->where('p.product_type', $t)
                ->get();
            }
            return $count;
        }
        
    }

    public static function get_product_added_stock_till_date($product, $warehouse = null, $date = null)
    {
        $till = date('Y-m-d 23:59:00', strtotime($date));

        $stock = Stock::where('warehouse', $warehouse)
        ->where('variation_id', $product)
        ->where('created_at', '<', $till)
        ->get();
        return $stock;
    }
    
    public static function get_product_added_stock($product, $warehouse = null, $date = null)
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

        $stock = Stock::join('stock_order AS so', 'so.ref_num', 'product_stock.ref_num')
        ->where('product_stock.warehouse', $warehouse)
        ->where('product_stock.variation_id', $product)
        ->whereBetween('so.order_date', [$start, $end])
        ->get();
        return $stock;
    }

    public static function get_product_current_stock($product, $warehouse = null)
    {
        if($warehouse == null || $warehouse == '0' || empty($warehouse)){
            $warehouse = Session::get('warehouse');
        }
        $count = StockDetails::where('warehouse', $warehouse)->where('variation_id',$product)->sum('available_stock');
        return $count;
    }

    public static function get_stock_count_by_category($cat, $warehouse = null)
    {
        $stock = StockDetails::join('product AS p', 'p.id', 'stock_details.product_id')
        ->where('stock_details.warehouse', $warehouse)
        ->where('p.category', $cat)
        ->sum('available_stock');
        return $stock;
    }

    public static function get_stock_products_by_category($cat, $warehouse = null)
    {
        if($warehouse == null || $warehouse == '0'){
            $stock = StockDetails::join('product AS p', 'p.id', 'stock_details.product_id')
            ->join('product_variation AS pv', 'pv.variation_id', 'stock_details.variation_id')
            ->join('warehouse AS w', 'w.id', 'stock_details.warehouse')
            ->where('p.category', $cat)
            ->orderby('warehouse_name', 'ASC')
            ->get();
        }else{
            $stock = StockDetails::join('product AS p', 'p.id', 'stock_details.product_id')
            ->join('product_variation AS pv', 'pv.variation_id', 'stock_details.variation_id')
            ->join('warehouse AS w', 'w.id', 'stock_details.warehouse')
            ->where('stock_details.warehouse', $warehouse)
            ->where('p.category', $cat)
            ->get();
        }
        
        return $stock;
    }

    public static function get_stock_products($warehouse = null)
    {
        if($warehouse == null || $warehouse == '0'){
            $stock = StockDetails::join('product AS p', 'p.id', 'stock_details.product_id')
            ->join('product_variation AS pv', 'pv.variation_id', 'stock_details.variation_id')
            ->join('warehouse AS w', 'w.id', 'stock_details.warehouse')
            ->join('product_categories AS pc', 'pc.category_id', 'p.category')
            ->orderby('warehouse_name', 'ASC')
            ->get();
        }else{
            $stock = StockDetails::join('product AS p', 'p.id', 'stock_details.product_id')
            ->join('product_variation AS pv', 'pv.variation_id', 'stock_details.variation_id')
            ->join('warehouse AS w', 'w.id', 'stock_details.warehouse')
            ->join('product_categories AS pc', 'pc.category_id', 'p.category')
            ->where('stock_details.warehouse', $warehouse)
            ->orderby('pc.category_name', 'ASC')
            ->get();
        }
        
        return $stock;
    }

}
