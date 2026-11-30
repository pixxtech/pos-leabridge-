<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;

class PosLog extends Model
{
    use HasFactory;
    protected $table = "pos_biller_log";
    public $timestamps = false;
    protected $fillable = [
        'biller_id',
        'warehouse_id',
        'log_description',
        'log_date',
    ];

    public static function SaveLog($txt = '', $warehouse = null, $log_date = null){
        if($log_date == null){
            $log_date = date('Y-m-d H:i:s', strtotime('now'));
        }else{
            $log_date = date('Y-m-d H:i:s', strtotime($log_date));
        }
        if($warehouse == null){
            $warehouse = Session::get('warehouse');
        }
        if(!empty($txt) && !is_array($txt)){
            $data['log_description'] = $txt;
            $data['warehouse_id'] = $warehouse;
            $data['biller_id'] = Session::get('user_id');
            $data['log_date'] = $log_date;
            PosLog::create($data);
        }elseif(!empty($txt) && is_array($txt)){
            foreach($txt as $k => $t){
                $data[$k]['log_description'] = $t;
                $data[$k]['warehouse_id'] = $warehouse;
                $data[$k]['biller_id'] = Session::get('user_id');
                $data[$k]['log_date'] = $log_date;
            }
            PosLog::insert($data);
        }
    }

    public static function getLogs($warehouse = null, $log_date = null){
        if($log_date == null){
            $log_date = date('Y-m-d', strtotime('now'));
        }else{
            $log_date = date('Y-m-d', strtotime($log_date));
        }
        if($warehouse == null){
            $warehouse = Session::get('warehouse');
        }
        return PosLog::select([
            'pos_biller_log.*',
            'u.first_name',
            'u.last_name',
        ])
        ->join('users as u', 'u.id', 'pos_biller_log.biller_id')
        ->where('pos_biller_log.warehouse_id', $warehouse)
        ->whereDate('pos_biller_log.log_date', $log_date)
        ->get();
    }


}
