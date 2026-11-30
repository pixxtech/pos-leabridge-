<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Service;
use App\Http\Controllers\Files;
use Session;

class serviceController extends Controller
{
    //Service Pages for all Pages
    public function allServicePage()
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['all_services'] = Service::get_services_basic_details();
                $data['warehouses'] = Warehouse::all();
            }else{
                $data['all_services'] = Service::get_services_basic_details_by_warehouse(Session::get('warehouse'));
            }

            $priv = Roles::is_allowed('is_view_service', Session::get('role'));

            if($priv || $data['is_admin']){
                return view('admin.service.view_service', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function allServices(Request $req)
    {
        if(User::is_login()){
            $req->validate([
                'warehouse'   => 'required|min:1',
            ]);
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['warehouses'] = Warehouse::all();
            $data['all_services'] = Service::get_services_basic_details_by_warehouse($req->warehouse);

            if($data['is_admin']){
                return view('admin.service.view_service', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }




    public function addServicePage()
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_view_service', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){

                $data['settings'] = Settings::web_settings();
                $data['warehouses'] = Warehouse::all();
                $data['pos_code'] = Service::getNextPosCode();
                // echo $data['pos_code'];
                // die();
                return view('admin.service.add_service', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addService(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_service', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){

                $req->validate([
                    'service_name'   => 'required|max:100',
                    'pos_code'   => 'required|unique:services,pos_code|max:100',
                    'service_price'     => 'required|numeric|min:0',
                    'service_description'   => 'required',
                    'slug'   => 'required',
                    'meta_title'   => 'required',

                ]);
                if($req->hasFile('service_image')){
                    $req->validate([
                        'service_image' => 'image|max:1024'
                    ]);

                    $web_data['service_image'] = Files::saveServiceImage($req->file('service_image'), $req->slug);

                }

                $web_data['service_name'] = $req->service_name;
                $web_data['pos_code']   = $req->pos_code;
                $web_data['service_price']     = $req->service_price;
                $web_data['slug']   = $req->slug;
                if($req->has('warehouse') && $is_admin && $req->warehouse != '0'){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }

                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['service_description']     = $req->service_description;

                $query = Service::create($web_data);
                if($query){
                    return back()->with("success", "Service Added Successfully.");
                }else{
                    return back()->with("error", "Service cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editServicePage($id)
    {
        if(User::is_login()){
            $data = [
                'service'    =>  Service::where('id', $id)->first(),
                'settings'=>Settings::web_settings(),
                'warehouses'=>Warehouse::all(),
            ];
            if(!empty($data['service'])){
                $priv = Roles::is_allowed('is_edit_service', Session::get('role'));
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
                if($priv || $data['is_admin']){
                    return view('admin.service.edit_service', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return view('admin.errors.404');
            }

        }else{
            return redirect('/admin/login');
        }
    }

    public function editService(Request $req)
    {
        $has_err = false;
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_service', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $req->validate([
                    'service_name'   => 'required|max:100',
                    'pos_code'   => 'required|max:100|unique:services,pos_code,'.$req->id,
                    'service_price'     => 'required|numeric|min:0',
                    'service_description'   => 'required',
                    'slug'   => 'required',
                    'meta_title'   => 'required',
                ]);
                if($req->hasFile('service_image')){
                    $req->validate([
                        'service_image' => 'image|max:1024'
                    ]);
                    $web_data['service_image'] = Files::saveServiceImage($req->file('service_image'), $req->slug);
                }

                $web_data['service_name'] = $req->service_name;
                $web_data['pos_code']   = $req->pos_code;
                $web_data['service_price']     = $req->service_price;
                $web_data['slug']   = $req->slug;
                if($req->has('warehouse') && $is_admin && $req->warehouse != '0'){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }
                $web_data['meta_title'] = $req->meta_title;
                $web_data['meta_description'] = $req->meta_description;
                $web_data['meta_keywords'] = $req->meta_keywords;
                $web_data['service_description']     = $req->service_description;

                $query = Service::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Service Updated Successfully.");
                }else{
                    return back()->with("error", "Service cannot be Updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteService($id)
    {
        if(User::is_login()){

            $priv = Roles::is_allowed('is_delete_service', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Service::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Service has been deleted.");
                }else{
                    return back()->with("error", "Service not found.");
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
            $priv = Roles::is_allowed('is_add_service', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));

            if($priv || $is_admin){
                $title = str_replace('/','-',$req->title);
                $title = str_replace('\\','-',$title);
                $slug = Str::slug($title, "-");
                $i = 1;
                $unique_slug = 0;
                while($unique_slug != 1){
                    if(Service::check_slug($slug)){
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
