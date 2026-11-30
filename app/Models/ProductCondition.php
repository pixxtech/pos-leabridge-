<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ProductCondition extends Model
{
    use HasFactory;
    protected $table = 'product_condition';

    public static function allConditions(){
        $cached = cache()->remember("all_conditions", Carbon::now()->addDays(365), function(){
            return ProductCondition::all();
        });
        return $cached;

    }
}
