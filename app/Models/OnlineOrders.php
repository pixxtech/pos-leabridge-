<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OnlineOrderProducts;

class OnlineOrders extends Model
{
    use HasFactory;
    protected $table ="online_orders";
    protected $fillable = [
        'id',
        'invoice_no',
        'total_amount',
        'total_tax',
        'total_discount',
        'customer_id',
        'payment_method',
        'order_status',
    ];

    public static function get_invoice_no(){
        $in = OnlineOrders::latest('invoice_no')->first();
        if(!empty($in['invoice_no'])){
            return $in['invoice_no'] + 1;
        }else{
            return '1000';
        }
    }

    public static function get_order_no(){
        $id = OnlineOrders::latest('id')->first();
        return $id['id'];

    }

    public static function all_orders($warehouse, $type, $all_warehouse = false, $all_type = false)
    {
        if($all_warehouse == true && $all_type == true){
            return OnlineOrders::select(['c.customer_name' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->get();
        }elseif($all_warehouse == true && $all_type == false){
            return OnlineOrders::select(['c.customer_name' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->get();
        }elseif($all_warehouse == false && $all_type == true){
            return OnlineOrders::select(['c.customer_name' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->where('w.id', $warehouse)->get();
        }else{
            return OnlineOrders::select(['c.customer_name' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->where('w.id', $warehouse)->get();
        }
    }

    public static function get_order_details($id, $w = 0, $is_admin = false)
    {
        if($is_admin){
            $data = OnlineOrders::select(['c.*' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->where('online_orders.id', $id)->first()->toArray();
        }elseif($w != 0){
            $data = OnlineOrders::select(['c.*' ,'w.*', 'online_orders.*', 'online_orders.id as order_id'])->join('customer AS c', 'c.id', 'online_orders.customer_id')->join('warehouse as w', 'w.id', 'online_orders.warehouse')->where('online_orders.id', $id)->where('w.id', $w)->first()->toArray();
        }
        if(!empty($data)){
            $data['order_products'] = OnlineOrderProducts::join('product_variation AS v', 'online_order_products.variation_id', 'v.variation_id')->join('product AS p','online_order_products.product_id', 'p.id')->where('online_order_products.order_id', $data['order_id'])->get()->toArray();
        }
        if(!empty($data)){
            return $data;
        }else{
            return false;
        }
    }


}
