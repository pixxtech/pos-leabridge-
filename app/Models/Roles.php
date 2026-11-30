<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Roles extends Model
{
    use HasFactory;

    protected $table = "roles";
    public $timestamps = false;
    protected $fillable = [
        'title',
        'status',
        'is_admin',
        'is_warehouse',
        'is_roles',
        'is_settings',
        'is_add_user',
        'is_edit_user',
        'is_view_user',
        'is_delete_user',
        'is_add_category',
        'is_edit_category',
        'is_view_category',
        'is_delete_category',
        'is_add_brand',
        'is_view_brand',
        'is_edit_brand',
        'is_delete_brand',
        'is_add_product',
        'is_view_product',
        'is_edit_product',
        'is_delete_product',
        'is_add_service',
        'is_view_service',
        'is_edit_service',
        'is_delete_service',
        'is_add_post',
        'is_view_post',
        'is_edit_post',
        'is_delete_post',
        'is_discounts',
        'is_add_stock',
        'is_view_stock',
        'is_edit_stock',
        'is_delete_stock',
        'is_tax',
        'is_add_supplier',
        'is_view_supplier',
        'is_edit_supplier',
        'is_delete_supplier',
        'is_pos',
        'is_pos_multi_warehouse',
        'is_sales_invoice',
        'is_refund',
        'is_reports',
        'is_payroll',
        'is_employee_attendance',
        'is_accounts',
        'is_add_customers',
        'is_edit_customers',
        'is_view_customers',
        'is_delete_customers',
        'is_workshop',
    ];


    public static function is_allowed($key, $role)
    {
        if($role == '1'){
            return 1;
        }
        $allow = Roles::select(['status',$key])->where('id', $role)->first();
        if($allow['status']){
            return $allow[$key] ;
        }else{
            return false;
        }

    }

    public static function is_admin($role)
    {
        if($role == 1){
            return 1;
        }
        $allow = Roles::select(['status', 'is_admin'])->where('id', $role)->first();
        if($allow['is_admin']){
            if($allow['status']){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public static function getAllRoles(){
        return Roles::where('id', '<>', '1')->orderByRaw('title ASC')->get();
    }

    public static function getRolesFromRoleId($id){
        $roles = cache()->remember("roles_".$id, Carbon::now()->addDays(365), function() use($id){
            return Roles::where('id', $id)->first();
        });
        return $roles;
    }
    
}
