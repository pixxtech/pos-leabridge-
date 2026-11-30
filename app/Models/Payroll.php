<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Payroll extends Model
{
    use HasFactory;
    protected $table = "payroll";
    protected $fillable = [
        'id',
        'payroll_type',
        'user_id',
        'wage',
    ];

    public static function get_hourly_employees($w){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->where('users.warehouse', $w)->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Hourly')->get();
        return $users;
    }
    public static function get_daily_employees($w){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->where('users.warehouse', $w)->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Daily')->get();
        return $users;
    }

    public static function get_weekly_employees($w){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->where('users.warehouse', $w)->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Weekly')->get();
        return $users;
    }

    public static function get_monthly_employees($w){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->where('users.warehouse', $w)->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Monthly')->get();
        return $users;
    }

    
    public static function get_all_hourly_employees(){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Hourly')->get();
        return $users;
    }

    public static function get_all_daily_employees(){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Daily')->get();
        return $users;
    }

    public static function get_all_weekly_employees(){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Weekly')->get();
        return $users;
    }

    public static function get_all_monthly_employees(){
        $users = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.payroll_type', 'Monthly')->get();
        return $users;
    }

    public static function get_employee_payroll_details($id){
        $user = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.id', $id)->first();
        return $user;
    }
    public static function get_warehouse_employee_payroll_details($w, $id){
        $user = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('p.id', $id)->where('users.warehouse', $w)->first();
        return $user;
    }

    public static function payroll_settings($w, $id){
        $emp = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.*', 'r.id AS role_id'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->orderByRaw('p.payroll_type ASC')->get();
        $user = DB::table('payroll_settings')->all();
        return $user;
    }

    
    public static function get_employees_total_wages($warehouse, $date = null){
        if(!empty($date)){
            $date = date('Y-m-d', strtotime($date));
        }else{
            $date = date('Y-m-d', strtotime('today'));
        }
        
        return User::join('salary_account AS sa', 'sa.employee_id', 'users.id')
            ->where('sa.warehouse_id', $warehouse)
            ->whereDate('sa.pay_date', $date)
            ->where('users.role', '<>', '1')
            ->sum('sa.amount');
    }

    
}
