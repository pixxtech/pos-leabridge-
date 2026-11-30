<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\WorkshopProducts;
use App\Models\PosOrders;
use App\Models\PosOrderProducts;

class Workshop extends Model
{
    use HasFactory;
    protected $table = "pos_workshop_jobs";
    protected $fillable = [
        'customer_id',
        'reference',
        'description',
        'due_date',
        'job_status',
        'dropped_items',
        'deposit_taken',
        'completed_amount_taken',
        'total_bill',
        'bike_make',
        'bike_model',
        'bike_colour',
        'is_completed',
        'completed_date',
        'is_cancelled',
        'cancelled_date',
        'warehouse',
    ];
    protected $primaryKey = 'job_id';


    public static function save_pos_job($job_id, $data){

        if((int) $job_id > 0){
            Workshop::where('job_id', (int) $job_id)->update($data);
            return $job_id;
        }else{
            $id = Workshop::create($data)->job_id;
            if((int) $id > 0){
                return $id;
            }else{
                return false;
            }
        }
    }

    public static function complete_pos_job($job_id, $data){
        $data['is_cancelled'] = 0;
        $data['cancelled_date'] = NULL;
        if((int) $job_id > 0){
            $query = Workshop::where('job_id', (int) $job_id)->update($data);
            if($query){
                return $query;
            }else{
                return false;
            }

        }
    }

    public static function get_all_jobs($warehouse = 0, $type="", $date=""){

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
        if($type == 'pending'){
            $type = '0';
        }elseif($type == 'completed'){
            $type = '1';
        }else{
            $type = 'all';
        }


        if($type != 'all' && $warehouse != '0'){
            $jobs = Workshop::join('warehouse AS w', 'w.id', 'pos_workshop_jobs.warehouse')
            ->whereBetween('pos_workshop_jobs.created_at', [$start, $end])
            ->where('pos_workshop_jobs.warehouse', $warehouse)
            ->where('pos_workshop_jobs.is_complete', $type)
            ->orderByRaw('created_at DESC')
            ->get();
        }elseif($type == 'all' && $warehouse != '0'){
            $jobs = Workshop::join('warehouse AS w', 'w.id', 'pos_workshop_jobs.warehouse')
            ->whereBetween('pos_workshop_jobs.created_at', [$start, $end])
            ->where('pos_workshop_jobs.warehouse', $warehouse)
            ->orderByRaw('created_at DESC')
            ->get();
        }else{
            $jobs = Workshop::join('warehouse AS w', 'w.id', 'pos_workshop_jobs.warehouse')
            ->whereBetween('pos_workshop_jobs.created_at', [$start, $end])
            ->orderByRaw('pos_workshop_jobs.created_at DESC')
            ->get();
        }

        return $jobs;
    }

    public static function get_jobs($warehouse, $type="", $date=""){

        if( ( $type == "" || empty($type) ) && ( $date == "" || empty($date) ) ){
            Workshop::where('job_id', (int) $job_id)->update($data);
            return $job_id;
        }else{
            $id = Workshop::create($data)->job_id;
            if((int) $id > 0){
                return $id;
            }else{
                return false;
            }
        }
    }

    public static function get_job_details_from_id($job_id){
        $job = Workshop::where('job_id', (int) $job_id)->first();

        if($job->customer_id){
            $job['customer'] = PosCustomers::get_customer_details_by_id($job->customer_id);
        }
        return $job;
    }

    public static function get_workshop_job_from_id($job_id){
        $job = Workshop::join('warehouse AS w', 'w.id', 'pos_workshop_jobs.warehouse')
        ->where('pos_workshop_jobs.job_id', (int) $job_id)->first();
        if(!$job) return [];
        
        $job = $job->toArray();
        if($job['customer_id']){
            $job['customer'] = PosCustomers::get_customer_details_by_id($job['customer_id']);
        }
        $workshop_data = Workshop::get_job_product_details_from_id($job_id);
        return array_merge($job, $workshop_data);
    }

