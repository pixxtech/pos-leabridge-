<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use Session;

class StockDetails extends Model
{
    use HasFactory;
    protected $table = "stock_details";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'variation_id',
        'product_id',
        'product_code',
        'available_stock',
        'sold_stock',
        'warehouse',
        'product_condition',
        //'product_type',
    ];


    public static function update_stock($stock_details){
        $stock = StockDetails::where('product_id','=',$stock_details['product_id'])->where('variation_id','=',$stock_details['variation_id'])->where('warehouse','=',$stock_details['warehouse'])->first();
        if(!empty($stock)){
            $s['available_stock']   = $stock->available_stock + $stock_details['quantity'];
            $s['sold_stock']        = $stock->sold_stock;
            $s['warehouse']         = $stock_details['warehouse'];
            $q = StockDetails::where('product_id','=',$stock_details['product_id'])->where('variation_id','=',$stock_details['variation_id'])->where('warehouse','=',$stock_details['warehouse'])->update($s);
        }else{
            $s['product_id']        = $stock_details['product_id'];
            $s['variation_id']      = $stock_details['variation_id'];
            $s['available_stock']   = $stock_details['quantity'];
            $s['sold_stock']        = 0;
            $s['warehouse']         = $stock_details['warehouse'];
            $q = StockDetails::create($s);
        }
        if($q){
            return true;
        }else{
            return false;
        }
    }

    public static function delete_stock($old){
        $stock = StockDetails::where('product_id','=',$old['product_id'])->where('variation_id','=',$old['variation_id'])->where('warehouse','=',$old['warehouse'])->first();
        if(!empty($stock)){
            $s['available_stock']   = $stock->available_stock - $old['quantity'];
            $s['sold_stock']        = $stock->sold_stock;
            $s['warehouse']         = $old['warehouse'];
            $q = StockDetails::where('product_id','=',$old['product_id'])->where('variation_id','=',$old['variation_id'])->where('warehouse','=',$old['warehouse'])->update($s);
        }
        if($q){
            var_dump($q);
            var_dump($s);
            var_dump($stock);
            return true;
        }else{
            return false;
        }
    }

    public static function get_warehouse_product_stock_data($w, $total_count = false){
        $data_arr = [
            'p.product_name',
            'p.product_code',
            'p.product_image',
            'v.variation_name',
            'v.cost_price',
            'v.sale_price',
            'w.warehouse_name',
            'stock_details.available_stock',
            'stock_details.sold_stock',
        ];

        if($total_count){
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->where('p.product_type', '<>' , '1')
                ->orderByRaw('w.id ASC')
                ->sum('stock_details.available_stock');
        }else{
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->orderByRaw('w.id ASC')
                ->get();
        }

        return $stock;
    }


    public static function get_warehouse_product_stock_by_type($w, $type='all', $cond = 'all', $total_count = false){
        //Type can be Parts, Accessories
        $data_arr = [
            'p.product_name',
            'p.product_code',
            'p.product_image',
            'v.variation_name',
            'v.cost_price',
            'v.sale_price',
            'w.warehouse_name',
            'stock_details.available_stock',
            'stock_details.sold_stock',
        ];

        if($type == 'parts'){
            $t = '2';
        }elseif($type == 'accessories'){
            $t = '3';
        }

        if($cond == 'new'){
            $c = '1';
        }elseif($cond == 'old'){
            $c = '2';
        }

        if(empty($t) && empty($c)){
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->where('p.product_type', '<>' , '1')
                ->orderByRaw('w.id ASC')
                ->get();
        }elseif(empty($t) && !empty($c)){
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->where('p.product_type', '<>' , '1')
                ->where('p.product_condition', $c)
                ->orderByRaw('w.id ASC')
                ->get();
        }elseif(!empty($t) && empty($c)){
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->where('p.product_type', '<>' , '1')
                ->where('p.product_type', $t)
                ->orderByRaw('w.id ASC')
                ->get();
        }else{
            $stock = StockDetails::select($data_arr)
                ->join('product_variation AS v', 'v.variation_id', 'stock_details.variation_id')
                ->join('product AS p', 'p.id', 'v.product_id')
                ->join('warehouse AS w','w.id','stock_details.warehouse')
                ->where('stock_details.warehouse', $w)
                ->where('p.product_type', '<>' , '1')
                ->where('p.product_condition', $c)
                ->where('p.product_type', $t)
                ->orderByRaw('w.id ASC')
                ->get();
        }

        if($total_count){
            return $stock->sum('available_stock');
        }else{
            return $stock;
        }
    }


    public static function check_warehouse_stock_by_product_id($id, $w = null){
        if($w == null || $w == ''){
            $w = Session::get('warehouse');
        }
        $stock = StockDetails::select('available_stock')->where('warehouse','=', $w)->where('variation_id', $id)->first();
        if(!empty($stock)){
            return $stock['available_stock'];
        }else{
            return 0;
        }
    }

    public static function stock_purchased($arr){
        $suc = true;
        foreach($arr as $a){
            $stock = StockDetails::where('warehouse','=', $a['warehouse'])->where('product_id', $a['product_id'])->where('variation_id', $a['variation_id'])->first();
            if(empty($stock)){
                $data['available_stock'] = 0 - $a['quantity'];
                $data['sold_stock'] = 0 + $a['quantity'];
                $data['product_id'] = $a['product_id'];
                $data['variation_id'] = $a['variation_id'];
                $data['warehouse'] = $a['warehouse'];
                $query = StockDetails::create($data);
                if(!$query){
                    $suc = false;
                }
            }else{
                $data['available_stock'] = $stock->available_stock - $a['quantity'];
                $data['sold_stock'] = $stock->sold_stock + $a['quantity'];
                $query = StockDetails::where('warehouse','=', $a['warehouse'])->where('product_id', $a['product_id'])->where('variation_id', $a['variation_id'])->update($data);
            }

            if(!$query){
                $suc = false;
            }
        }
        return $suc;
    }

    public static function get_total_available_stock($w = null)
    {
        if ($w == null || empty($w)){
            $w = Session::get('warehouse');
        }
        $count = StockDetails::where('warehouse', $w)->sum('available_stock');
        return $count;
    }

    public static function get_total_sold_stock($w = null)   
    {
        if ($w == null || empty($w)){
            $w = Session::get('warehouse');
        }
        $count = StockDetails::where('warehouse', $w)->sum('sold_stock');
        return $count;
    }


    public static function get_product_warehouse_stock_data($v, $w){
        $data_arr = [
            'product.id AS p_id',
            'v.variation_id',
            'v.variation_name',
            'v.cost_price',
            'v.sale_price',
            'v.pos_code',
        ];
        $product = Product::select($data_arr)->join('product_variation AS v', 'v.product_id', 'product.id')->where('v.variation_id', $v)->first();
        if(!empty($product)){
            $product =  $product->toArray();
            $product['stock'] = StockDetails::join('warehouse AS w','w.id','stock_details.warehouse')->where('stock_details.variation_id', $v)->where('stock_details.warehouse', $w)->first();
            if(!empty($product['stock'])){
                $product['stock'] = $product['stock']->toArray();
            }
        }

        return $product;
    }

}

