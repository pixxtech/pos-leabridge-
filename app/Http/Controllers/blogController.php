<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Blog;
use Session;


class blogController extends Controller
{
    //Blog Pages for all Posts
    public function allPostPage()
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['all_posts'] = Blog::get_posts_basic_details();
                $data['warehouses'] = Warehouse::getAllWarehouses();
            }else{
                $data['all_posts'] = Blog::get_posts_basic_details_by_warehouse(Session::get('warehouse'));
            }
                
            $priv = Roles::is_allowed('is_view_post', Session::get('role'));
            
            if($priv || $data['is_admin']){
                return view('admin.blog.view_post', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function allPosts(Request $req)
    {
        if(User::is_login()){
            $req->validate([
                'warehouse'   => 'required|min:1',
            ]);
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['warehouses'] = Warehouse::getAllWarehouses();
            $data['all_posts'] = Blog::get_posts_basic_details_by_warehouse($req->warehouse);

            if($data['is_admin']){
                return view('admin.blog.view_post', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

   
    

    public function addPostPage()
    {
        if(User::is_login()){
            $data = [
                 'settings'=>Settings::first(),
                 'warehouses'=>Warehouse::getAllWarehouses(),
            ];
            $priv = Roles::is_allowed('is_view_post', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                return view('admin.blog.add_post', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function addPost(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_post', Session::get('role'));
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
                    $ext = $req->file('featured_image')->extension();
                    $web_data['featured_image'] = $req->file('featured_image')->storeAs('blog', $req->slug.".".$ext);
                }               

                $web_data['title'] = $req->title;
                $web_data['slug']   = $req->slug;
                if($req->has('warehouse') && $is_admin && $req->warehouse != '0'){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }
                
                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['description']     = $req->description;
                $web_data['user_id']     = Session::get('user_id');

                $query = Blog::create($web_data);
                if($query){
                    return back()->with("success", "Post Added Successfully.");
                }else{
                    return back()->with("error", "Post cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function editPostPage($id)
    {
        if(User::is_login()){
            $data = [
                'post'    =>  Blog::where('id', $id)->first(),
                'settings'=>Settings::first(),
                'warehouses'=>Warehouse::getAllWarehouses(),
            ];
            if(!empty($data['post'])){
                $priv = Roles::is_allowed('is_edit_post', Session::get('role'));
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
                if($priv || $data['is_admin']){
                    return view('admin.blog.edit_post', $data);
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

    public function editPost(Request $req)
    {
        $has_err = false;
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_post', Session::get('role'));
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
                    $web_data['warehouse'] = Session::get('warehouse');
                }
                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['description']     = $req->description;
                
                $query = Blog::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Post Updated Successfully.");
                }else{
                    return back()->with("error", "Post cannot be Updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function deletePost($id)
    {
        if(User::is_login()){
           
            $priv = Roles::is_allowed('is_delete_post', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Blog::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Post has been deleted.");
                }else{
                    return back()->with("error", "Post not found.");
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
            $priv = Roles::is_allowed('is_add_post', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            
            if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Blog::check_slug($slug)){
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
}
