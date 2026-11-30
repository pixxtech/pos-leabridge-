<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Settings;
use Session;
use Carbon\Carbon;

class Warehouse extends Model
{
    use HasFactory;
    protected $table = "warehouse";
    protected $fillable = [
        'warehouse_name',
        'warehouse_code',
        'warehouse_image',
        'print_logo',
        'warehouse_address',
        'warehouse_phone',
        'warehouse_email',
        'warehouse_website',
        'status',
    ];
    public $timestamps = false;

    public static function is_active(){
        $active = Settings::active_warehouse();
        $warehouse = Warehouse::select('status')->first();
        return $warehouse['status'];
    }

    public static function default_warehouse_details(){
        $active = Settings::active_warehouse();
        $warehouse = Warehouse::first()->toArray();
        return $warehouse;
    }
    public static function get_warehouse_details($w){
        $warehouse = Warehouse::select(['*', 'id as warehouse_id'])->where('id', $w)->first();
        return $warehouse;
    }


    public static function warehouse_details($w){
        $warehouse = Warehouse::select(['*', 'id as warehouse_id'])->where('id', $w)->first()->toArray();
        return $warehouse;
    }

    public static function getAllWarehouses(){
        cache()->forget("all_warehouses");
        $lea = Warehouse::where(function($q) {
            $q->where('warehouse_name', 'LIKE', '%Lea%')
              ->orWhere('warehouse_name', 'LIKE', '%Lee%')
              ->orWhere('warehouse_code', 'LEE')
              ->orWhere('id', '10');
        })->where('status', 1)->get();

        if($lea->count() > 0){
            return $lea;
        }
        return Warehouse::where('status', 1)->get();
    }
}
