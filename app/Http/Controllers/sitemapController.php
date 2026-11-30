<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Blog;
use App\Models\Product;

class sitemapController extends Controller
{
    
    public function blogSitemap()
    {
        $data['posts'] = Blog::where('warehouse', Settings::active_warehouse())->get();
        return response()->view('sitemap.blog_sitemap', $data)->header('Content-Type', 'text/xml');
    }
  

}
