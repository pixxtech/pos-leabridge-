<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Country extends Model
{
    use HasFactory;
    protected $table = "countries";
    public $timestamps = false;

    public static function all_countries(){
        return cache()->remember("all_countries", Carbon::now()->addDays(1000), function(){
            return Country::all();
        });
    }

}
