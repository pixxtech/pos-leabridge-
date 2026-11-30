<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Stock;
use Session;
class StockOrder extends Model
{
    use HasFactory;
    protected $table = "stock_order";
    protected $fillable = [
        'id',
        'ref_num',
        'order_date',
        'stock_order_no',
        'stock_invoice_no',
        'supplier_id',
        'order_document',
        'total_items',
        'sub_total',
        'total_tax',
        'total_discount',
        'grand_total',
        'warehouse',
    ];

    public static function next_ref_num(){
        $ref = StockOrder::latest('ref_num')->first();
        if(!empty($ref['ref_num'])){
            return $ref['ref_num'] + 1;
        }else{
            return '1000';
        }
    }

    public static function get_stock_data(){
        $is_admin = Roles::is_admin(Session::get('role'));
        if($is_admin){ 
            $stock = Warehouse::select(['*', 'stock_order.id AS stock_id'])->join('stock_order', 'stock_order.warehouse', 'warehouse.id' )->join('suppliers', 'suppliers.id', 'stock_order.supplier_id')->get();   
        }else{
            $stock = Warehouse::select(['*', 'stock_order.id AS stock_id'])->join('stock_order', 'stock_order.warehouse', 'warehouse.id' )->join('suppliers', 'suppliers.id', 'stock_order.supplier_id')->where('stock_order.warehouse', '=', Session::get('warehouse'))->orderByRaw('warehouse.id ASC')->get();
        }
        if($stock){
            return $stock;
        }else{
            return false;
        }
    }

    public static function get_stock_order_data($id){
        $stock = StockOrder::select(['w.*', 's.*', 'stock_order.*', 'stock_order.id AS stock_id'])->join('warehouse AS w', 'w.id', 'stock_order.warehouse')->join('suppliers as s', 's.id', 'stock_order.supplier_id')->where('stock_order.id', $id)->first();
        if($stock){
            $all_stock = $stock->toArray();
        }else{
            return false;
        }
        if(!empty($all_stock)){
            $all_stock['stock_data'] = Stock::select(['v.*', 'p.id as p_id', 'p.prefered_code', 'p.product_name', 'product_stock.*'])->join('product_variation AS v', 'v.variation_id', 'product_stock.variation_id')->join('product AS p', 'p.id', 'v.product_id')->where('product_stock.ref_num', $all_stock['ref_num'])->get()->toArray();
            return $all_stock;
        }else{
            return false;
        }
    }

    public static function get_stock_order_all_data($id){
        $stock = StockOrder::select(['w.*', 's.*', 'stock_order.*', 'stock_order.id AS stock_id'])->join('warehouse AS w', 'w.id', 'stock_order.warehouse')->join('suppliers as s', 's.id', 'stock_order.supplier_id')->where('stock_order.id', $id)->first();
        if($stock){
            $all_stock = $stock->toArray();
        }else{
            return false;
        }
        if(!empty($all_stock)){
            $all_stock['stock_data'] = Stock::select(['v.*', 'p.id as p_id', 'p.prefered_code', 'p.product_name', 'product_stock.*', 'product_stock.id AS product_stock_id'])->join('product_variation AS v', 'v.variation_id', 'product_stock.variation_id')->join('product AS p', 'p.id', 'v.product_id')->where('product_stock.ref_num', $all_stock['ref_num'])->get()->toArray();
            return $all_stock;
        }else{
            return false;
        }
    }

}
