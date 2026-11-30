<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class rolesController extends Controller
{
    
    public function rolePage()
    {
        if(User::is_login()){
            $data = [
                'roles'=>Roles::where("id", "<>", "1")->get()
            ];
            $priv = Roles::is_allowed('is_roles',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($priv){
                return view('admin.roles.view_role', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
    public function addRolePage()
    {
        if(User::is_login()){
            $data = [
                'roles'=>Roles::where("id", "<>", "1")->get()
            ];
            
            $priv = Roles::is_allowed('is_roles',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($priv || $data['is_admin']){
                return view('admin.roles.add_role', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addRole(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_roles',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($priv || $data['is_admin']){
                            
                $req->validate([
                    'title' => 'required|max:100'
                ]);
                foreach($req->input() as $k => $r){
                    if($k != "_token"){
                        $web_data[$k] = $r;
                    }
                    
                }
                $query = Roles::create($web_data);       
                if($query){
                    return back()->with("success", "Role Added Successfully.");
                }else{
                    return back()->with("error", "Role cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editRolePage($id)
    {
        if(User::is_login()){
            $data = [
                'role'    =>  Roles::where('id', $id)->first()
            ];
            $priv = Roles::is_allowed('is_roles',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($priv){
                return view('admin.roles.edit_role', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editRole(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_roles',session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $req->validate([
                    'title' => 'required|max:100'
                ]);
                $roles = new Roles;
                $roles_list = Schema::getColumnListing($roles->getTable());
                $input = $req->input();
                
                
                foreach($roles_list as $r){
                    if($r != 'id'){
                        if(!empty($input[$r])){
                            if($r != 'title'){
                                $web_data[$r] = (int) $input[$r];
                            }else{
                                $web_data[$r] = $input[$r];
                            }
                        }else{
                            $web_data[$r] = 0;
                        }     
                    }
                }

                
                $query = Roles::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Role Updated Successfully.");
                }else{
                    return back()->with("error", "Role cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteRole($id)
    {
        if($id != "1"){
            if(User::is_login()){
                $priv = Roles::is_allowed('is_roles',session('role'));
                if($priv){
                    $query=Roles::where("id", $id)->delete();
                    if($query){
                        return back()->with("success", "Role has been deleted.");
                    }else{
                        return back()->with("error", "Role not found.");
                    }
                    
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return redirect('/admin/login');
            }
        }else{
            return  redirect('/admin/login');
        }
    }
    
}
