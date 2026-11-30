<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use Session;


class CustomerCustomFields extends Model
{
    use HasFactory;
    protected $table ="customer_custom_fields";
    protected $fillable = [
        'field_name',
        'field_type',
        'is_text',
        'for_pos',
    ];


    public static function all_active_fields(){
        $field_types = CustomerCustomFields::select('field_type')->groupBy('field_type')->get()->toArray();
        $fields = array();
        foreach ($field_types as $type) {
            $fields[$type['field_type']] = CustomerCustomFields::where('field_type', $type['field_type'])->orderByRaw('is_text ASC')->get()->toArray();
        }
        return $fields;
    }

    public static function all_active_pos_fields(){
        $field_types = CustomerCustomFields::select('field_type')->groupBy('field_type')->get()->toArray();
        $fields = array();
        foreach ($field_types as $type) {
            $fields[$type['field_type']] = CustomerCustomFields::where('field_type', $type['field_type'])->where('for_pos', '1')->orderByRaw('is_text ASC')->get()->toArray();
        }
        return $fields;
    }

    public static function all_custom_fields(){
        $fields = CustomerCustomFields::get();
        if(!empty($fields)){
            return $fields->toArray();
        }
        return array();
    }

    public static function custom_fields_answer_save($data){
        return DB::table('customer_custom_fields_answers')->insert($data);
    }
    


    public static function pos_cash_purchase_questions(){
        $questions = DB::table('pos_cash_purchase_questions AS pq')->get();
        if(!empty($questions)){
            $all_questions = $questions->toArray();
            return $all_questions;
        }else{
            return array();
        }
    }

    public static function create_cash_purchase_question($data){
        if(empty($data)){
            return false;
        }
        return DB::table('pos_cash_purchase_questions')->insert($data);
    }

    public static function get_cash_purchase_bike_questions($files = false){
        if($files){
            return DB::table('pos_cash_purchase_questions')->where('question_type', '=', 'file')->where('for_bike', '=', '1')->get()->toArray();
        }
        return DB::table('pos_cash_purchase_questions')->where('question_type', '<>', 'file')->where('for_bike', '=', '1')->get()->toArray();
    }

    public static function get_cash_purchase_other_questions($files = false){
        if($files){
            return DB::table('pos_cash_purchase_questions')->where('question_type', '=', 'file')->where('for_bike', '<>', '1')->get()->toArray();
        }
        return DB::table('pos_cash_purchase_questions')->where('question_type', '<>', 'file')->where('for_bike', '<>', '1')->get()->toArray();
    }

    public static function get_cash_purchase_all_questions($files = false){
        if($files){
            return DB::table('pos_cash_purchase_questions')->where('question_type', '=', 'file')->get()->toArray();
        }
        return DB::table('pos_cash_purchase_questions')->where('question_type', '<>', 'file')->get()->toArray();
    }

    public static function cash_purchase_answers_save($data){
        return DB::table('pos_cash_purchase_answers')->insert($data);
    }

    public static function get_cash_purchase_answers_from_cash_id($id){
        return DB::table('pos_cash_purchase_answers AS pa')->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')->where('pa.cash_purchase_id',$id)->get();
    }

    public static function part_ex_answers_save($data){
        return DB::table('pos_part_ex_answers')->insert($data);
    }

    public static function get_part_ex_answers_from_part_id($id){
        return DB::table('pos_part_ex_answers AS pa')->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')->where('pa.part_ex_id',$id)->get();
    }

}
