<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;

class SalaryAccount extends Model
{
    use HasFactory;
    protected $table = 'salary_account';
    protected $fillable = [
        'employee_id',
        'amount',
        'is_bonus',
        'notes',
        'pay_date',
        'warehouse_id',
        'from_till',
    ];

    public static function get_all_employee_wages($warehouse, $date = null, $from = 'all', $only_amount = false){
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
        
        // return cache()->remember("get_all_employee_wages".$warehouse."_".$start.$end."_".$from."_".$only_amount, Carbon::now()->addHours(0.2), function() use($warehouse, $start, $end, $from, $only_amount){
        $users = User::get_warehouse_users($warehouse);
        //dd($users);
        $u_no= [];
        $total = 0;
        foreach($users as $k => $u){
            if($from == 'till'){
                $wages = SalaryAccount::where('warehouse_id', $warehouse)
                ->whereBetween('pay_date', [$start, $end])
                ->where('from_till', '=', '1')
                ->where('employee_id', $u->id)
                ->first();
                
                if($wages){
                    $total += $wages->amount;
                }
            }elseif($from == 'not-till'){
                $wages = SalaryAccount::where('warehouse_id', $warehouse)
                ->whereBetween('pay_date', [$start, $end])
                ->where('from_till', '<>', '1')
                ->where('employee_id', $u->id)
                ->first();
                if($wages){
                    $total += $wages->amount;
                }
            }else{
                $wages = SalaryAccount::where('warehouse_id', $warehouse)
                ->whereBetween('pay_date', [$start, $end])
                ->where('employee_id', $u->id)
                ->first();
                if($wages){
                    $total += $wages->amount;
                }
            }
            $users[$k]->wages = $wages;
        }
        if($only_amount){
            return $total;
        }else{
            return $users;
        }
        // });
    }


    public static function get_all_employee_wages_by_id($warehouse, $emp, $date = null, $from = 'all', $only_amount = false){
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

        if($from == 'till'){
            $wages = SalaryAccount::where('warehouse_id', $warehouse)
            ->whereBetween('pay_date', [$start, $end])
            ->where('from_till', '=', '1')
            ->where('employee_id', $emp)
            ->first();
        }elseif($from == 'not-till'){
            $wages = SalaryAccount::where('warehouse_id', $warehouse)
            ->whereBetween('pay_date', [$start, $end])
            ->where('from_till', '<>', '1')
            ->where('employee_id', $emp)
            ->first();
        }else{
            $wages = SalaryAccount::where('warehouse_id', $warehouse)
            ->whereBetween('pay_date', [$start, $end])
            ->where('from_till', '=', '1')
            ->where('employee_id', $emp)
            ->first();
        }

        return $wages;
        
    }
}
