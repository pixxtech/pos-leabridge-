<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;
    protected $table = "suppliers";
    public $timestamps = false;
    protected $fillable = [
        'id',
        'supplier_name',
        'supplier_code',
        'supplier_company',
        'supplier_address',
        'supplier_email',
        'supplier_mobile',
        'supplier_phone',
        'supplier_rap_phone',
        'supplier_bank_acc',
        'supplier_bank_title',
        'supplier_image',
        'supplier_vat',
        'marketing_contact',
        'sales_contact',
        'accounts_contact',
    ];

    

}
