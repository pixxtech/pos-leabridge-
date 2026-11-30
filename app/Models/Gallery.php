<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Gallery extends Model
{
    use HasFactory;
    protected $table ="gallery";
    protected $fillable = [
        'id',
        'is_product',
        'product_id',
        'image_link',
    ];
    public $timestamps = false;

    public static function get_images_of_product($id){
        $images = cache()->remember("get_images_of_product_$id", Carbon::now()->addDays(1000), function() use($id){
            return Gallery::where('product_id', $id)->get();
        });
        if($images->count() > 0){
            return $images;
        }else{
            return false;
        }
    }
}
