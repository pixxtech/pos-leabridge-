<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopProducts extends Model
{
    use HasFactory;
    protected $table = "pos_workshop_products";
    protected $fillable = [
        'general_title',
        'item_type',
        'item_type_id',
        'job_id',
        'product_id',
        'variation_id',
        'service_id',
        'is_general_service',
        'is_general_product',
        'general_product_id',
        'quantity',
        'net_unit_price',
        'sub_total',
    ];
    public $timestamps = false;

    public static function get_invoice_product_details($id){
        $data = WorkshopProducts::select([
            'pj.description',
            'pos_workshop_products.*',
            'pos_workshop_products.general_title AS title',
            'pos_workshop_products.net_unit_price AS price'
        ])->leftJoin('pos_workshop_jobs as pj', 'pj.job_id', 'pos_workshop_products.job_id')
        ->where('pos_workshop_products.job_id', $id)->get();
        return $data;
    }

    public static function get_workshop_job_products($id){
        $data = WorkshopProducts::select([
            'pos_workshop_products.*',
            'pos_workshop_products.general_title AS name',
            'pos_workshop_products.net_unit_price AS price'
        ])
        ->where('pos_workshop_products.job_id', $id)
        ->get();
        return $data;
    }
}
