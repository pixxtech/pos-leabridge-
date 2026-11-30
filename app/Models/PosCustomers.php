<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Settings;
use App\Models\CustomerCustomFields;

use Carbon\Carbon;
use Session;
class PosCustomers extends Model
{
    use HasFactory;
    protected $table = "pos_customers";
    protected $fillable = [
        'customer_name',
        'customer_gender',
        'customer_address',
        'customer_phone',
        'customer_email',
        'customer_postcode',
        'warehouse',
        'hear_from_us',
        'monthly_discount_offers',
        'is_cash_purchase',
        'is_general',
        'is_part_ex',
    ];



    public static function get_pos_customers($warehouse = 0, $is_cash_purchase = 0, $is_part_ex = 0 ){
        if((int) $warehouse == '0' || empty($warehouse)){
            $warehouse = Session::get('warehouse');
        }
        if($is_cash_purchase){
            return PosCustomers::select(['pos_customers.id AS customer_id','pos_customers.*','w.warehouse_name'])->join('warehouse AS w', 'w.id', 'pos_customers.warehouse')->where('pos_customers.warehouse', $warehouse)->where('pos_customers.is_cash_purchase', $is_cash_purchase)->orderByRaw('pos_customers.created_at DESC')->get();
        }

        if($is_part_ex){
            return PosCustomers::select(['pos_customers.id AS customer_id','pos_customers.*','w.warehouse_name'])->join('warehouse AS w', 'w.id', 'pos_customers.warehouse')->where('pos_customers.warehouse', $warehouse)->where('pos_customers.is_part_ex', $is_part_ex)->orderByRaw('pos_customers.created_at DESC')->get();
        }

        return PosCustomers::select(['pos_customers.id AS customer_id','pos_customers.*','w.warehouse_name'])->join('warehouse AS w', 'w.id', 'pos_customers.warehouse')->where('pos_customers.warehouse', $warehouse)->where('pos_customers.is_general', '1')->orderByRaw('pos_customers.created_at DESC')->get();
    }

    // public static function get_cash_purchase_customers($warehouse){
    //     return PosCustomers::where('warehouse', $warehouse)->where('is_cash_purchase', '1')->get();
    // }

    public static function save_customers($req, $is_general = 1, $is_cash_purchase = 0, $is_part_ex = 0){
        if(empty($req)){
            return 0;
        }
        if(!empty($req->customer_name)){
            $web_data['customer_name'] = $req->customer_name;
        }else{
            $web_data['customer_name'] = '';
        }

        if(!empty($req->customer_gender) || $req->customer_gender == '0'){
            $web_data['customer_gender'] = $req->customer_gender;
        }else{
            $web_data['customer_gender'] = 'O';
        }

        if(!empty($req->customer_phone)){
            $web_data['customer_phone'] = $req->customer_phone;
        }else{
            $web_data['customer_phone'] = '';
        }

        if(!empty($req->customer_email)){
            $web_data['customer_email'] = $req->customer_email;
        }else{
            $web_data['customer_email'] = '';
        }

        if(!empty($req->customer_address)){
            $web_data['customer_address'] = $req->customer_address;
        }else{
            $web_data['customer_address'] = '';
        }

        if(!empty($req->customer_postcode)){
            $web_data['customer_postcode'] = $req->customer_postcode;
        }else{
            $web_data['customer_postcode'] = '';
        }
        $web_data['is_cash_purchase'] = $is_cash_purchase;
        $web_data['is_general'] = $is_general;
        $web_data['is_part_ex'] = $is_part_ex;

        if(!empty($req->hear_from_us)){
            $web_data['hear_from_us'] = $req->hear_from_us;
        }else{
            $web_data['hear_from_us'] = 0;
        }

        if(!empty($req->monthly_discount_offers)){
            $web_data['monthly_discount_offers'] = $req->monthly_discount_offers;
        }else{
            $web_data['monthly_discount_offers'] = 0;
        }

        if(!empty($req->warehouse) || $req->warehouse == '0'){
            $web_data['warehouse'] = $req->warehouse;
        }else{
            $web_data['warehouse'] = Session::get('warehouse');
        }
        $query = PosCustomers::create($web_data);

        if($query){
            $all_custom_fields  = CustomerCustomFields::all_custom_fields();
            $custom_field_data = array();
            foreach($all_custom_fields as $k => $cf){
                $custom_field_data[$k]['field_id'] = $cf['field_id'];
                $custom_field_data[$k]['customer_id'] = $query->id;
                if(!empty($req->custom_field[$cf['field_id']])){
                    $custom_field_data[$k]['custom_answer'] = $req->custom_field[$cf['field_id']];
                }else{
                    $custom_field_data[$k]['custom_answer'] = '';
                }
            }

            $fields_query = CustomerCustomFields::custom_fields_answer_save($custom_field_data);
            if($fields_query){
                return $query;
            }else{
                PosCustomers::where('id', $query->id)->delete();
                return false;
            }
        }else{
            return false;
        }
    }

    public static function get_customer_details_by_id($id){
        return PosCustomers::where('id', $id)->first();
    }

    public static function get_subscribers($w = 0, $subscriber = false)
    {
        if((int) $w == '0' && $subscriber == false){
            $user = PosCustomers::all();
        }elseif((int) $w == '0' && $subscriber == true){
            $user = PosCustomers::where('hear_from_us', '1')->get();
        }elseif((int) $w != '0' && $subscriber == false){
            $user = PosCustomers::join('warehouse as w', 'w.id', 'pos_customers.warehouse')->where('pos_customers.warehouse', $w)->get();
        }elseif((int) $w != '0' && $subscriber == true){
            $user = PosCustomers::join('warehouse as w', 'w.id', 'pos_customers.warehouse')->where('pos_customers.warehouse', $w)->where('pos_customers.hear_from_us', '1')->get();
        }else{
            $user = [];
        }

        return $user;
    }

    public static function SearchCustomersByWarehouse($term, $warehouse_id, $search_single = false)
    {
        $customers = PosCustomers::where('warehouse', $warehouse_id)
        ->where(function($query) use ($term){
            $query->orWhere('customer_name', 'LIKE', '%'.$term.'%');
            $query->orWhere('customer_phone', 'LIKE', '%'.$term.'%');
            $query->orWhere('customer_email', 'LIKE', '%'.$term.'%');
        })->orderBy("customer_email", 'ASC')
        ->get()->toArray();
        
        if(empty($customers)) return false;
        if($search_single) return $customers[0];

        return $customers;
    }

}
