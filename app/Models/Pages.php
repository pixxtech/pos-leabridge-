<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pages extends Model
{
    use HasFactory;
    protected $table = "pages";
    protected $fillable = [
        'title',
        'slug',
        'description',
        'featured_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'for_main_menu',
        'for_footer_menu',
        'warehouse',
        'is_custom',
    ];

    public static function all_pages($count)
    {
        $pages = Pages::where('warehouse', Settings::active_warehouse())->paginate($count);
        if($pages->count() > 0){
            return $pages;
        }else{
            return false;
        }
    }
    public static function get_pages_basic_details()
    {
        $pages = Pages::select(['pages.id', 'pages.title', 'pages.slug', 'pages.is_custom', 'pages.created_at', 'pages.updated_at', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'pages.warehouse' )->get();
        if($pages->count() > 0){
            return $pages;
        }else{
            return '';
        }
    }

    public static function get_pages_basic_details_by_warehouse($warehouse)
    {
        $pages = Pages::select(['pages.id', 'pages.title', 'pages.slug', 'pages.is_custom', 'pages.created_at', 'pages.updated_at', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'pages.warehouse' )->where('pages.warehouse', $warehouse)->get();
        if($pages->count() > 0){
            return $pages;
        }else{
            return '';
        }
    }

    public static function get_page_details_by_id($id, $warehouse)
    {   
        //return $id;
        $post = Pages::where('id', $id)->where('warehouse', $warehouse)->first();
        if($post){
            return $post;
        }else{
            return false;
        }
        
    }

    public static function check_slug($slug)
    {
        $count = Pages::where('slug', $slug)->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }

    /******************* Website Functions ******************/
    
    public static function web_all_main_pages()
    {
        $pages = Pages::select(['slug', 'title'])->where('warehouse', Settings::active_warehouse())->where('for_main_menu', '1')->get()->toArray();
        if(count($pages) > 0){
            return $pages;
        }else{
            return false;
        }
    }

    public static function web_all_footer_pages()
    {
        $pages = Pages::select(['slug', 'title'])->where('warehouse', Settings::active_warehouse())->where('for_footer_menu', '1')->get()->toArray();
        if(count($pages) > 0){
            return $pages;
        }else{
            return false;
        }
    }

}
