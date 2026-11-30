<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daysheet extends Model
{
    use HasFactory;
    protected $table ="daysheet";
    protected $primaryKey = "daysheet_id";
    protected $fillable = [
        "adjustment_amount",
        "cash_sale",
        "cash_purchase",
        "card_purchase",
        "part_ex",
        "bank_transfer",
        "repair_voucher",
        "credit_notes",
        "cycle_scheme",
        "card_sale",
        "paypal_sale",
        "workshop_sale",
        "total_sale",
        "cash_refund",
        "card_refund",
        "service_sale",
        "wages",
        "cash_in_hand",
        "cash_in_envelope",
        "sales_note",
        "general_note",
        "daysheet_date",
        "opening_amount",
        "closing_amount",
        "cash_total",
        "today_cash",
        "warehouse_id",
    ];

    public $timestamps = false;




}
