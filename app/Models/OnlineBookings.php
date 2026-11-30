<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Storage;
class OnlineBookings extends Model
{
    use HasFactory;
    protected $table = "online_bookings";
    protected $primaryKey = 'booking_id';
    protected $fillable = [
        'booking_code',
        'comments',
        'price',
        'duration',
        'coupon_discount',
        'payment_portion',
        'start_time',
        'end_time',
        'warehouse_id',
    ];

    public static function get_bookings_by_date($warehouse_id, $date = null){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00', strtotime('today'));
            $end = date('Y-m-d 23:59:00', strtotime('today'));
        }

        $bookings = OnlineBookings::where('warehouse_id', $warehouse_id)
            ->whereBetween('start_time', [$start, $end])
            ->get()->toArray();

        foreach ($bookings as $k => $b) {
            $q = Storage::disk('local')->get('online_bookings/'.$b['booking_id']);
            $book_data = json_decode($q, true);
            $bookings[$k] = array_merge($book_data, $bookings[$k]);
        }

        return $bookings;
    }
}
