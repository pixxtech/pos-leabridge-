<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegisterTiming extends Model
{
    use HasFactory;
    protected $table ="pos_register_timing";
    protected $primaryKey = "register_id";
    protected $fillable = [
        "opening_time",
        "closing_time",
        "opening_amount",
        "closing_amount",
        "opening_diff",
        "daysheet_id",
        "warehouse_id",
        "opening_biller_id",
        "closing_biller_id",
        "cash_in_envelope",
    ];

    public $timestamps = false;




}
