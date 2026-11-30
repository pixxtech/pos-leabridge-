<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Category;

class categoryController extends Controller
{
    //
    public function categoryPage()
    {
        if(User::is_login()){
            $data = ['categories'=>Category::orderByRaw('category_name ASC')->get()];
            $priv = Roles::is_allowed('is_view_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                return view('admin.category.view_category', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    public function addCategoryPage()
    {
        if(User::is_login()){
            $data = [
                'categories'=>Category::orderByRaw('category_name ASC')->get()
            ];
            $priv = Roles::is_allowed('is_add_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                return view('admin.category.add_category', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addCategory(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                if($req->hasFile('category_image')){
                    $req->validate([
                        'category_image' => 'required|image|max:1024'
                    ]);
                    // $ext = $req->file('category_image')->extension();
                    // $web_data['category_image'] = $req->file('category_image')->storeAs('category', $req->slug.".".$ext);
                    $img = Image::make($req->file('category_image'))->resize(150,150)->encode('webp')->save(storage_path().'/app/category/'.$req->slug.'.webp', 70);
                    $web_data['category_image'] = 'category/'. $req->slug.".webp";
                }
                
                $req->validate([
                    'category_name' => 'required|max:100',
                    'slug' => 'required',
                ]);
                
                $web_data['category_name'] = $req->category_name;
                $web_data['category_parent'] = $req->category_parent;
                $web_data['slug'] = $req->slug;
                if($req->has('for_website')){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }
                $query = Category::create($web_data);
        
                if($query){
                    return back()->with("success", "Category Added Successfully.");
                }else{
                    return back()->with("error", "Category cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addInstantCategory(Request $req)
    {
        if(User::is_login()){
            // $priv = Roles::is_allowed('is_add_category', session('role'));
            // $is_admin = Roles::is_admin(session('role'));
            // if($priv || $is_admin){               
                $req->validate([
                    'category_name' => 'required|max:100',
                    'slug' => 'required',
                ]);
                $web_data['category_name'] = $req->category_name;
                $web_data['slug'] = $req->slug;
                $query = Category::create($web_data);
                $categories = Category::all_categories();
                $data = '';
                foreach ($categories as $k => $v) {
                    $data .= '<option value="'.$v->category_id.'">'.$v->category_name.'</option>';
                }
                return $data;
            // }else{
            //     return 'without login';
            // }
        }
    }

    public function editCategoryPage($id)
    {
        if(User::is_login()){
            $data = [
                'category'    =>  Category::where('category_id', $id)->first(),
                'categories'=>Category::orderByRaw('category_name ASC')->get()
            ];
            $priv = Roles::is_allowed('is_edit_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                return view('admin.category.edit_category', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editCategory(Request $req)
    {
        $imgUrl ="";
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                if($req->hasFile('category_image')){
                    $req->validate([
                        'category_image' => 'required|image|max:1024'
                    ]);
                    // $ext = $req->file('category_image')->extension();
                    // $web_data['category_image'] = $req->file('category_image')->storeAs('category', $req->slug.".".$ext);

                    $img = Image::make($req->file('category_image'))->resize(150,150)->encode('webp')->save(storage_path().'/app/category/'.$req->slug.'.webp', 70);
                    $web_data['category_image'] = 'category/'. $req->slug.".webp";
                }
                
                $req->validate([
                    'category_name' => 'required|max:100',
                    'slug' => 'required',
                ]);
                
                $web_data['category_name'] = $req->category_name;
                $web_data['category_parent'] = $req->category_parent;
                $web_data['slug'] = $req->slug;
                if($req->has('for_website')){
                    $web_data['for_website'] = $req->for_website;
                }else{
                    $web_data['for_website'] = '0';
                }
                $query = Category::where('category_id', $req->category_id)->update($web_data);
                if($query){
                    return back()->with("success", "Category Updated Successfully.");
                }else{
                    return back()->with("error", "Category cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteCategory($id)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_delete_category', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $cat=Category::where("category_id", $id)->delete();
                if($cat){
                    return back()->with("success", "Category has been deleted.");
                }else{
                    return back()->with("error", "Category not found.");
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
            // $priv = Roles::is_allowed('is_add_category', session('role'));
            // $is_admin = Roles::is_admin(session('role'));
            // if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Category::check_slug($slug)){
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
