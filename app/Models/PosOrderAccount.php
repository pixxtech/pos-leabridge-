<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PosOrders;
use App\Models\PosOrderProducts;
use Carbon\Carbon;

class PosOrderAccount extends Model
{
    use HasFactory;
    protected $table = "pos_order_account";
    public $timestamps = false;
    protected $fillable = [
        'order_id',
        'ref_no',
        'customer_id',
        'biller_id',
        'amount',
        'entry_type',
        'card_type',
        'is_negative',
        'entry_comments',
    ];



    public static function split_transaction_by_order_id($order_id = 0){
        if((boolean) $order_id == false){
            return array();
        }

        $splits = PosOrderAccount::where('order_id', $order_id)->get();
        if(!empty($splits)){
            return $splits->toArray();
        }else{
            return array();
        }
    }

    public static function split_transactions_into_methods($order_id = 0){
        if((boolean) $order_id == false){
            return array();
        }

        $methods = [];
        $splits = PosOrderAccount::where('order_id', $order_id)->get();
        foreach ($splits as $s){
            $type = $s->entry_type;
            if(str_contains($type, "Card")){
                $type = "Card";
            }
            if(str_contains($type, "Deposit")){
                $type = "Bank";
            }
            $methods[$type] =  $s->amount;
        }
        return $methods;
    }


    public static function get_all_bank_deposits($warehouse, $date = null, $only_amount = false){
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

        $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('pos_order_account.entry_type', 'Deposit')
            ->where('po.is_sale', '1')
            ->get();

        if($only_amount){
            return $sale->sum('amount');
        }else{
            return $sale;
        }
    }

