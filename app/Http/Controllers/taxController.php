<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Roles;
use App\Models\Tax;

class taxController extends Controller
{
    public function viewTax(){
        if(User::is_login()){
            $data = [
                'taxes'=> DB::table('tax')->get(),
            ];
            $priv = Roles::is_allowed('is_tax',session('role'));
            $data['is_admin'] = Roles::is_admin(session('role'));
            if($priv || $data['is_admin']){
                return view('admin.tax.view_tax', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addTax(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_tax',session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $req->validate([
                    'tax_title'    => 'required|max:100',
                    'tax_percent'   => 'required|numeric|min:0|max:100',
                ]);
                $web_data = [
                    'tax_title'  => $req->tax_title,
                    'tax_percent' => $req->tax_percent,
                ];

                $query = Tax::create($web_data);
                if($query){
                    return redirect('/admin/tax');
                }else{
                    return back()->with("error", "Tax Cannot be added");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editTax(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_tax',session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $req->validate([
                    'tax_title'    => 'required|max:100',
                    'tax_percent'   => 'required|numeric|min:0|max:100',
                ]);
                $web_data = [
                    'tax_title'  => $req->tax_title,
                    'tax_percent' => $req->tax_percent,
                ];

                $query = Tax::where('id', $req->tax_id)->update($web_data);
                if($query){
                    return redirect('/admin/tax');
                }else{
                    return back()->with("error", "Tax Cannot be Updated");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteTax($id)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_tax', session('role'));
            $is_admin = Roles::is_admin(session('role'));
            if($priv || $is_admin){
                $query = Tax::where("id", $id)->delete();
                if($query){
                    return back()->with("success", "Tax has been deleted.");
                }else{
                    return back()->with("error", "Tax not found.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }
}
