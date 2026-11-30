<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Brand;
use App\Http\Controllers\Files;

class brandController extends Controller
{
    public function brandPage()
    {
        if(User::is_login()){
            $data = ['brands'=>Brand::orderByRaw('brand_name ASC')->get()];
            $priv = Roles::is_allowed('is_view_brand', session('role'));
            if($priv){
                return view('admin.brand.view_brand', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    public function addBrandPage()
    {
        if(User::is_login()){
            $data = [
                'brands'=>Brand::orderByRaw('brand_name ASC')->get()
            ];
            $priv = Roles::is_allowed('is_add_brand', session('role'));
            if($priv){
                return view('admin.brand.add_brand', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addbrand(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_brand', session('role'));
            
            if($priv){
                
                
                $req->validate([
                    'brand_name' => 'required|max:100',
                    'slug' => 'required|max:100',
                ]);

                if($req->hasFile('brand_image')){
                    $req->validate([
                        'brand_image' => 'required|image|max:1024'
                    ]);
                    //$ext = $req->file('brand_image')->extension();
                    //$img = Image::make($req->file('brand_image'))->resize(150,150)->encode('webp')->save(storage_path().'/app/brand/'.$req->slug.'.webp', 70);

                    //$web_data['brand_image'] = 'brand/'. $req->slug.".webp";
                    $web_data['brand_image'] = Files::saveBrandImage($req->file('brand_image'), $req->slug);
                }
                
                $web_data['brand_name'] = $req->brand_name;
                $web_data['slug'] = $req->slug;
                if($req->has('for_website')){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }
                $query = Brand::create($web_data);
        
                if($query){
                    return back()->with("success", "Brand Added Successfully.");
                }else{
                    return back()->with("error", "Brand cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addInstantBrand(Request $req)
    {
        if(User::is_login()){
                $req->validate([
                    'brand_name' => 'required|max:100',
                    'slug' => 'required|max:100',
                ]);
                $web_data['brand_name'] = $req->brand_name;
                $web_data['slug'] = $req->slug;
                $query = Brand::create($web_data);
                $brands = Brand::orderByRaw('brand_name ASC')->get();
                $data = '';
                foreach ($brands as $k => $v) {
                    $data .= '<option value="'.$v->id.'">'.$v->brand_name.'</option>';
                }
                return $data;
        }
    }

    public function editBrandPage($id)
    {
        if(User::is_login()){
            $data = [
                'brand'   =>  Brand::where('id', $id)->first(),
                'brands'  =>  Brand::orderByRaw('brand_name ASC')->get()
            ];
            $priv = Roles::is_allowed('is_edit_brand', session('role'));
            if($priv){
                return view('admin.brand.edit_brand', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editBrand(Request $req)
    {
        $imgUrl = "";
        if(User::is_login()){
            
            $priv = Roles::is_allowed('is_edit_brand', session('role'));
            
            if($priv){
                if($req->hasFile('brand_image')){
                    $req->validate([
                        'brand_image' => 'required|image|max:1024'
                    ]);
                    // $img = Image::make($req->file('brand_image'))->resize(150,150)->encode('webp')->save(storage_path().'/app/brand/'.$req->slug.'.webp', 70);
                    // $web_data['brand_image'] = 'brand/'. $req->slug.".webp";
                    $web_data['brand_image'] = Files::saveBrandImage($req->file('brand_image'), $req->slug);
                    // $ext = $req->file('brand_image')->extension();
                    // $web_data['brand_image'] = $req->file('brand_image')->storeAs('brand', $req->slug.".".$ext);
                }
                
                $req->validate([
                    'brand_name' => 'required|max:100',
                    'slug' => 'required|max:100',
                ]);
                
                $web_data['brand_name'] = $req->brand_name;
                $web_data['slug'] = $req->slug;
                if($req->has('for_website')){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }
                $query = Brand::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Brand Updated Successfully.");
                }else{
                    return back()->with("error", "Brand cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deletebrand($id)
    {
        if(User::is_login()){
            
            
            $priv = Roles::is_allowed('is_delete_brand', session('role'));
            
            if($priv){
                $qu=Brand::where("id", $id)->delete();
                if($qu){
                    return back()->with("success", "Brand has been deleted.");
                }else{
                    return back()->with("error", "Brand not found.");
                }
                
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function createSlug(Request $req)
    {
        if(User::is_login()){
            // $priv = Roles::is_allowed('is_add_brand', session('role'));
            // $is_admin = Roles::is_admin(session('role'));
            
            // if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Brand::check_slug($slug)){
                        $unique_slug = 1;
                    }else{
                        $slug = Str::slug($title." ".$i, "-");
                        $i++;
                    }
                }
                
                return $slug;
            // }else{
            //     return false;
            // }
        }else{
            return false;
        }
    }
}
