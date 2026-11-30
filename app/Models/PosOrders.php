<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\PosOrders;
use App\Models\PosOrderProducts;
use App\Models\Product;
use App\Models\PosCustomers;
use App\Models\Workshop;
use App\Models\WorkshopProducts;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PosOrders extends Model
{
    use HasFactory;
    protected $table = "pos_orders";
    protected $fillable = [
        'order_against',
        'order_against_id',
        'invoice_no',
        'ref_no',
        'is_sale',
        'total_amount',
        'total_discount',
        'order_shipping',
        'order_tax',
        'order_discount',
        'customer_id',
        'payment_method',
        'order_status',
        'biller_id',
        'warehouse',
        'total_items',
        'total_quantity',
        'grand_total',
        'order_tax_rate',
        'paid_amount',
        'received_amount',
        'change_amount',
        'sale_note',
        'invoice_generated',
        'workshop_job',
        'workshop_job_id',
        'is_cash_purchase',
        'cash_purchase_id',
        'is_part_ex',
        'part_ex_id',
        'amount_split',
        'is_partially_paid',
        'is_order_completed',
        'order_completed_date',
        'previously_completed_order_id',
        'newly_completed_order_id',
        'created_at',
    ];

    // public static function get_pos_ref_invoice($w, $type =''){
    //     $d = PosOrders::select('invoice_no')->where('warehouse', $w)->latest('invoice_no')->first();
    //     if(!empty($d)){
    //         $data['invoice_no'] = $d['invoice_no'] + 1;
    //     }else{
    //         $data['invoice_no'] = 1;
    //     }

    //     $r = PosOrders::select('id')->latest('id')->first();
    //     if(!empty($r)){
    //         $data['ref_no'] = 'pos-'.$w.'-'.($r['id'] + 1);
    //     }else{
    //         $data['ref_no'] = 'pos-'.$w.'-1';
    //     }

    //     return $data;
    // }

    public static function get_pos_ref_invoice($w, $type){
        if($type == 'Cash'){
            $code = 'INV-C';
        }elseif(strpos($type, ':') !== false){//card
            $code = 'INV-C3';
        }elseif($type == 'Cash Refund'){
            $code = 'INV-CR';
        }elseif($type == 'Card Refund'){
            $code = 'INV-C3R';
        }elseif($type == 'Cash Purchase'){
            $code = 'INV-CP';
        }elseif($type == 'Card Purchase'){
            $code = 'INV-C3P';
        }elseif($type == 'Split'){
            $code = 'INV-M';
        }elseif($type == 'Paypal'){
            $code = 'INV-P';
        }elseif($type == 'Workshop'){
            $code = 'INV-W';
        }else{
            $code = 'INV-G';
        }
        $d = PosOrders::select('invoice_no')
        ->where('warehouse', $w)
        ->where('payment_method', $type)
        ->latest('id')
        ->first();
        if(!empty($d)){
            // $num = filter_var($d['invoice_no'], FILTER_SANITIZE_NUMBER_INT);
            // $num = (int) preg_replace('/[^0-9.]+/', '', $d['invoice_no']);
            $num = explode('-', $d['invoice_no']);
            $data['invoice_no'] = $code.'-'.(end($num) + 1);
        }else{
            $data['invoice_no'] = $code.'-1';
        }

        $r = PosOrders::select('id')->latest('id')->first();
        if(!empty($r)){
            $data['ref_no'] = 'pos-'.$w.'-'.($r['id'] + 1);
        }else{
            $data['ref_no'] = 'pos-'.$w.'-1';
        }

        return $data;
    }

    public static function get_order_id($ref){
        $d = PosOrders::select('id')->where('ref_no', $ref)->first();
        return $d['id'];
    }


    public static function get_invoice_details($id){
        $data['order'] = PosOrders::select(['pos_orders.*', 'pos_orders.id AS order_id','w.*', 'w.id AS warehouse_id'])->join('warehouse AS w', 'w.id', 'pos_orders.warehouse')->where('pos_orders.id', $id)->first();
        if(!empty($data['order'])){
            $data['order']['products'] = PosOrderProducts::join('product AS p','p.id','pos_order_products.product_id')->join('product_variation AS v', 'v.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.order_id', $id)->where('pos_order_products.product_id', '<>' ,'0')->where('pos_order_products.service_id', '0')->where('pos_order_products.gen_product_id', '0')->get();
            $data['order']['services'] = PosOrderProducts::join('services AS s','s.id','pos_order_products.service_id')->where('pos_order_products.order_id', $id)->where('pos_order_products.product_id', '0')->where('pos_order_products.service_id', '<>' ,'0')->where('pos_order_products.gen_product_id', '0')->get();
            $data['order']['gen_products'] = PosOrderProducts::join('pos_general_products AS pg','pg.pos_general_product_id','pos_order_products.gen_product_id')->where('pos_order_products.order_id', $id)->where('pos_order_products.product_id', '0')->where('pos_order_products.service_id', '0')->where('pos_order_products.gen_product_id', '<>' ,'0')->get();
            $data['order']['general'] = PosOrderProducts::where('pos_order_products.order_id', $id)->where('pos_order_products.is_general', '1')->get();
            $data['order']['all_products'] = PosOrderProducts::where('pos_order_products.order_id', $id)->get();
            if($data['order']['customer_id'] == '0' && $data['order']['payment_method'] != 'Cash Withdraw'){
                $data['order']['customer'] = "Walk In Customer";
            }elseif($data['order']['customer_id'] != '0' && $data['order']['payment_method'] != 'Cash Withdraw'){
                $data['order']['customer'] = PosCustomers::where('id', $data['order']['customer_id'])->first();
            }else{
                $data['order']['biller'] = User::where('id', $data['order']['biller_id'])->first();
            }


            return $data;
        }else{
            return array();
        }

    }

    public static function get_invoice_workshop_details($id){
        $workshop = PosOrders::select(['pos_orders.*', 'w.warehouse_name', 'w.warehouse_image', 'w.warehouse_address', 'w.warehouse_phone', 'w.warehouse_email', 'w.id AS warehouse_id', 'wj.*'])->join('warehouse AS w', 'w.id', 'pos_orders.warehouse')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.id', $id)->first();
        if(!empty($workshop)){
            $workshop['products'] = WorkshopProducts::join('product_variation AS v', 'v.variation_id', 'pos_workshop_products.variation_id')->join('product AS p','p.id','v.product_id')->where('pos_workshop_products.job_id', $workshop['job_id'])->where('pos_workshop_products.variation_id', '<>' ,'0')->where('pos_workshop_products.service_id', '0')->where('pos_workshop_products.general_product_id', '0')->get()->toArray();
            $workshop['services'] = WorkshopProducts::join('services AS s','s.id','pos_workshop_products.service_id')->where('pos_workshop_products.job_id', $workshop['job_id'])->where('pos_workshop_products.product_id', '0')->where('pos_workshop_products.service_id', '<>' ,'0')->where('pos_workshop_products.general_product_id', '0')->get()->toArray();
            $workshop['gen_products'] = WorkshopProducts::join('pos_general_products AS pg','pg.pos_general_product_id','pos_workshop_products.general_product_id')->where('pos_workshop_products.job_id', $workshop['job_id'])->where('pos_workshop_products.product_id', '0')->where('pos_workshop_products.service_id', '0')->where('pos_workshop_products.general_product_id', '<>' ,'0')->get()->toArray();
            $workshop['gen_services'] = WorkshopProducts::where('pos_workshop_products.job_id', $workshop['job_id'])->where('pos_workshop_products.is_general_service', '1')->get()->toArray();
            if($workshop['customer_id'] == '0' && $workshop['payment_method'] != 'Cash Withdraw'){
                $workshop['customer'] = "Walk In Customer";
            }elseif($workshop['customer_id'] != '0' && $workshop['payment_method'] != 'Cash Withdraw'){
                $workshop['customer'] = PosCustomers::where('id', $workshop['customer_id'])->first();
            }
            // echo '<pre>';
            // print_r($workshop['products']);
            // die();
            return $workshop;
        }else{
            return array();
        }

    }


    public static function get_today_orders_count()
    {
        $count = PosOrders::where('warehouse', Settings::active_warehouse())->whereDate('created_at', date('Y-m-d', strtotime('today')))->count();
        return $count;
    }

    public static function all_sales($w, $date='today', $type = '', $date_end='', $status='', $limit = 0)
    {
        $date = date('Y-m-d 00:00:00', strtotime($date));
        if(!empty($date_end)){
            $date_end = date('Y-m-d 23:59:00', strtotime($date_end));
        }else{
            $date_end = date('Y-m-d 23:59:00', strtotime($date));
        }

        if($limit > 0){

            if($type == 'Services'){
                if($status == 'pending'){
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->where('pw.is_completed','0')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }elseif($status == 'completed'){
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->where('pw.is_completed', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }else{
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }
            }elseif($type == 'sales'){
                if($status == 'pending'){
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }elseif($status == 'completed'){
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '<>', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }else{
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '<>', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
                }
            }else{
                $transaction = PosOrders::where('pos_orders.warehouse', $w)->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
            }
        }else{
            if($type == 'Services'){
                if($status == 'pending'){
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->where('pw.is_completed','0')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }elseif($status == 'completed'){
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->where('pw.is_completed', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }else{
                    $transaction = PosOrders::join('pos_workshop_jobs AS pw', 'pw.job_id', 'pos_orders.workshop_job_id')->where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }
            }elseif($type == 'sales'){
                if($status == 'pending'){
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }elseif($status == 'completed'){
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '<>', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }else{
                    $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '<>', '1')->where('pos_orders.is_partially_paid', '<>', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
                }
            }else{
                $transaction = PosOrders::where('pos_orders.warehouse', $w)->whereBetween('pos_orders.created_at', [$date, $date_end])->where('pos_orders.payment_method', '<>', '0')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
            }
        }


        // if($limit > 0){
        //     if($type == 'Services'){
        //         $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereDate('pos_orders.created_at', $date)->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
        //     }else{
        //         $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereDate('pos_orders.created_at', $date)->where('pos_orders.payment_method', '<>', '0')->orderByRaw('pos_orders.order_completed_date ASC')->limit($limit)->get()->toArray();
        //     }
        // }else{
        //     if($type == 'Services'){
        //         $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereDate('pos_orders.created_at', $date)->where('pos_orders.payment_method', '<>', '0')->where('pos_orders.workshop_job', '=', '1')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
        //     }else{
        //         $transaction = PosOrders::where('pos_orders.warehouse', $w)->where('pos_orders.order_status', '3')->whereDate('pos_orders.created_at', $date)->where('pos_orders.payment_method', '<>', '0')->orderByRaw('pos_orders.order_completed_date ASC')->get()->toArray();
        //     }

        // }

        return $transaction;
    }

    public static function recent_sales($w, $limit = 0)
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();
    
        return PosOrders::where('warehouse', $w)
            ->where('order_status', '3') // Status 3 = Completed
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            // Included NULL check so unpaid/pending payment methods aren't lost
            ->where(function ($q) {
                $q->where('payment_method', '<>', '0')
                  ->orWhereNull('payment_method');
            })
            ->orderBy('order_completed_date', 'asc')
            ->when($limit > 0, fn($query) => $query->limit($limit))
            ->get()
            ->toArray();
    }
    
    public static function recent_workshop($w, $limit = 0)
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();
    
        return PosOrders::where('warehouse', $w)
            ->where('order_status', '3')
            ->where('workshop_job', '1')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->where(function ($q) {
                $q->where('payment_method', '<>', '0')
                  ->orWhereNull('payment_method');
            })
            ->orderBy('order_completed_date', 'asc')
            ->when($limit > 0, fn($query) => $query->limit($limit))
            ->get()
            ->toArray();
    }
    
    public static function recent_drafts($w, $limit = 0)
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();
    
        return PosOrders::where('warehouse', $w)
            ->where('order_status', '1') // Status 1 = Draft
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            // Removed payment_method constraint as drafts usually have no payment assigned
            ->orderBy('order_completed_date', 'asc')
            ->when($limit > 0, fn($query) => $query->limit($limit))
            ->get()
            ->toArray();
    }

    public static function sale_types()
    {
        return DB::table('order_status')->get()->toArray();
    }


    //Reports

    

    public static function day_wise_sales($warehouse, $date, $type, bool $allWarehouse = false, bool $allType = false)
    {
        // 1. Use date ranges instead of whereDate for index performance
        $startOfDay = Carbon::parse($date)->startOfDay();
        $endOfDay = Carbon::parse($date)->endOfDay();
    
        // 2. Build the base query once
        $query = static::query()
            ->select(['u.*', 'w.*', 'os.*', 'pos_orders.*', 'pos_orders.id as order_id'])
            ->join('users AS u', 'u.id', '=', 'pos_orders.biller_id')
            ->join('warehouse AS w', 'w.id', '=', 'pos_orders.warehouse')
            ->join('order_status AS os', 'os.id', '=', 'pos_orders.order_status')
            ->whereBetween('pos_orders.created_at', [$startOfDay, $endOfDay]);
    
        // 3. Conditionally apply filters
        if (!$allWarehouse) {
            $query->where('pos_orders.warehouse', $warehouse);
        }
    
        if (!$allType) {
            $query->where('pos_orders.order_status', $type);
        }
    
        return $query->orderBy('pos_orders.order_completed_date', 'asc')->get();
    }


    public static function PettyCashList($warehouse, $start_date, $end_date)
    {
        $start_date = date('Y-m-d 00:00:00', strtotime($start_date));
        $end_date = date('Y-m-d 23:59:59', strtotime($end_date));

        if(empty($warehouse)){
            return PosOrders::select(['u.*', 'w.*', 'pos_orders.*', 'pos_orders.id as order_id', 'pos_orders.created_at as order_date', 'pop.*', 'poa.*'])
            ->join('users AS u', 'u.id', 'pos_orders.biller_id')
            ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
            ->join('pos_order_products as pop', 'pos_orders.id', 'pop.order_id')
            ->join('pos_order_account as poa', 'pos_orders.id', 'poa.order_id')
            ->whereIn('pos_orders.payment_method', ['Cash Withdraw', 'Card Withdraw'])
            ->whereBetween('pos_orders.created_at', [$start_date, $end_date])
            ->orderByRaw('pos_orders.order_completed_date ASC')
            ->get();
        }else{
            return PosOrders::select(['u.*', 'w.*', 'pos_orders.*', 'pos_orders.id as order_id', 'pos_orders.created_at as order_date', 'pop.*', 'poa.*'])
            ->join('users AS u', 'u.id', 'pos_orders.biller_id')
            ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
            ->join('pos_order_products as pop', 'pos_orders.id', 'pop.order_id')
            ->join('pos_order_account as poa', 'pos_orders.id', 'poa.order_id')
            ->where('w.id', $warehouse)
            ->whereIn('pos_orders.payment_method', ['Cash Withdraw', 'Card Withdraw'])
            ->whereBetween('pos_orders.created_at', [$start_date, $end_date])
            ->orderByRaw('pos_orders.order_completed_date ASC')
            ->get();
        }
    }



    public static function get_all_sales($warehouse, $date = null,  $type='all', $only_amount = false){ //type can be All, Sales, and workshop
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

        // return cache()->remember("get_all_sales".$warehouse."_".$start.$end."_".$type."_".$only_amount, Carbon::now()->addMinutes(5), function() use($warehouse, $start, $end, $type, $only_amount){
            if($type == 'sales'){
                $sale = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('po.workshop_job', '0')
                    ->get();
            }elseif($type == 'workshop'){
                $sale = PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
                    ->where('po.warehouse', $warehouse)
                    ->whereBetween('po.created_at', [$start, $end])
                    ->where('po.workshop_job', '1')
                    ->where('pos_order_products.workshop_job_id', '<>', '0')
                    ->get();
            }else{
                $sale = PosOrders::select(['u.*', 'pos_orders.*', 'pos_orders.id AS order_id', 'w.*'])
                ->where('pos_orders.warehouse', $warehouse)
                ->join('users AS u', 'u.id', 'pos_orders.biller_id')
                ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
                ->whereBetween('pos_orders.created_at', [$start, $end])
                ->where('pos_orders.is_sale', '1')
                ->get();
            }


        //   PosOrderProducts::join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
        //         ->where('po.warehouse', $warehouse)
        //         ->whereDate('po.created_at', $date)
        //         ->where('po.workshop_job', '1')
        //         ->where('pos_order_products.workshop_job_id', '<>', '0')
        //         ->sum('pos_order_products.sub_total');


            if($only_amount){
                if($type == 'all'){
                    return $sale->sum('paid_amount');
                }else{
                    return $sale->sum('sub_total');
                }
            }else{
                return $sale;
            }
        // });
    }
}
