<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseTimings extends Model
{
    use HasFactory;
    protected $table = "warehouse_timing";
    protected $fillable = [
        'warehouse_id',
        'sun_opening',
        'sun_closing',
        'mon_opening',
        'mon_closing',
        'tue_opening',
        'tue_closing',
        'wed_opening',
        'wed_closing',
        'thu_opening',
        'thu_closing',
        'fri_opening',
        'fri_closing',
        'sat_opening',
        'sat_closing',
    ];
    public $timestamps = false;
}