    public static function get_all_refunds($warehouse, $date = null, $type='cash', $only_amount = false){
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

        // return cache()->remember("get_all_refunds".$warehouse."_".$start.$end."_".$type."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $type, $only_amount){
        if($type == 'card'){
            $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                ->join('pos_order_products AS pp', 'pp.order_id', 'po.id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('po.is_sale', '0')
                ->where('pos_order_account.is_negative', '1')
                ->where('po.payment_method', 'Card Refund')
                ->get();
        }else{
            $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                ->join('pos_order_products AS pp', 'pp.order_id', 'po.id')
                ->where('po.warehouse', $warehouse)
                ->whereBetween('po.created_at', [$start, $end])
                ->where('po.is_sale', '0')
                ->where('pos_order_account.is_negative', '1')
                ->where('po.payment_method', 'Cash Refund')
                ->get();
        }
        if($only_amount){
            return $sale->sum('amount');
        }else{
            return $sale;
        }
        // });
    }


    public static function get_all_cash_purchase($warehouse, $date = null, $type = 'all', $only_amount = false){ //Type can be Cash, Card, All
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
        if(empty($type)){
            $type = 'all';
        }

        // return cache()->remember("get_all_cash_purchase".$warehouse."_".$start.$end."_".$type."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $type, $only_amount){
            if($type == 'cash'){
                $cash = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->join('pos_cash_purchases AS pp', 'pp.cash_purchase_id', 'po.cash_purchase_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('po.payment_method', 'Cash Purchase')
                    ->where('po.is_sale', '0')
                    ->where('pos_order_account.is_negative', '1')
                    ->where('pos_order_account.entry_type', 'Cash')
                    ->get();
            }elseif($type == 'card'){
                $cash = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->join('pos_cash_purchases AS pp', 'pp.cash_purchase_id', 'po.cash_purchase_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('po.payment_method', 'Cash Purchase')
                    ->where('po.is_sale', '0')
                    ->where('pos_order_account.entry_type', 'Card')
                    ->where('pos_order_account.is_negative', '1')
                    ->get();
            }else{
                $cash = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->join('pos_cash_purchases AS pp', 'pp.cash_purchase_id', 'po.cash_purchase_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('po.payment_method', 'Cash Purchase')
                    ->where('po.is_sale', '0')
                    ->where('pos_order_account.is_negative', '1')
                    ->get();
            }

            if($only_amount){
                return $cash->sum('amount');
            }else{
                return $cash;
            }
        // });
    }

    public static function get_all_sales_by_payment_type($warehouse, $date = null, $type = 'cash', $only_amount = false, $is_negative = 0){ //Type can be Cash, Card, part-ex, etc.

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
        if(empty($type)){
            $type = 'all';
        }
        $d = explode(':', $type);
        if(sizeof($d) > 1){
            $card_type = $d[1];
        }else{
            $card_type = null;
        }

        // return cache()->remember("get_all_sales_by_payment_type_".$warehouse."_".$start.$end."_".$type."_".$card_type."_".$only_amount."_".$is_negative, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $type, $card_type, $only_amount, $is_negative){
            if($warehouse == '0'){
                if(!empty($card_type) && $card_type !=  null){
                    $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                        ->whereBetween('po.created_at', [$start, $end])
                        ->where('pos_order_account.entry_type', 'card')
                        ->where('pos_order_account.card_type', $card_type)
                        ->where('po.is_sale', '1')
                        ->where('pos_order_account.is_negative', $is_negative)
                        ->get();
                }else{
                    $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                        ->whereBetween('po.created_at', [$start, $end])
                        ->where('pos_order_account.entry_type', $type)
                        ->where('po.is_sale', '1')
                        ->where('pos_order_account.is_negative', $is_negative)
                        ->get();
                }

            }else{
                if(!empty($card_type) && $card_type !=  null){
                    $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                        ->where('po.warehouse', $warehouse)
                        ->whereBetween('po.created_at', [$start, $end])
                        ->where('pos_order_account.entry_type', 'card')
                        ->where('pos_order_account.card_type', $card_type)
                        ->where('po.is_sale', '1')
                        ->where('pos_order_account.is_negative', $is_negative)
                        ->get();
                }else{
                    $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                        ->where('po.warehouse', $warehouse)
                        ->whereBetween('po.created_at', [$start, $end])
                        ->where('pos_order_account.entry_type', $type)
                        ->where('po.is_sale', '1')
                        ->where('pos_order_account.is_negative', $is_negative)
                        ->get();

                    }

            }
            if($only_amount){
                return $sale->sum('amount');
            }else{
                return $sale;
            }
        // });

    }


    public static function get_all_negative_sales_by_payment_type($warehouse, $date = null, $type = 'cash', $only_amount = false){ //Type can be Cash, Card, part-ex, etc.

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
        if(empty($type)){
            $type = 'all';
        }
        $d = explode(':', $type);
        if(sizeof($d) > 1){
            $card_type = $d[1];
        }else{
            $card_type = null;
        }
        if($warehouse == '0'){
            if(!empty($card_type) && $card_type !=  null){
                $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('pos_order_account.entry_type', 'card')
                    ->where('pos_order_account.card_type', $card_type)
                    ->where('pos_order_account.is_negative', '1')
                    ->get();
            }else{
                $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('pos_order_account.entry_type', $type)
                    ->where('pos_order_account.is_negative', '1')
                    ->get();
            }

        }else{
            if(!empty($card_type) && $card_type !=  null){
                $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('pos_order_account.entry_type', 'card')
                    ->where('pos_order_account.card_type', $card_type)
                    ->where('pos_order_account.is_negative', '1')
                    ->get();
            }else{
                $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('pos_order_account.entry_type', $type)
                    ->where('pos_order_account.is_negative', '1')
                    ->get();

                }

        }
        if($only_amount){
            return $sale->sum('amount');
        }else{
            return $sale;
        }

    }

    // public static function get_all_paypal_sales($warehouse, $date = null, $only_amount = false){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     $sales = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_account.entry_type', 'Paypal')
    //         ->where('po.is_sale', '1')
    //         ->where('pos_order_account.is_negative', '0')
    //         ->get();

    //     if($only_amount){
    //         return $sales->sum('amount');
    //     }else{
    //         return $sales;
    //     }
    // }







    public static function get_cash_withdraws($warehouse, $date = null, $only_amount = false){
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
        // return cache()->remember("get_cash_withdraws".$warehouse."_".$start.$end."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $only_amount){

        $withdraw = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
            ->join('pos_order_products AS pp', 'pp.order_id', 'po.id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('po.payment_method', 'Cash Withdraw')
            ->where('pos_order_account.entry_type', 'Cash')
            ->where('pos_order_account.is_negative', '1')
            ->where('po.is_sale', '0')
            ->get();

        if($only_amount){
            return $withdraw->sum('amount');
        }else{
            return $withdraw;
        }
        // });
    }

    public static function get_workshop_method_sales($warehouse, $date = null, $only_amount = false){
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
        // return cache()->remember("get_cash_withdraws".$warehouse."_".$start.$end."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $only_amount){

        $sale = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('po.payment_method', 'Workshop')
            ->where('po.is_sale', '0')
            ->get();

        if($only_amount){
            return $sale->sum('amount');
        }else{
            return $sale->toArray();
        }
        // });
    }

    public static function get_withdraws($warehouse, $date = null, $type = ["Cash"]){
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

        $withdraw = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
            ->join('pos_order_products AS pp', 'pp.order_id', 'po.id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('po.payment_method', 'Cash Withdraw')
            ->whereIn('pos_order_account.entry_type', $types)
            ->where('pos_order_account.is_negative', '1')
            ->where('po.is_sale', '0')
            ->get();

        if($only_amount){
            return $withdraw->sum('amount');
        }else{
            return $withdraw;
        }
    }

    public static function get_service_total_sale($warehouse, $date = null){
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

        return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
            ->where('po.warehouse', $warehouse)
            ->whereBetween('po.created_at', [$start, $end])
            ->where('po.workshop_job', '1')
            ->where('pos_order_products.workshop_job_id', '<>', '0')
            ->sum('pos_order_products.sub_total');
    }
    public static function get_bike_sales_amount($warehouse, $date = null, $condition = 'new'){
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

        // return cache()->remember("get_bike_sales_amount".$warehouse."_".$start.$end."_".$condition, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $date, $condition){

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
                ->whereDate('po.created_at', $date)
                ->where('pos_order_products.product_type', '1')
                ->where('pos_order_products.product_condition', '2')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');
            $cash_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereDate('po.created_at', $date)
                ->where('pos_order_products.cash_purchase_id', '<>' ,'0')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');

            $part_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                ->where('po.warehouse', $warehouse)
                ->whereDate('po.created_at', $date)
                ->where('pos_order_products.part_ex_id', '<>' ,'0')
                ->where('po.is_partially_paid', '0')
                ->sum('pos_order_products.sub_total');

            return ($old + $cash_sold_amount + $part_sold_amount);
        }
        // });
    }


    // public static function get_new_parts_total_sale($warehouse, $date = null, $type='all', $only_amount = false){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '2')
    //         ->where('pos_order_products.product_condition', '1')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_old_parts_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '2')
    //         ->where('pos_order_products.product_condition', '2')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_new_bikes_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '1')
    //         ->where('pos_order_products.product_condition', '1')
    //         ->where('po.is_partially_paid', '0')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_old_bikes_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     $old = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '1')
    //         ->where('pos_order_products.product_condition', '2')
    //         ->where('po.is_partially_paid', '0')
    //         ->sum('pos_order_products.sub_total');
    //     $cash_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.cash_purchase_id', '<>' ,'0')
    //         ->where('po.is_partially_paid', '0')
    //         ->sum('pos_order_products.sub_total');

    //     $part_sold_amount = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.part_ex_id', '<>' ,'0')
    //         ->where('po.is_partially_paid', '0')
    //         ->sum('pos_order_products.sub_total');

    //     return ($old + $cash_sold_amount + $part_sold_amount);
    // }

    public static function get_bikes_total_deposits($warehouse, $date = null){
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

        // return cache()->remember("get_bikes_total_deposits".$warehouse."_".$start.$end, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end){

            $partial_orders = PosOrders::where('warehouse', $warehouse)
            ->whereBetween('created_at', [$start, $end])
            ->where('is_partially_paid', '1')
            ->get()
            ->toArray();

            $data['new_bikes'] = 0;
            $data['old_bikes'] = 0;
            $data['combine_bikes'] = 0;

            foreach ($partial_orders as $k => $par) {
                $new = PosOrderProducts::where('product_type', '1')
                ->where('product_condition', '1')
                ->where('order_id', $par['id'])
                ->get()
                ->toArray();

                $other_parts = PosOrderProducts::where('product_type', '<>' ,'1')
                ->where('order_id', $par['id'])
                ->sum('pos_order_products.sub_total');

                $old = PosOrderProducts::where('product_type', '1')
                ->where('product_condition', '2')
                ->where('order_id', $par['id'])
                ->get()
                ->toArray();

                if(!empty($new) && empty($old)){
                    $data['new_bikes'] += ($par['paid_amount'] - $other_parts);
                }elseif(empty($new) && !empty($old)){
                    $data['old_bikes'] += ($par['paid_amount'] - $other_parts);
                }elseif(!empty($new) && !empty($old)){
                    $data['combine_bikes'] += ($par['paid_amount'] - $other_parts);
                }
            }
            return $data;
        // });
    }

    // public static function get_new_accessories_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '3')
    //         ->where('pos_order_products.product_condition', '1')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_old_accessories_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '3')
    //         ->where('pos_order_products.product_condition', '2')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_new_gears_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '4')
    //         ->where('pos_order_products.product_condition', '1')
    //         ->sum('pos_order_products.sub_total');
    // }

    // public static function get_old_gears_total_sale($warehouse, $date = null){
    //     if(!empty($date)){
    //         $date = date('Y-m-d', strtotime($date));
    //     }else{
    //         $date = date('Y-m-d', strtotime('today'));
    //     }

    //     return PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
    //         ->where('po.warehouse', $warehouse)
    //         ->whereDate('po.created_at', $date)
    //         ->where('pos_order_products.product_type', '4')
    //         ->where('pos_order_products.product_condition', '2')
    //         ->sum('pos_order_products.sub_total');
    // }






}
