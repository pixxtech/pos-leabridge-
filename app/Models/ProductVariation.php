<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Gallery;
use App\Models\Tax;
use App\Models\Supplier;
use App\Models\Settings;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductVariation extends Model
{
    use HasFactory;
    protected $table = "product_variation";
    protected $primaryKey = 'variation_id';
    protected $fillable = [
        "pos_code",
        "variation_name",
        "product_id",
        "product_weight",
        "frame_size",
        "wheel_size",
        "colour",
        "cost_price",
        "sale_price",
    ];
    public $timestamps = false;


}
