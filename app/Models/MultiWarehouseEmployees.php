<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MultiWarehouseEmployees extends Model
{
    use HasFactory;
    protected $table ="employees_multi_warehouse";
    public $timestamps = false;
    protected $fillable = [
        'employee_id',
        'multi_warehouse_id',
        'is_active',
    ];
    protected $primaryKey = 'multi_id';

    public static function is_employee_active($id, $warehouse){
        $check = MultiWarehouseEmployees::where('employee_id', $id)->where('multi_warehouse_id', $warehouse)->first();

        if(empty($check)){
            return 0;
        }else{
            return $check->is_active;
        }
    }

}
