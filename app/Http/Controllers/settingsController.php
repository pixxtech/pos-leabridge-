<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use App\Models\Warehouse;
use App\Models\Roles;
use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductType;
use File;
use Session;
use Illuminate\Support\Facades\Artisan;
use Image;

class settingsController extends Controller
{
    public function show()
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if ($priv || $is_admin){
                $data['settings'] = Settings::where('id', Settings::web_settings_id())->first();
                $data['countries'] = Country::all();
                $data['warehouses'] = Warehouse::all();
                $data['categories'] = Category::all();
                $data['brands'] = Brand::all();
                $data['types'] = ProductType::all();
                // echo "<pre>";
                // print_r($data['settings']);
                // die();
                return view("admin.settings", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }

    }

    public function sliderPage()
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if ($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['warehouse'] = Settings::active_warehouse();
                $data['slides'] = DB::table('front_slider')->where('warehouse_id', $data['warehouse'])->get()->toArray();
                return view("admin.settings.slider", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function sliderEdit($id, Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if ($priv || $data['is_admin']){
                if(!empty($req->input())){

                    if($req->hasFile('slider_image')){
                        $req->validate([
                            'slider_image' => 'required|image|max:1024'
                        ]);
                        //$ext = $req->file('slider_image')->extension();
                        //$web_data['slider_image'] = $req->file('slider_image')->storeAs('slider', "slide-".Settings::active_warehouse()."-$id.$ext");
                        Image::make($req->file('slider_image'))->resize(1960,475)->encode('webp')->save(storage_path().'/app/slider/slide-'.Settings::active_warehouse().'-'.$id.'.webp', 70);
                        $web_data['slider_image'] = "slider/slide-".Settings::active_warehouse()."-$id.webp";
                    }
                    // return $web_data['slider_image'];
                    $web_data['slider_heading'] = $req->slider_heading;
                    $web_data['slider_subheading'] = $req->slider_subheading;
                    $web_data['slider_tag'] = $req->slider_tag;
                    $web_data['slider_button'] = $req->slider_button;
                    $web_data['slider_button_link'] = $req->slider_button_link;
                    $q = DB::table('front_slider')->where('warehouse_id', Settings::active_warehouse())->where('slider_id', $id)->update($web_data);
                    // return $q;
                    if($q){
                        return back()->with("success", 'Slide Updated');
                    }else{
                        if(!empty($web_data['slider_image'])){
                            return back()->with("success", 'Slide image Updated');
                        }else{
                            return back()->with("error", 'Slide cannot be Updated');
                        }
                    }
                }else{
                    $data['slide'] = DB::table('front_slider')->where('warehouse_id', Settings::active_warehouse())->where('slider_id', $id)->first();
                    if(!empty($data['slide'])){
                        return view("admin.settings.edit_slider", $data);
                    }else{
                        return view("admin.errors.404");
                    }
                }
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function sliderAddPage(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $w = Settings::active_warehouse();
            if(!empty($req->input())){
                $web_data = [];
                if(!empty($req->slide)){
                    $old = DB::table('front_slider')->latest('slider_id')->first();
                    $old_id = $old->slider_id;
                    $old_id++;
                    foreach($req->slide as $k => $s){
                        if(!empty($s['slider_heading'])){
                            //$ext = $s['slider_image']->extension();
                            //$url = $s['slider_image']->storeAs('slider', "slide-$w-$old_id.$ext");
                            Image::make($s['slider_image'])->resize(1960,475)->encode('webp')->save(storage_path().'/app/slider/slide-'.$w.'-'.$old_id.'.webp', 70);
                            $url = "slider/slide-$w-$old_id.webp";
                            if(!empty($url)){
                                $old_id++;
                                $web_data[$k] = [
                                    'slider_heading' => $s['slider_heading'],
                                    'slider_subheading' => $s['slider_subheading'],
                                    'slider_tag' => $s['slider_tag'],
                                    'slider_button' => $s['slider_button'],
                                    'slider_button_link' => $s['slider_button_link'],
                                    'slider_image' => $url,
                                    'warehouse_id' => $w,
                                ];
                            }
                        }

                    }
                    if(!empty($web_data)){
                        $q = DB::table('front_slider')->insert($web_data);
                        if($q){
                            return back()->with("success", "Slides created.");
                        }
                    }else{
                        return back()->with("error", "Slides cannot be created.");
                    }
                }else{
                    return back()->with("error", "Select atleast one image");
                }
            }

            if ($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                return view("admin.settings.add_slider", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    function updateDetails(Request $req){
        if(User::is_login()){
            $req->validate([
                'web_name' => 'required',
                'admin_mail' => 'required|email',
                'admin_phone' => 'required',
                'currency_title' => 'required',
                'currency' => 'required',
                'warehouse' => 'required',
                'country' => 'required|numeric|min:1',
                'state' => 'required|numeric|min:1',
            ]);


            $web_data = array();
            $web_data['web_name'] = $req->web_name;
            $web_data['admin_mail'] = $req->admin_mail;
            $web_data['admin_phone'] = $req->admin_phone;
            $web_data['currency'] = $req->currency;
            $web_data['currency_title'] = $req->currency_title;
            $web_data['warehouse'] = $req->warehouse;
            $web_data['country'] = $req->country;
            $web_data['state'] = $req->state;
            if(!empty( $req->category)){
                $web_data['pos_categories'] = implode(',', $req->category);
            }else{
                $web_data['pos_categories'] = '';
            }

            if(!empty( $req->brand)){
                $web_data['pos_brands'] = implode(',', $req->brand);
            }else{
                $web_data['pos_brands'] = '';
            }

            if(!empty( $req->type)){
                $web_data['pos_types'] = implode(',', $req->type);
            }else{
                $web_data['pos_types'] = '';
            }

            // if(!empty($req->products)){
            //     $web_data['pos_products'] = implode(',', $req->products);
            // }else{
            //     $web_data['pos_products'] = '';
            // }



            if($req->hasFile('admin_logo_light')){
                $req->validate([
                    'admin_logo_light' => 'required|image|max:1024'
                ]);
                $ext = $req->file('admin_logo_light')->extension();
                $web_data['admin_logo_light'] = $req->file('admin_logo_light')->storeAs('logos', $req->warehouse."_admin_logo_light.".$ext);
            }

            if($req->hasFile('admin_logo_dark')){
                $req->validate([
                    'admin_logo_dark' => 'required|image|max:1024'
                ]);
                $ext = $req->file('admin_logo_dark')->extension();
                $web_data['admin_logo_dark'] = $req->file('admin_logo_dark')->storeAs('logos', $req->warehouse."_admin_logo_dark.".$ext);
            }

            if($req->hasFile('admin_logo_small')){
                $req->validate([
                    'admin_logo_small' => 'required|image|max:1024'
                ]);
                $ext = $req->file('admin_logo_small')->extension();
                $web_data['admin_logo_small'] = $req->file('admin_logo_small')->storeAs('logos', $req->warehouse."_admin_logo_small.".$ext);
            }

            if($req->hasFile('frontend_logo')){
                $req->validate([
                    'frontend_logo' => 'required|image|max:1024'
                ]);
                $ext = $req->file('frontend_logo')->extension();
                $web_data['frontend_logo'] = $req->file('frontend_logo')->storeAs('logos', $req->warehouse."_frontend_logo.".$ext);
            }

            if($req->hasFile('favicon')){
                $req->validate([
                    'favicon' => 'required|image|max:128'
                ]);
                $ext = $req->file('favicon')->extension();
                $web_data['favicon'] = $req->file('favicon')->storeAs('logos', $req->warehouse."_favicon.".$ext);
            }

            if(!empty($req->facebook_link)){
                $req->validate(['facebook_link' => 'url']);
                $web_data['facebook_link'] = $req->facebook_link;
            }
            if(!empty($req->twitter_link)){
                $req->validate(['twitter_link' => 'url']);
                $web_data['twitter_link'] = $req->twitter_link;
            }
            if(!empty($req->youtube_link)){
                $req->validate(['youtube_link' => 'url']);
                $web_data['youtube_link'] = $req->youtube_link;
            }
            if(!empty($req->tiktok_link)){
                $req->validate(['tiktok_link' => 'url']);
                $web_data['tiktok_link'] = $req->tiktok_link;
            }
            if(!empty($req->instagram_link)){
                $req->validate(['instagram_link' => 'url']);
                $web_data['instagram_link'] = $req->instagram_link;
            }
            if(!empty($req->google_verification)){
                $web_data['google_verification'] = $req->google_verification;
            }
            if(!empty($req->bing_verification)){
                $web_data['bing_verification'] = $req->bing_verification;
            }

            if(!empty($req->web_address)){
                $web_data['web_address'] = $req->web_address;
            }

            if(!empty($req->meta_description)){
                $web_data['meta_description'] = $req->meta_description;
            }
            if(!empty($req->meta_keywords)){
                $web_data['meta_keywords'] = $req->meta_keywords;
            }

            $query = Settings::update_web_settings($web_data);
            if($query){
                return back()->with("success", "Settings Updated Successfully.");
            }else{
                return back()->with("error", "Cannot be updated.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function sliderDelete($id)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            $file = DB::table('front_slider')->where('slider_id', $id)->first();
            $file_path =  storage_path().'/app/'.str_replace('/', '/', $file->slider_image);
            File::delete($file_path);
            if($priv || $is_admin){
                $query=DB::table('front_slider')->where("slider_id", $id)->delete();
                if($query){
                    return back()->with("success", "Slide has been deleted.");
                }else{
                    return back()->with("error", "Slide not found.");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function cachePage(Request $req)
    {
        if(User::is_login()){
            if(!empty($req->input())){
                if($req->cache_clear == '1'){
                    Artisan::call('cache:clear');
                    Artisan::call('route:cache');
                    Artisan::call('view:cache');
                    Artisan::call('event:cache');
                    Artisan::call('config:cache');
                    return back()->with("success", "Cache Successfully cleared");
                }
            }
            return view("admin.settings.cache");
        }else{
            return redirect('/admin/login');
        }
    }

    public function artisanPage(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            if($is_admin){

                if(!empty($req->input())){
                    $artisan = Artisan::call($req->artisan_command);
                    if($artisan == '0'){
                        return back()->with("success", "Artisan Command Executed");
                    }else{
                        return back()->with("error", "Artisan Command cannot be executed");
                    }

                }
                return view("admin.artisan");
            }else{
                return with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

}

