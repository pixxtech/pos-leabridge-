<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\PosOrders;
use App\Models\Workshop;
use Session;


class viewsController extends Controller
{

    public static function cached_view($user_id, $data, $view, $time_in_days = 1, $warehouse='')
    {
        $cache_view = cache()->remember($view."_".$user_id."_".$warehouse, Carbon::now()->addDays($time_in_days), function() use($data, $view){
            return view($view, $data)->render();
        });
        return $cache_view;
    }

    public static function cached_view_warehouse($warehouse, $data, $view, $time_in_days = 1)
    {
        $cache_view = cache()->remember($view."_".$warehouse, Carbon::now()->addDays($time_in_days), function() use($data, $view){
            return view($view, $data)->render();
        });
        return $cache_view;
    }

    public static function has_view_cache_warehouse($warehouse, $view)
    {
        $cache_view = cache()->has($view."_".$warehouse);
        if($cache_view){
            return true;
        }else{
            return false;
        }
    }
    public static function has_view_cache_user($user_id, $warehouse, $view)
    {
        $cache_view = cache()->has($view."_".$user_id."_".$warehouse);
        if($cache_view){
            return true;
        }else{
            return false;
        }
    }

    public static function error_cache_view($view, $time_in_days = 10)
    {
        $cache_view = cache()->remember($view, Carbon::now()->addDays($time_in_days), function() use($view){
            return view($view)->render();
        });
        return $cache_view;
    }

    public static function clear_cache()
    {
        Artisan::call('cache:clear');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        Artisan::call('event:cache');
        Artisan::call('config:cache');
    }

    public function view(Request $req)
    {
        // $new['status'] = '200';
        // return $new;
        $data = [];

        $data['job_id'] = 6;
        $data['job'] = Workshop::where('job_id', '6')->first()->toArray();
        $data['workshop'] = PosOrders::get_invoice_workshop_details($data['job']);
        $data['warehouse'] = Warehouse::warehouse_details($data['job']['warehouse']);
        $data['settings'] = Settings::web_settings();
        $data['base_url'] = url("/");
        if(view()->exists($req->view)){
            return view($req->view, $data)->render();
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Technical Error: View Not Found';
            return $result;
        }
    }


}
