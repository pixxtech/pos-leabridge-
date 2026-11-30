<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\SalaryAccount;

class Attendance extends Model
{
    use HasFactory;
    protected $table = 'employee_attendance';
    protected $fillable = [
        'date',
        'employee_id',
        'attendance_type_id',
        'note',
        'arrival_time',
        'departure_time',
        'late_duration',
        'warehouse',
    ];

    public static function get_warehouse_employees_attendance($date, $w, $all = false){
        if($all){
            $gusers = User::where('role', '<>', '1')
            ->where('is_emp', '1')
            ->orderBy('warehouse', 'ASC')
            ->get();
        }else{
            $gusers = User::where('role', '<>', '1')
            ->where('is_emp', '1')
            ->where('warehouse', $w)
            ->orderBy('warehouse', 'ASC')
            ->get();
        }

        if($gusers->count() > 0){
            $users = $gusers->toArray();
        }else{
            return array();
        }

        foreach($users as $k => $u){
            $att = Attendance::where('warehouse', $w)
            ->whereDate('date', $date)
            ->where('employee_id', $u['id'])
            ->first();
            if($att){
                $users[$k]['attendance'] = $att;
            }else{
                $users[$k]['attendance']['attendance_type_id'] = "";
                $users[$k]['attendance']['note'] = "";
                $users[$k]['attendance']['arrival_time'] = "";
                $users[$k]['attendance']['reporting_time'] = "";
                $users[$k]['attendance']['departure_time'] = "";
                $users[$k]['attendance']['late_duration'] = "";
            }
        }
        return $users;
    }

    public static function get_warehouse_employees_monthly_attendance($month, $year, $w){
        $users = User::select(['users.*', 'users.id AS user_id', 'r.title', 'p.*'])->join('roles as r', 'r.id', 'users.role')->join('payroll AS p', 'p.user_id', 'users.id')->where('r.id', '<>', '1')->where('users.warehouse', $w)->orderByRaw('r.id ASC')->get();
        $all_users = $users->toArray();
        foreach($all_users as $k => $u){
            $att = Attendance::join('attendance_type AS at','at.id', 'employee_attendance.attendance_type_id' )->where('employee_attendance.warehouse', $w)->whereMonth('employee_attendance.date', $month)->whereYear('employee_attendance.date', $year)->where('employee_attendance.employee_id', $u['user_id'])->orderByRaw('employee_attendance.date ASC')->get();
            $all_users[$k]['attendance'] = $att->toArray();
        }
        return $all_users;
    }

    public static function get_employees_range_attendance($start, $end, $w, $type){
        $users = User::select(['users.*', 'users.id AS user_id', 'r.title', 'p.*'])->join('roles as r', 'r.id', 'users.role')->join('payroll AS p', 'p.user_id', 'users.id')->where('r.id', '<>', '1')->where('users.warehouse', $w)->where('p.payroll_type', $type)->orderByRaw('r.id ASC')->get();
        $all_users = $users->toArray();
        foreach($all_users as $k => $u){
            $att = Attendance::select()->join('attendance_type AS at','at.id', 'employee_attendance.attendance_type_id' )->where('employee_attendance.warehouse', $w)->whereBetween('employee_attendance.date', [date('Y-m-d',strtotime($start)), date('Y-m-d',strtotime($end))])->where('employee_attendance.employee_id', $u['user_id'])->orderByRaw('employee_attendance.date ASC')->get();
            $all_users[$k]['attendance'] = $att->toArray();
        }
        return $all_users;
    }

    public static function get_employee_attendance($w, $emp, $start, $end){
        $user = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.title'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('users.id', $emp)->where('users.warehouse', $w)->first();
        if(!empty($user)){
            $data = $user->toArray();
            $attendance = Attendance::join('attendance_type AS at', 'at.id', 'employee_attendance.attendance_type_id')->where('employee_attendance.employee_id',$emp)->whereBetween('employee_attendance.date', [date('Y-m-d',strtotime($start)), date('Y-m-d',strtotime($end))])->orderByRaw('employee_attendance.date ASC')->get();
            $data['attendance'] = $attendance->toArray();
            return $data;
        }
        return false;
    }

    public static function get_employee_attendance_from_month($w, $emp, $month){
        $user = User::select(['users.*', 'users.id AS user_id', 'p.*', 'p.id AS payroll_id', 'r.title'])->join('payroll AS p', 'p.user_id', 'users.id')->join('roles as r', 'r.id', 'users.role')->where('r.id', '<>', '1')->where('users.id', $emp)->where('users.warehouse', $w)->first();
        if(!empty($user)){
            $data = $user->toArray();
            $attendance = Attendance::join('attendance_type AS at', 'at.id', 'employee_attendance.attendance_type_id')->where('employee_attendance.employee_id',$emp)->whereMonth('employee_attendance.date', date('m',strtotime($month)))->whereYear('employee_attendance.date', date('Y',strtotime($month)))->orderByRaw('employee_attendance.date ASC')->get();
            $data['attendance'] = $attendance->toArray();
            return $data;
        }
        return false;
    }

    public static function get_attendance_with_wages($w, $date, $type = 'all'){
        if(!empty($type) && $type!='all'){
            $users_o = User::select(['users.*', 'users.id AS user_id', 'r.title', 'at.*', 'a.*'])
            ->join('employee_attendance AS a', 'a.employee_id', 'users.id')
            ->join('attendance_type AS at', 'at.id', 'a.attendance_type_id')
            ->join('roles as r', 'r.id', 'users.role')
            ->where('r.id', '<>', '1')
            ->where('a.warehouse', $w)
            ->where('at.type', $type)
            ->whereDate('a.date', date('Y-m-d', strtotime($date)))
            ->get();
        }else{
            $users_o = User::select(['users.*', 'users.id AS user_id', 'r.title', 'at.*', 'a.*'])
            ->join('employee_attendance AS a', 'a.employee_id', 'users.id')
            ->join('attendance_type AS at', 'at.id', 'a.attendance_type_id')
            ->join('roles as r', 'r.id', 'users.role')
            ->where('r.id', '<>', '1')
            ->where('a.warehouse', $w)
            ->whereDate('a.date', date('Y-m-d', strtotime($date)))
            ->get();
        }
        if($users_o->count() > 0){
            $users = $users_o->toArray();
        }else{
            return array();
        }
        foreach($users as $k => $u){

            $wages = SalaryAccount::where('warehouse_id', $w)
            ->whereDate('pay_date', date('Y-m-d', strtotime($date)))
            ->where('employee_id', $u['user_id'])
            ->first();
            if($wages){
                $users[$k]['wages'] = $wages;
            }else{
                $users[$k]['wages']['amount'] = 0;
            }

        }

        return $users;
    }

}
