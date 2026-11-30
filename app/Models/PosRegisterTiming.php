<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosRegisterTiming extends Model
{
    use HasFactory;
    protected $table = "pos_register_timing";
    public $timestamps = false;
    protected $fillable = [
        'opening_time',
        'closing_time',
        'opening_amount',
        'closing_amount',
        'daysheet_id',
        'warehouse_id',
        'opening_biller_id',
        'closing_biller_id',
        'cash_in_envelope',
    ];
    protected $primaryKey = 'register_id';

    public static function GetAllRegisters($warehouse = 0, $type='all', $date = null){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00', strtotime('today -365 days'));
            $end = date('Y-m-d 23:59:00', strtotime('today'));
        }

        if($type == 'pending' && $warehouse != '0'){
            $registers = PosRegisterTiming::join('warehouse AS w', 'w.id', 'pos_register_timing.warehouse_id')
            ->whereBetween('pos_register_timing.opening_time', [$start, $end])
            ->where('pos_register_timing.warehouse_id', $warehouse)
            ->where('pos_register_timing.closing_time', null)
            ->orderByRaw('pos_register_timing.opening_time DESC')
            ->get();
        }elseif($type == 'completed' && $warehouse != '0'){
            $registers = PosRegisterTiming::join('warehouse AS w', 'w.id', 'pos_register_timing.warehouse_id')
            ->whereBetween('pos_register_timing.opening_time', [$start, $end])
            ->where('pos_register_timing.warehouse_id', $warehouse)
            ->where('pos_register_timing.closing_time', '<>' ,null)
            ->orderByRaw('pos_register_timing.opening_time DESC')
            ->get();
        }elseif($type == 'pending' && $warehouse == '0'){
            $registers = PosRegisterTiming::join('warehouse AS w', 'w.id', 'pos_register_timing.warehouse_id')
            ->whereBetween('pos_register_timing.opening_time', [$start, $end])
            ->where('pos_register_timing.closing_time', null)
            ->orderByRaw('pos_register_timing.opening_time DESC')
            ->get();
        }elseif($type == 'completed' && $warehouse == '0'){
            $registers = PosRegisterTiming::join('warehouse AS w', 'w.id', 'pos_register_timing.warehouse_id')
            ->whereBetween('pos_register_timing.opening_time', [$start, $end])
            ->where('pos_register_timing.closing_time', '<>' ,null)
            ->orderByRaw('pos_register_timing.opening_time DESC')
            ->get();
        }else{
            $registers = PosRegisterTiming::join('warehouse AS w', 'w.id', 'pos_register_timing.warehouse_id')
            ->whereBetween('pos_register_timing.opening_time', [$start, $end])
            ->orderByRaw('pos_register_timing.opening_time DESC')
            ->get();
        }
        
        return $registers;
    }


}
