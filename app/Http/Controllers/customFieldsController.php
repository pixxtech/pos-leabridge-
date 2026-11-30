<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\Customer;
use App\Models\Settings;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\CustomerCustomFields;


class customFieldsController extends Controller
{
    public function customFieldsPage()
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin'] || $priv){
                $data['all_fields'] = CustomerCustomFields::get()->toArray();
                return view('admin.pos_settings.custom_fields', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
            
        }
    }

    public function addCustomField(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(session('role'));
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            if($is_admin || $priv){
                            
                $req->validate([
                    'field_name' => 'required|max:100',
                    'field_type' => 'required'
                ]);
                
                $web_data['field_name'] = $req->field_name;
                $web_data['field_type'] = $req->field_type;
                
                if($req->is_text){
                    $web_data['is_text'] = '1';
                }else{
                    $web_data['is_text'] = '0';
                }

                if($req->for_pos){
                    $web_data['for_pos'] = '1';
                }else{
                    $web_data['for_pos'] = '0';
                }
                
                $query = CustomerCustomFields::create($web_data);       
                if($query){
                    return back()->with("success", "Custom Field Added.");
                }else{
                    return back()->with("error", "Custom Field cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addCashPurchaseQuestions(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_settings', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin'] || $priv){

                if(!empty($req->input())){
                    $req->validate([
                        'question_title' => 'required|max:100',
                        'question_type' => 'required'
                    ]);
                    
                    $web_data['question_title'] = $req->question_title;
                    $web_data['question_type'] = $req->question_type;
                    
                    if($req->is_required){
                        $web_data['is_required'] = '1';
                    }else{
                        $web_data['is_required'] = '0';
                    }

                    if($req->for_bike){
                        $web_data['for_bike'] = '1';
                    }else{
                        $web_data['for_bike'] = '0';
                    }

                    $web_data['default_answer'] = $req->default_answer;

                    $query = CustomerCustomFields::create_cash_purchase_question($web_data);       
                    if($query){
                        return back()->with("success", "Question Added.");
                    }else{
                        return back()->with("error", "Question cannot be added.");
                    }
                }

                $data['all_questions'] = CustomerCustomFields::pos_cash_purchase_questions();
                return view('admin.pos_settings.cash_purchase_questions', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
            
        }
    }

}
