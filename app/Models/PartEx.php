<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class PartEx extends Model
{
    use HasFactory;
    protected $table ="pos_part_ex";
    protected $fillable = [
        'is_bike',
        'part_ex_description',
        'customer_id',
        'warehouse_id',
        'legal_owner',
        'is_paid',
        'is_sold',
        'part_ex_amount',
        'part_ex_time',
        'part_ex_sold_time',
        'part_ex_sold_amount',
    ];

    public $timestamps = false;

    public static function all_pos_search_products($w, $term)
    {
        if (str_contains($term, 'part ex') || str_contains($term, 'partex') || str_contains($term, 'part') || str_contains($term, 'bike') || str_contains($term, 'part_ex')) {
            $part_ex = PartEx::where('warehouse_id', $w)->where('is_sold', '0')->get();
        }else{
            $part_ex = DB::table('pos_part_ex_answers AS pa')->select(['pa.part_ex_id', 'cp.*'])->join('pos_part_ex AS cp', 'cp.part_ex_id', 'pa.part_ex_id')->groupBy('pa.part_ex_id')->where('cp.is_sold', '0')->where('cp.warehouse_id', $w)->where(function($query) use ($term){
                $query->orwhere('pa.question_answer', 'LIKE', '%'.$term.'%');
                $query->orWhere('cp.part_ex_description', 'LIKE', '%'.$term.'%');
            })->get()->toArray();
        }
        if(!empty($part_ex)){
            foreach($part_ex as $k => $part){
                $part_ex[$k]->questions = DB::table('pos_part_ex_answers AS pa')->select(['pa.question_answer AS a', 'pq.question_title AS q'])->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')->where('pa.part_ex_id', $part->part_ex_id)->where('pq.question_id', '<=' ,'4')->where('pa.question_answer', '<>', '')->get();
            }
            return $part_ex;
        }else{
            return array();
        }


    }

    public static function part_ex_basic_details($id)
    {
        //dd($id);

        $quest = DB::table('pos_part_ex_answers AS pa')
        ->select(['pa.question_answer AS ans', 'pq.question_title AS ques'])
        ->join('pos_cash_purchase_questions AS pq', 'pq.question_id', 'pa.question_id')
        ->where('pa.part_ex_id', $id)
        ->where('pq.question_id', '<=' ,'4')
        ->where('pa.question_answer', '<>', '')
        ->get();
        
        $ans = [];
        foreach($quest as $q){
            $ans[strtolower($q->ques)] = $q->ans;
        }

        return $ans;
    }

}
