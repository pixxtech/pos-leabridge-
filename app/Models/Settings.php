<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\WarehouseTimings;
use Carbon\Carbon;

class settings extends Model
{
    use HasFactory;
    protected $table = "settings";
    public $timestamps = false;

    public static function web_settings_id(){
        return "1";
    }

    public static function web_settings(){
        $id = Settings::web_settings_id();
        $settings = cache()->remember("web_settings_{$id}", Carbon::now()->addDays(365), function() use($id){
            return Settings::where('id', $id)->first();
        });
        //dd($settings);
        if($settings){
            return $settings;
        }else{
            return false;
        }
    }

    public static function warehouse_timings($w){
        //$w = Settings::active_warehouse();
        $timings = cache()->remember("warehouse_timings_{$w}", Carbon::now()->addDays(365), function() use($w){
            return WarehouseTimings::where('warehouse_id', $w)->first();
        });
        if($timings){
            return $timings;
        }else{
            return false;
        }
    }

    public static function update_web_settings($data){
        $id = Settings::web_settings_id();
        $query = Settings::where('id', $id)->update($data);
        if($query){
            return true;
        }else{
            return false;
        }

    }

    public static function active_warehouse(){
        $id = Settings::web_settings_id();
        $settings = cache()->remember("active_warehouse_{$id}", Carbon::now()->addDays(365), function() use($id){
            return Settings::select('warehouse')->where('id', $id)->first();
        });
        if($settings){
            return $settings['warehouse'];
        }else{
            return false;
        }

    }

    public static function active_currency(){
        $id = Settings::web_settings_id();
        $settings = cache()->remember("active_currency_{$id}", Carbon::now()->addDays(365), function() use($id){
            return Settings::select('currency')->where('id', $id)->first();
        });
        if($settings){
            return $settings['currency'];
        }else{
            return false;
        }

    }

    public static function active_theme(){
        $id = Settings::web_settings_id();
        $settings = cache()->remember("active_theme_{$id}", Carbon::now()->addDays(365), function() use($id){
            return Settings::select('active_theme')->where('id', $id)->first();
        });
        if($settings){
            return $settings['active_theme'];
        }else{
            return 'plain-yellow';
        }

    }

}
