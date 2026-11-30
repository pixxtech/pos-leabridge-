<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Settings;
use Carbon\Carbon;

class Service extends Model
{
    use HasFactory;
    protected $table = "services";
    protected $fillable = [
        'service_name',
        'pos_code',
        'service_description',
        'service_image',
        'service_price',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'warehouse',
    ];
    public $timestamps = false;

    public static function all_services($count, $all = false)
    {
        $w = Settings::active_warehouse();
        if($all){
            $services = cache()->remember("all_services_w_{$w}_all", Carbon::now()->addDays(10), function() use($w, $count){
                return Service::where('warehouse', $w)->get();
            });
        }else{
            $services = cache()->remember("all_services_w_{$w}", Carbon::now()->addDays(10), function() use($w, $count){
                return Service::where('warehouse', $w)->paginate($count);
            });
        }
        
        if($services->count() > 0){
            return $services;
        }else{
            return false;
        }
    }
    public static function get_services_basic_details()
    {
        $services = Service::select(['services.id', 'services.service_name', 'services.pos_code', 'services.service_price', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'services.warehouse' )->get();
        if($services->count() > 0){
            return $services;
        }else{
            return '';
        }
    }

    public static function get_services_basic_details_by_warehouse($warehouse)
    {
        $services = cache()->remember("get_services_basic_details_by_warehouse_{$warehouse}", Carbon::now()->addDays(10), function() use($warehouse){
            return Service::select(['services.id', 'services.service_name', 'services.pos_code', 'services.service_price', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'services.warehouse' )->where('services.warehouse', $warehouse)->get();
        });
        if($services->count() > 0){
            return $services;
        }else{
            return '';
        }
    }

    public static function get_pos_warehouse_services($warehouse)
    {
        // $services = cache()->remember("get_pos_warehouse_services_{$warehouse}", Carbon::now()->addDays(10), function() use($warehouse){
            return Service::select(['services.id', 'services.service_name', 'services.service_image', 'services.pos_code', 'services.service_price'])->where('services.warehouse', $warehouse)->get();
        // });
        // if($services->count() > 0){
        //     return $services;
        // }else{
        //     return 0;
        // }
    }

    public static function get_service_details_by_id($id, $warehouse)
    {   
        //return $id;
        $service = Service::where('id', $id)->where('warehouse', $warehouse)->first();
        if($service){
            return $service;
        }else{
            return false;
        }
        
    }

    public static function get_service_details_by_slug($slug)
    {   
        $service = Service::where('slug', $slug)->where('warehouse', Settings::active_warehouse())->first();
        if($service){
            return $service;
        }else{
            return false;
        }
        
    }
    public static function check_slug($slug)
    {
        $count = Service::where('slug', $slug)->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }

    public static function getNextPosCode()
    {
        $ser = Service::orderByRaw('id DESC')->first();
        if(!empty($ser)){
            $code = $ser->id + 1;
        }else{
            $code = 1;
        }
        
        return $code;
    }

}