    public static function get_job_product_details_from_id($job_id){
        $workshop['products'] = WorkshopProducts::join('product AS p','p.id','pos_workshop_products.product_id')->join('product_variation AS v', 'v.variation_id', 'pos_workshop_products.variation_id')->where('pos_workshop_products.job_id', $job_id)->where('pos_workshop_products.product_id', '<>' ,'0')->where('pos_workshop_products.service_id', '0')->where('pos_workshop_products.general_product_id', '0')->get()->toArray();
        $workshop['services'] = WorkshopProducts::join('services AS s','s.id','pos_workshop_products.service_id')->where('pos_workshop_products.job_id', $job_id)->where('pos_workshop_products.product_id', '0')->where('pos_workshop_products.service_id', '<>' ,'0')->where('pos_workshop_products.general_product_id', '0')->get()->toArray();
        $workshop['gen_products'] = WorkshopProducts::join('pos_general_products AS pg','pg.pos_general_product_id','pos_workshop_products.general_product_id')->where('pos_workshop_products.job_id', $job_id)->where('pos_workshop_products.product_id', '0')->where('pos_workshop_products.service_id', '0')->where('pos_workshop_products.general_product_id', '<>' ,'0')->get()->toArray();
        $workshop['gen_services'] = WorkshopProducts::where('pos_workshop_products.job_id', $job_id)->where('pos_workshop_products.is_general_service', '1')->get()->toArray();
        if(!empty($workshop)){
            return $workshop;
        }else{
            return array();
        }
    }

    public static function get_job_order_details_from_id($job_id){
        return Workshop::join('pos_orders AS po', 'po.workshop_job_id', 'pos_workshop_jobs.job_id')
        ->where('pos_workshop_jobs.job_id', $job_id)
        ->first();


    }

    public static function get_unpaid_jobs($warehouse = null, $date = ''){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00');
            $end = date('Y-m-d 23:59:00');
        }
        $orders = Workshop::select('po.workshop_job_id')
        ->join('pos_orders AS po', 'po.workshop_job_id', 'pos_workshop_jobs.job_id')
        ->where('po.warehouse', $warehouse)
        ->where('po.workshop_job', '1')
        ->get();

        if($orders){
            $job_ids = array_column($orders->toArray(), 'workshop_job_id');
            if(empty($date)){
               return Workshop::where('warehouse', $warehouse)
               ->whereNotIn('job_id', $job_ids)
               ->get();
            }else{
                return Workshop::where('warehouse', $warehouse)
                ->whereNotIn('job_id', $job_ids)
                ->whereBetween('created_at', [$start, $end])
                ->get();
            }
        }
        return array();
    }

    public static function pending_jobs($warehouse = null, $date = ''){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }
        if(empty($start)){
            $jobs = Workshop::where('warehouse', $warehouse)
            ->where('job_status', '<>', 'Completed')
            ->where('job_status', '<>', 'Canceled')
            ->get();
        }else{
            $jobs = Workshop::where('warehouse', $warehouse)
            ->whereBetween('due_date', [$start, $end])
            ->where('job_status', '<>', 'Completed')
            ->where('job_status', '<>', 'Canceled')
            ->get();
        }

        foreach($jobs as $j){
            $j->due_date = date('d/m/Y', strtotime($j->due_date)).'<br>'.date('h:i A', strtotime($j->due_date));
            $j->total_paid = Workshop::job_paid_orders($j->id, true);
        }

        return $jobs;
    }

    public static function job_paid_orders($id, $only_amount = false){
        $order = PosOrderProducts::select([
            'pos_order_products.product_sale_note AS title',
            'pos_order_products.sub_total AS amount',
            'pos_order_products.order_id',
            'po.created_at AS order_date'
        ])
        ->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')
        ->where('pos_order_products.item_type_id', $id)
        ->where('pos_order_products.item_type', 'Workshop')
        ->get();

        if($only_amount){
            return $order->sum('amount');
        }

        return $order;
    }

}
