<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Roles;
use Carbon\Carbon;

class User extends Model
{
    use HasFactory;

    protected $table = "users";
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'username',
        'password',
        'user_desc',
        'user_phone',
        'user_address',
        'user_profile',
        'country',
        'state',
        'role',
        'warehouse',
        'payroll',
        'is_emp',
        'status'
    ];

    public static function is_login()
    {
        if(!empty(session('is_login')) && session('is_login') != "" && session('is_login')=="1"){
            return 1;
        }else{
            return 0;
        }
    }
    public static function user_details_by_id($id)
    {
        $user = Roles::join('users', 'roles.id', '=', 'users.role')->where('users.id',$id)->first();

        return $user;
    }

    public static function all_user_details($w)
    {
        $user = Roles::select(['*', 'roles.id AS role_id'])
        ->join('users', 'roles.id', '=', 'users.role')
        ->where('roles.id', '<>','1')
        ->whereIn('users.status', ['1','2'])
        ->where('warehouse', $w)->get();
        return $user;
    }

    public static function all_users_all_warehouses()
    {
        $user = Roles::select([
            'users.*',
            'roles.title',
            'w.warehouse_name',
            'roles.id AS role_id'
        ])
        ->join('users', 'roles.id', '=', 'users.role')
        ->join('warehouse AS w', 'w.id', '=', 'users.warehouse')
        ->whereIn('users.status', ['1','2'])
        ->where('roles.id', '<>','1')->get();
        //dd($user);
        return $user;
    }

    public static function get_warehouse_employees($w){
        $users = User::select(['users.*', 'users.id AS user_id', 'r.title', 'p.*'])
        ->join('roles as r', 'r.id', 'users.role')
        ->join('payroll AS p', 'p.user_id', 'users.id')
        ->where('r.id', '<>', '1')
        ->whereIn('users.status', ['1','2'])
        ->where('users.warehouse', $w)
        ->orderByRaw('r.id ASC')->get();
        return $users;
    }

    public static function get_warehouse_employees_id($w){
        $users = User::select(['users.id AS emp_id'])
        ->join('roles as r', 'r.id', 'users.role')
        ->join('payroll AS p', 'p.user_id', 'users.id')->where('r.id', '<>', '1')->where('users.warehouse', $w)->orderByRaw('r.id ASC')->get();
        return $users->toArray();
    }

    public static function get_warehouse_wages_employee($w)
    {
        $user = Roles::join('users', 'roles.id', '=', 'users.role')
        ->select(['*', 'roles.id AS role_id'])
        ->where('roles.id', '<>','1')
        ->where('users.is_emp', '1')
        ->whereIn('users.status', ['1','2'])
        ->where('warehouse', $w)->get();
        return $user;
    }

    public static function get_warehouse_users($w){
        return cache()->remember("all_users_".$w, Carbon::now()->addDays(0.02), function() use($w){
            return User::where('warehouse', $w)
                ->where('role', '<>', '1')
                ->whereIn('status', ['1','2'])
                ->get();
        });

    }
}
