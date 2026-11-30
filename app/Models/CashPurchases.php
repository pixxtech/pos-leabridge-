<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class CashPurchases extends Model
{
    use HasFactory;
    protected $table ="pos_cash_purchases";
    protected $fillable = [
        'is_bike',
        'cash_purchase_description',
        'customer_id',
        'warehouse_id',
        'legal_owner',
        'is_paid',
        'is_sold',
        'cash_purchase_sold_amount',
        'cash_purchase_amount',
        'cash_purchase_time',
        'cash_purchase_sold_time'
    ];

    public $timestamps = false;

    public static function all_pos_search_products($w, $term)
    {
        if (str_contains($term, 'cash purchase') || str_contains($term, 'cash') || str_contains($term, 'purchase') || str_contains($term, 'bike')) {
            $cash_purchases = CashPurchases::where('warehouse_id', $w)->where('is_sold', '0')->get();
        }else{
            $cash_purchases = DB::table('pos_cash_purchase_answers AS pa')->select(['pa.cash_purchase_id', 'cp.*'])->join('pos_cash_purchases AS cp', 'cp.cash_purchase_id', 'pa.cash_purchase_id')->groupBy('pa.cash_purchase_id')->where('cp.is_sold', '0')->where('cp.warehouse_id', $w)->where(function($query) use ($term){
                $query->orwhere('pa.question_answer', 'LIKE', '%'.$term.'%');
                $query->orWhere('cp.cash_purchase_description', 'LIKE', '%'.$term.'%');
            })->get()->toArray();
        }
        if(!empty($cash_purchases)){
            foreach($cash_purchases as $k => $cash){
                $cash_purchases[$k]->questions = DB::table('pos_cash_purchase_answers AS pa')->select(['pa.question_answer AS a', 'pq.question_title AS q'])->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')->where('pa.cash_purchase_id', $cash->cash_purchase_id)->where('pq.question_id', '<=' ,'4')->where('pa.question_answer', '<>', '')->get();
            }
            return $cash_purchases;
        }else{
            return array();
        }
    }


    public static function cash_purchases_title_questions_by_id($id)
    {
        return DB::table('pos_cash_purchase_answers AS pa')
        ->select(['pa.question_answer AS a', 'pq.question_title AS q'])
        ->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')
        ->where('pa.cash_purchase_id', $id)
        ->where('pq.question_id', '<=' ,'4')
        ->where('pa.question_answer', '<>', '')->get();
    }

    public static function cash_purchase_basic_details($id)
    {
        //dd($id);

        $quest = DB::table('pos_cash_purchase_answers AS pa')
        ->select(['pa.question_answer AS ans', 'pq.question_title AS ques'])
        ->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')
        ->where('pa.cash_purchase_id', $id)
        ->where('pq.question_id', '<=' ,'4')
        ->where('pa.question_answer', '<>', '')->get();
        
        $ans = [];
        foreach($quest as $q){
            $ans[strtolower($q->ques)] = $q->ans;
        }

        return $ans;
    }


}
