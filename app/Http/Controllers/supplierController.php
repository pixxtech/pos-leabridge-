<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\Supplier;

class supplierController extends Controller
{
  
    public function supplierPage()
    {
        if(User::is_login()){
            $data = [
                'suppliers' => Supplier::all(),
                'roles' => Roles::where('id', '<>', '1')->get(),
            ];
            $priv = Roles::is_allowed('is_view_supplier', session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));

            if($priv || $data['is_admin']){
                return view('admin.supplier.view_supplier', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function viewSupplierProfile($id)
    {
        if(User::is_login()){
            
            $data = ['profileData'=>User::user_details_by_id($id)];
            $priv = Roles::is_allowed('is_view_supplier', session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            
            if($priv || $data['is_admin']){
                return view('admin.supplier.view_supplier_profile', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addSupplierPage()
    {
        if(User::is_login()){
            $data = [
                'suppliers' => Supplier::all(),
            ];
            $data['is_admin'] = Roles::is_admin(session('role'));
            $priv = Roles::is_allowed('is_add_supplier', session('role'));
            if($priv || $data['is_admin']){
                return view('admin.supplier.add_supplier', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addSupplier(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            $priv = Roles::is_allowed('is_add_supplier', session('role'));
            
            if($priv || $is_admin){
                if($req->hasFile('supplier_image')){
                    $req->validate([
                        'supplier_image' => 'required|image|max:512'
                    ]);
                }
                $req->validate([
                    'supplier_name'      =>    'required|max:100',
                    'supplier_company'   =>    'filled|max:100',
                    'supplier_code'      =>    'required|unique:suppliers,supplier_code',
                    'supplier_email'     =>    'required|email',
                    'supplier_address'   =>    'required',
                ]);
                

                foreach($req->input() as $k => $r){
                    if($k != "_token"){
                        $web_data[$k] = $r;
                    }   
                }
                if($req->hasFile('supplier_image')){
                    $ext = $req->file('supplier_image')->extension();
                    $web_data['supplier_image'] = $req->file('supplier_image')->storeAs('suppliers', $req->supplier_code.".".$ext);
                } 
                
                
                $query = Supplier::create($web_data);
        
                if($query){
                    return back()->with("success", "Supplier Added Successfully.");
                }else{
                    return back()->with("error", "Supplier cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editSupplierPage($id)
    {
        if($id != "1"){
            if(User::is_login()){
                $data = [
                    'supplier'    =>  Supplier::where('id', $id)->first(),
                    'suppliers'   =>  Supplier::all(),
                ];
                $data['is_admin'] = Roles::is_admin(session('role'));
                $priv = Roles::is_allowed('is_edit_supplier', session('role'));
                if($priv || $data['is_admin']){
                    return view('admin.supplier.edit_supplier', $data);
                }else{
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }else{
                return redirect('/admin/login');
            }
        }else{
            return redirect("/admin/dashboard");
        }
    }

    public function editSupplier(Request $req)
    {
        $imgUrl ="";
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_supplier', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $req->validate([
                    'supplier_name'      =>    'required|max:100',
                    'supplier_company'   =>    'filled|max:100',
                    'supplier_code'      =>    'required|unique:suppliers,supplier_code,'.$req->id,
                    'supplier_email'     =>    'required|email',
                    'supplier_address'   =>    'required',
                ]);
                

                foreach($req->input() as $k => $r){
                    if($k != "_token"){
                        $web_data[$k] = $r;
                    }   
                }
                if($req->hasFile('supplier_image')){
                    $req->validate([
                        'supplier_image' => 'required|image|max:512'
                    ]);
                    $ext = $req->file('supplier_image')->extension();
                    $web_data['supplier_image'] = $req->file('supplier_image')->storeAs('suppliers', $req->supplier_code.".".$ext);
                }               
                
                $query = Supplier::where('id', $req->id)->update($web_data);
                if($query){
                    return back()->with("success", "Supplier Updated Successfully.");
                }else{
                    return back()->with("error", "Supplier cannot be updated.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteSupplier($id)
    {
        if(User::is_login()){
           
            $priv = Roles::is_allowed('is_delete_supplier', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $query=Supplier::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Supplier has been deleted.");
                }else{
                    return back()->with("error", "Supplier not found.");
                }
                
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
}
