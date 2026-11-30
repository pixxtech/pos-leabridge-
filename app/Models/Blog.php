<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Settings;

class Blog extends Model
{
    use HasFactory;
    protected $table = "blog";
    protected $fillable = [
        'title',
        'slug',
        'description',
        'featured_image',
        'user_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'warehouse',
    ];

    public static function all_posts($count)
    {
        $posts = Blog::where('warehouse', Settings::active_warehouse())->paginate($count);
        if($posts->count() > 0){
            return $posts;
        }else{
            return false;
        }
    }
    public static function get_posts_basic_details()
    {
        $posts = Blog::select(['blog.id', 'blog.title', 'blog.slug', 'u.first_name', 'u.last_name', 'blog.created_at', 'blog.updated_at', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'blog.warehouse' )->join('users AS u','u.id','blog.user_id')->get();
        if($posts->count() > 0){
            return $posts;
        }else{
            return '';
        }
    }

    public static function get_posts_basic_details_by_warehouse($warehouse)
    {
        $posts = Blog::select(['blog.id', 'blog.title', 'blog.slug', 'u.first_name', 'u.last_name', 'blog.created_at', 'blog.updated_at', 'w.warehouse_name'])->join('warehouse AS w', 'w.id', 'blog.warehouse' )->join('users AS u','u.id','blog.user_id')->where('blog.warehouse', $warehouse)->get();
        if($posts->count() > 0){
            return $posts;
        }else{
            return '';
        }
    }

    public static function get_post_details_by_id($id, $warehouse)
    {   
        //return $id;
        $post = Blog::where('id', $id)->where('warehouse', $warehouse)->first();
        if($post){
            return $post;
        }else{
            return false;
        }
        
    }

    public static function check_slug($slug)
    {
        $count = Blog::where('slug', $slug)->get();
        if($count->count() > 0){
            return false;
        }else{
            return true;
        }
    }


}
