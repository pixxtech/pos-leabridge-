<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Pages;
use App\Http\Controllers\Files;
use Session;
use Storage;


class pageController extends Controller
{
    public function allPagePage()
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['all_pages'] = Pages::get_pages_basic_details();
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }else{
                $data['all_pages'] = Pages::get_pages_basic_details_by_warehouse(Settings::active_warehouse());
            }
            
            // echo "<pre>";
            // print_r($data['all_pages']);
            // die();

            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            
            if($priv || $data['is_admin']){
                return view('admin.pages.view_page', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function allPages(Request $req)
    {
        if(User::is_login()){
            $req->validate([
                'warehouse'   => 'required|min:1',
            ]);
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['warehouses'] = Warehouse::getAllWarehouses();
            $data['all_pages'] = Pages::get_pages_basic_details_by_warehouse($req->warehouse);

            if($data['is_admin']){
                return view('admin.pages.view_page', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

   
    

    public function addPagePage()
    {
        if(User::is_login()){
            $data = [
                 'settings'=>Settings::first(),
                 'warehouses'=>Warehouse::getAllWarehouses(),
            ];
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.pages.add_page', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function addPage(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){   
                
                $req->validate([
                    'title'   => 'required|max:100',
                    'slug'   => 'required|unique:blog,slug|max:100',
                    'description'   => 'required',
                    'meta_title'   => 'required',

                ]);
                if($req->hasFile('featured_image')){
                    $req->validate([
                        'featured_image' => 'image|max:2048'
                    ]);
                    
                    // $ext = $req->file('featured_image')->extension();
                    // $web_data['featured_image'] = $req->file('featured_image')->storeAs('blog', $req->slug.".".$ext);
                    $web_data['featured_image'] = Files::savePageFeaturedImage($req->file('featured_image'), $req->slug);
                }               

                $web_data['title'] = $req->title;
                $web_data['slug']   = $req->slug;
                if($req->has('warehouse') && $is_admin && $req->warehouse != '0'){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Settings::active_warehouse();
                }
                
                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['description']     = $req->description;
                if(!empty($req->for_main_menu)){
                    $web_data['for_main_menu'] = $req->for_main_menu;
                }else{
                    $web_data['for_main_menu'] = 0;
                }

                if(!empty($req->for_footer_menu)){
                    $web_data['for_footer_menu'] = $req->for_footer_menu;
                }else{
                    $web_data['for_footer_menu'] = 0;
                }

                $query = Pages::create($web_data);
                if($query){
                    return back()->with("success", "Page Added Successfully.");
                }else{
                    return back()->with("error", "Page cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function editPagePage($id)
    {
        if(User::is_login()){
            $data = [
                'page'    =>  Pages::where('id', $id)->first(),
                'settings'=> Settings::first(),
                'warehouses'=> Warehouse::getAllWarehouses(),
            ];
            if(!empty($data['page'])){
                $priv = Roles::is_allowed('is_settings', Session::get('role'));
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
                if($priv || $data['is_admin']){
                    return view('admin.pages.edit_page', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return view('admin.errors.404');
            }
            
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function editPage(Request $req)
    {
        $has_err = false;
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){   
                $req->validate([
                    'title'   => 'required|max:100',
                    'slug'   => 'required|max:100|unique:blog,slug,'.$req->id,
                    'description'   => 'required',
                    'meta_title'   => 'required',
                ]);
                if($req->hasFile('featured_image')){
                    $req->validate([
                        'featured_image' => 'image|max:1024'
                    ]);
                    $ext = $req->file('featured_image')->extension();
                    $web_data['featured_image'] = $req->file('featured_image')->storeAs('blog', $req->slug.".".$ext);
                }    

                $web_data['title'] = $req->title;
                $web_data['slug']   = $req->slug;
                if($req->has('warehouse') && $is_admin && $req->warehouse != '0'){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Settings::active_warehouse();
                }
                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['description']     = $req->description;
                if(!empty($req->for_main_menu)){
                    $web_data['for_main_menu'] = $req->for_main_menu;
                }else{
                    $web_data['for_main_menu'] = 0;
                }

                if(!empty($req->for_footer_menu)){
                    $web_data['for_footer_menu'] = $req->for_footer_menu;
                }else{
                    $web_data['for_footer_menu'] = 0;
                }
                
                $query = Pages::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Page Updated Successfully.");
                }else{
                    return back()->with("error", "Page cannot be Updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function deletePage($id)
    {
        if(User::is_login()){
           
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Pages::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Page has been deleted.");
                }else{
                    return back()->with("error", "Page not found.");
                }
                
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function createSlug(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            
            if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Pages::check_slug($slug)){
                        $unique_slug = 1;
                    }else{
                        $slug = Str::slug($title." ".$i, "-");
                        $i++;
                    }
                }
                
                return $slug;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }


    public function customPageBuilder(Request $req)
    {
        if(!empty($req->input())){
            return $req->input();
        }
        if(User::is_login()){
            $data['settings'] = Settings::first();
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }else{
                $data['warehouse'] = Settings::active_warehouse();
            }
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $latest_id = Pages::latest('id')->first();
                if(empty($latest_id->slug)){
                    $data['page_id'] = $latest_id->id;
                }else{
                    $data['page_id'] = Pages::create()->id;
                }
                return view('admin.pages.custom_page_builder', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }


    public function editcustomPageBuilder($id, Request $req)
    {   
        if(!empty($req->input())){
            return $req->input();
        }
        if(User::is_login()){
            $data['settings'] = Settings::first();
            $data['page'] = Pages::where('id', $id)->first();
            if(!empty($data['page'])){
                $priv = Roles::is_allowed('is_settings', Session::get('role'));
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::getAllWarehouses();
                }else{
                    if($data['page']->warehouse != Settings::active_warehouse()){
                        return back()->with("error", "You are not allowed to access the page.");
                    }
                    $data['warehouse'] = $data['page']->warehouse;
                }
                if($priv || $data['is_admin']){
                    $data['settings'] = Settings::web_settings();
                    $data['page_id'] = $data['page']->id;
                    $data['content'] = Storage::disk('local')->get('page/'.$data['page']->id);
                    
                    return view('admin.pages.custom_page_edit', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return redirect(route('view.page'))->with("error", "Page not found");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }


    public function createCustomPage(Request $req)
    {
        $suc = '';
        $err = '';
        $data = [];

        $page_data = Pages::where('id', $req->page_id)->first();
        if(empty($page_data->slug)){
            $slug = Str::slug($req->page_title, "-");
            $i = 1;
            $unique_slug = 0;
            while($unique_slug != 1){
                if(Pages::check_slug($slug)){
                    $unique_slug = 1;
                }else{
                    $slug = Str::slug($req->page_title." ".$i, "-");
                    $i++;
                }
            }
            $web_data['slug']   = $slug;
        }else{
            $web_data['slug']   = $page_data->slug;
        }
        
        $web_data['title'] = $req->page_title;
        $web_data['warehouse'] = Settings::active_warehouse();

        if(!empty($req->for_main_menu)){
            $web_data['for_main_menu'] = $req->for_main_menu;
        }else{
            $web_data['for_main_menu'] = 0;
        }

        if(!empty($req->for_footer_menu)){
            $web_data['for_footer_menu'] = $req->for_footer_menu;
        }else{
            $web_data['for_footer_menu'] = 0;
        }
        $web_data['meta_title'] = $req->meta_title;
        $web_data['meta_description'] = $req->meta_description;
        $web_data['meta_keywords'] = $req->meta_keywords;

        $web_data['is_custom'] = 1;
        $query = Pages::where('id', $req->page_id)->update($web_data);

        $store_data = $req->page_details.'<style>'.$req->page_styles.'</style>';
        
       
        $exist = Storage::disk('local')->has('page/'.$req->page_id);
        // return $req->input(); 
        $store = Storage::disk('local')->put('page/'.$req->page_id, $store_data);
        
        if($store && $exist){
            $suc .= '<li>Successfully Updated Page.</li>';
        }elseif($store && !$exist){
            $suc .= '<li>Successfully Saved Page.</li>';
        }elseif(!$store && $exist){
            $err .= '<li>Page cannot be updated.</li>';
        }else{
            $err .= '<li>Page cannot be created.</li>';
        }
        
        $data['error'] = $err;
        $data['success'] = $suc;
        return json_encode($data);
    }



}
