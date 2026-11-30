<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PosOrders;
use App\Models\WorkshopProducts;
use Carbon\Carbon;

class PosOrderProducts extends Model
{
    use HasFactory;
    protected $table = "pos_order_products";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'item_type',
        'item_type_id',
        'is_general_title',
        'order_id',
        'product_id',
        'variation_id',
        'service_id',
        'gen_product_id',
        'is_general',
        'workshop_job_id',
        'quantity',
        'net_unit_price',
        'discount',
        'tax_rate',
        'tax',
        'sub_total',
        'product_type',
        'product_condition',
        'product_sale_note',
    ];


    public static function get_total_new_bikes_sold($warehouse, $date = null, $only_quantity = false){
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

        // return cache()->remember("get_total_new_bikes_sold".$warehouse."_".$start.$end."_".$only_quantity, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $only_quantity){
            
        $new_p_bike_sold = PosOrderProducts::select(["p.product_name AS bike_name", "pos_order_products.*", "pc.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")
            ->join('product AS p', 'p.id', 'pos_order_products.product_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_products.product_type', '1')
            ->where('pos_order_products.product_condition', '1')
            ->where('po.is_partially_paid', '0')
            ->get();
        $new_g_bike_sold = PosOrderProducts::select(["gp.general_product_name AS bike_name", "pos_order_products.*", "pc.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")
            ->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_products.product_type', '1')
            ->where('pos_order_products.product_condition', '1')
            ->where('po.is_partially_paid', '0')
            ->get();

        if(!empty($new_p_bike_sold)){
            $new_p_bikes = $new_p_bike_sold->toArray();
        }else{
            $new_p_bikes = array();
        }
        if(!empty($new_g_bike_sold)){
            $new_g_bikes = $new_g_bike_sold->toArray();
        }else{
            $new_g_bikes = array();
        }
        if($only_quantity){
            return ($new_p_bike_sold->sum('quantity') + $new_g_bike_sold->sum('quantity'));
        }else{
            return array_merge($new_p_bikes,$new_g_bikes);
        }
        // });
    }


    public static function get_total_old_bikes_sold($warehouse, $date = null, $only_quantity = false){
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
        
        // return cache()->remember("get_total_new_bikes_sold".$warehouse."_".$start.$end."_".$only_quantity, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $only_quantity){
        $old_p_bike_sold = PosOrderProducts::select(["p.product_name AS bike_name", "pos_order_products.*", "pc.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")
            ->join('product AS p', 'p.id', 'pos_order_products.product_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_products.product_type', '1')
            ->where('pos_order_products.product_condition', '2')
            ->where('po.is_partially_paid', '0')
            ->get();        
        $old_g_bike_sold = PosOrderProducts::select(["gp.general_product_name AS bike_name", "pos_order_products.*", "pc.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")
            ->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_products.product_type', '1')
            ->where('pos_order_products.product_condition', '2')
            ->where('po.is_partially_paid', '0')
            ->get();
        $part_ex_bike_sold = PosOrderProducts::select([ "pos_order_products.product_sale_note AS bike_name", "pos_order_products.*", "part.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('pos_part_ex AS part', 'part.part_ex_id', 'pos_order_products.part_ex_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('part.is_bike', '1')
            ->where('po.is_partially_paid', '0')
            ->get();
        $cash_bike_sold = PosOrderProducts::select([ "pos_order_products.product_sale_note AS bike_name", "pos_order_products.*", "cash.*", "po.*"])
            ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->join('pos_cash_purchases AS cash', 'cash.cash_purchase_id', 'pos_order_products.cash_purchase_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('cash.is_bike', '1')
            ->where('po.is_partially_paid', '0')
            ->get();


        if(!empty($old_p_bike_sold)){
            $old_p_bikes = $old_p_bike_sold->toArray();
        }else{
            $old_p_bikes = array();
        }
        if(!empty($old_g_bike_sold)){
            $old_g_bikes = $old_g_bike_sold->toArray();
        }else{
            $old_g_bikes = array();
        }

        if(!empty($part_ex_bike_sold)){
            $part_ex_bikes = $part_ex_bike_sold->toArray();
        }else{
            $part_ex_bikes = array();
        }
        if(!empty($cash_bike_sold)){
            $cash_bikes = $cash_bike_sold->toArray();
        }else{
            $cash_bikes = array();
        }

        


        if($only_quantity){
            return ($old_p_bike_sold->sum('quantity') + $old_g_bike_sold->sum('quantity') + $part_ex_bike_sold->sum('quantity') + $cash_bike_sold->sum('quantity'));
        }else{
            return array_merge($old_p_bikes,$old_g_bikes,$part_ex_bikes,$cash_bikes);
        }
        // });
    }


    public static function get_sales_by_product_type($warehouse, $date = null, $type='all', $condition='new', $only_amount = false, $count = false){ //type can be parts, accessories, gear, bikes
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
        $t = 0;
        $c = 0;
        if($type == 'bikes'){
            $t = 1;
        }elseif($type == 'parts'){
            $t = 2;
        }elseif($type == 'accessories'){
            $t = 3;
        }elseif($type == 'gears'){
            $t = 4;
        }

        if($condition == 'new'){
            $c = 1;
        }elseif($condition == 'old'){
            $c = 2;
        }
        
        // return cache()->remember("get_sales_by_product_type".$warehouse."_".$start.$end."_".$t."_".$c."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $t, $c, $only_amount){
        $products = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('pos_order_products.product_type', $t)
                    ->where('pos_order_products.product_condition', $c)
                    // ->where('po.is_partially_paid', '0')
                    ->get();
        if($only_amount){
            return $products->sum('sub_total');
        }
        if($count){
            return $products->sum('quantity');
        }
        
        return $products;
        // });
    }


    public static function get_bike_sales($warehouse, $date = null, $condition = 'new'){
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
            return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('pos_order_products.product_type', '1')
                ->where('pos_order_products.product_condition', '1')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');
        }elseif($condition == 'old'){
            $old = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('pos_order_products.product_type', '1')
                ->where('pos_order_products.product_condition', '2')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');
            $cash_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('pos_order_products.cash_purchase_id', '<>' ,'0')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');
            
            $part_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('pos_order_products.part_ex_id', '<>' ,'0')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');

            return ($old + $cash_sold_amount + $part_sold_amount);
        }   
    }


    public static function get_sales_by_product_variation_id($product = null, $warehouse = null, $date = null){ 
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

        $direct_sales = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_products.variation_id', $product)
            ->get();

        if($direct_sales){
            $ds = $direct_sales->toArray();
        }

        $service_sales = WorkshopProducts::join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')
            ->where('wj.warehouse', $warehouse)
            ->whereBetween('wj.created_at', [$start, $end])
            ->where('pos_workshop_products.variation_id', $product)
            ->get();
        if($service_sales){
            $ss = $service_sales->toArray();
        }

        if(!empty($ds) && !empty($ss)){
            return array_merge($ds, $ss);    
        }elseif(empty($ds) && !empty($ss)){
            return $ss;
        }elseif(!empty($ds) && empty($ss)){
            return $ds;
        }else{
            return array();
        }
        
    }
}
