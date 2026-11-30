<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;

class Customer extends Model
{
    use HasFactory;
    protected $table = "customer";
    protected $fillable = [
        'customer_name',
        'customer_address',
        'customer_postal_address',
        'customer_phone',
        'customer_email',
        'customer_username',
        'customer_password',
        'customer_postcode',
        'subscribed',
        'warehouse',
    ];

    public static function is_login()
    {        
        if(!empty(Session::get('is_customer_login')) && Session::get('is_customer_login') != "" && Session::get('is_customer_login')=="1"){
            return 1;
        }else{
            return 0;
        }
    }
    public static function customer_details_by_id($id)
    {
        $customer = Customer::select(['customer.*', 'c.id AS country_id', 'c.name AS country', 's.id AS state_id', 's.name AS state'])->join('countries AS c', 'c.id', '=', 'customer.country')->join('states AS s', 's.id', 'customer.state')->where('customer.id',$id)->first();
        return $customer;
    }

    public static function all_user_details()
    {
        // $user = Roles::join('users', 'roles.id', '=', 'users.role')->select(['*', 'roles.id AS role_id'])->where('roles.id', '<>','1')->get();
        // return $user;
    }

    public static function GetAllCustomersByWarehouse($warehouse_id)
    {
        return $customers = Customer::where('warehouse', $warehouse_id)->orderBy("customer_name", "ASC")->get()->toArray();
        
    }

}
