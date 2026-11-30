<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\Models\PosCustomers;
use App\Models\Settings;
use App\Models\User;
use App\Models\Roles;
use App\Models\Warehouse;
use App\Models\CustomerCustomFields;
use App\Models\CashPurchases;
use App\Models\PartEx;
use App\Models\EmailsLog;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Files;
use Illuminate\Support\Facades\DB;


class posCustomersController extends Controller
{
    public function customerPage(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_view_customers', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
                if(!empty($req->input())){
                    $data['all_customers'] = PosCustomers::get_pos_customers($req->warehouse);
                }
                return view('admin.customers.all_customers', $data);
            }elseif($priv){
                $data['all_customers'] = PosCustomers::get_pos_customers();
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }

        }
    }


    public function posCustomerRegistrationForm(Request $req)
    {
        //$priv = Roles::is_allowed('is_pos', Session::get('role'));
        $data['is_pos_multi_warehouse'] = Roles::is_allowed('is_pos_multi_warehouse', Session::get('role'));
        $data['is_admin'] = Roles::is_admin(Session::get('role'));
        if($data['is_admin'] || $data['is_pos_multi_warehouse']){
            if(empty($req->step_1) && empty($req->step_2)){
                $data['warehouses'] = Warehouse::all();
                return view('pos.pos_customers.initial_registration', $data);
            }
            $w = Warehouse::where('id', $req->warehouse)->first();
            if(empty($w)){
                return back()->with('error', 'Select a correct warehouse');
            }
            $data['warehouse']  = $w->toArray();
        }else{
            $data['warehouse']  = Warehouse::warehouse_details(Session::get('warehouse'));
        }
        $data['settings'] = Settings::web_settings();


        $data['custom_fields']  = CustomerCustomFields::all_active_fields();
        //if($data['is_admin'] || $priv){
        if(!empty($req->input()) && !empty($req->step_2)){
            $req->validate([
                'customer_name'      =>  'required',
                'customer_email'     =>  'required|email',
                'customer_address'   =>  'required',
            ]);

            $query = PosCustomers::save_customers($req, 1);
            if($query){
                return back()->with('success', 'Successfully Regsitered');
            }else{
                return back()->with('error', 'Cannot be Registered');
            }

        }else{
            return view('pos.pos_customers.customer_registration_form', $data);
        }

                // echo "<pre>";
                // print_r($data['all_customers']);
                // die();

        //}
    }

    public function posCashPurchaseForm(Request $req)
    {
        $data['is_pos_multi_warehouse'] = Roles::is_allowed('is_pos_multi_warehouse', Session::get('role'));
        $data['is_admin'] = Roles::is_admin(Session::get('role'));
        if($data['is_admin'] || $data['is_pos_multi_warehouse']){
            if(empty($req->step_1) && empty($req->step_2)){
                $data['warehouses'] = Warehouse::all();
                return view('pos.pos_customers.initial_cash_purchase', $data);
            }
            $w = Warehouse::where('id', $req->warehouse)->first();
            if(empty($w)){
                return back()->with('error', 'Select a correct warehouse');
            }
            $data['warehouse']  = $w->toArray();
        }else{
            $data['warehouse']  = Warehouse::warehouse_details(Session::get('warehouse'));
        }
        $data['settings'] = Settings::web_settings();


        $data['custom_fields']  = CustomerCustomFields::all_active_fields();
        $data['bike_questions']  = CustomerCustomFields::get_cash_purchase_bike_questions();
        $data['bike_questions_files']  = CustomerCustomFields::get_cash_purchase_bike_questions(true);

        $data['other_questions']  = CustomerCustomFields::get_cash_purchase_other_questions();
        $data['other_questions_files']  = CustomerCustomFields::get_cash_purchase_other_questions(true);



        if(!empty($req->input()) && !empty($req->step_2)){
            $req->validate([
                'customer_name'      =>  'required',
                'customer_email'     =>  'required|email',
                'customer_address'   =>  'required',
            ]);

            // echo "<pre>";
            // print_r($req->input());
            // die();
            if($req->already_customer == "0" && $req->customer_id == "0"){
                $query = PosCustomers::save_customers($req, 0, 1);
                $customer_id = $query->id;
            }else{
                // $query = true;
                $customer_id = $req->customer_id;
                $query = PosCustomers::where('id', $customer_id)->update(['is_cash_purchase' => '1']);
            }

            if($query){
                $cash_purchase['is_bike'] = (int) $req->is_bike;
                $cash_purchase['cash_purchase_description'] = $req->cash_purchase_description;
                $cash_purchase['customer_id'] = $customer_id;
                $cash_purchase['warehouse_id'] = $req->warehouse;
                $cash_purchase['legal_owner'] = (int) $req->legal_owner;
                if(!empty($req->cash_purchase_date)){
                    $cash_purchase['cash_purchase_time'] = $req->cash_purchase_date;    
                }
                $q = CashPurchases::create($cash_purchase);
                if($q){
                    $all_questions = CustomerCustomFields::get_cash_purchase_all_questions();
                    $all_files = CustomerCustomFields::get_cash_purchase_all_questions(true);
                    $cash_purchase_questions = array();
                    $i = 0;
                    foreach($all_questions as $k => $ques){
                        $cash_purchase_questions[$i]['cash_purchase_id'] = $q->id;
                        $cash_purchase_questions[$i]['question_id'] = $ques->question_id;
                        $cash_purchase_questions[$i]['customer_id'] = $customer_id;
                        if(!empty($req->question[$ques->question_id])){
                            $cash_purchase_questions[$i]['question_answer'] = $req->question[$ques->question_id];
                        }else{
                            $cash_purchase_questions[$i]['question_answer'] = '';
                        }
                        $i++;
                    }

                    foreach($all_files as $k => $file){
                        $cash_purchase_questions[$i]['cash_purchase_id'] = $q->id;
                        $cash_purchase_questions[$i]['question_id'] = $file->question_id;
                        $cash_purchase_questions[$i]['customer_id'] = $customer_id;
                        if(isset($req->question_file[$file->question_id])){
                            $name = 'cash_purchase_c_'.$customer_id.'q_'.$file->question_id.'cp_'.$q->id;
                            $file_path = Files::saveFile($req->question_file[$file->question_id], 'cash-purchase', $name);
                            if(!empty($file_path)){
                                $cash_purchase_questions[$i]['question_answer'] = $file_path;
                            }else{
                                $cash_purchase_questions[$i]['question_answer'] = '';
                            }
                        }else{
                            $cash_purchase_questions[$i]['question_answer'] = '';
                        }


                        $i++;
                    }
                    // echo '<pre>';
                    // print_r($all_files);
                    // die();
                    CustomerCustomFields::cash_purchase_answers_save($cash_purchase_questions);
                    return back()->with(['success'=>'Successfully Regsitered', 'cash_purchase_id' => $q->id, 'customer_name' => $req->customer_name]);

                }else{
                    //PosCustomers::where('id', $customer_id)->delete();
                    return back()->with('error', 'Cannot be Registered');
                }
            }else{
                return back()->with('error', 'Cannot be Registered');
            }

        }else{
            return view('pos.pos_customers.cash_purchase_form', $data);
        }


    }

    public function posPartExForm(Request $req)
    {
        $data['is_pos_multi_warehouse'] = Roles::is_allowed('is_pos_multi_warehouse', Session::get('role'));
        $data['is_admin'] = Roles::is_admin(Session::get('role'));
        if($data['is_admin'] || $data['is_pos_multi_warehouse']){
            if(empty($req->step_1) && empty($req->step_2)){
                $data['warehouses'] = Warehouse::all();
                return view('pos.pos_customers.initial_part_ex', $data);
            }
            $w = Warehouse::where('id', $req->warehouse)->first();
            if(empty($w)){
                return back()->with('error', 'Select a correct warehouse');
            }
            $data['warehouse']  = $w->toArray();
        }else{
            $data['warehouse']  = Warehouse::warehouse_details(Session::get('warehouse'));
        }
        $data['settings'] = Settings::web_settings();


        $data['custom_fields']  = CustomerCustomFields::all_active_fields();
        $data['bike_questions']  = CustomerCustomFields::get_cash_purchase_bike_questions();
        $data['bike_questions_files']  = CustomerCustomFields::get_cash_purchase_bike_questions(true);

        $data['other_questions']  = CustomerCustomFields::get_cash_purchase_other_questions();
        $data['other_questions_files']  = CustomerCustomFields::get_cash_purchase_other_questions(true);



        if(!empty($req->input()) && !empty($req->step_2)){
            $req->validate([
                'customer_name'      =>  'required',
                'customer_email'     =>  'required|email',
                'customer_address'   =>  'required',
            ]);

            // echo "<pre>";
            // print_r($req->input());
            // die();
            if($req->already_customer == "0" && $req->customer_id == "0"){
                $query = PosCustomers::save_customers($req, 1, 0, 1);
                $customer_id = $query->id;
            }else{
                $query = true;
                $customer_id = $req->customer_id;
                PosCustomers::where('id', $customer_id)->update(['is_part_ex' => '1', 'is_general' => '1']);
            }

            if($query){
                $part_ex['is_bike'] = (int) $req->is_bike;
                $part_ex['part_ex_description'] = $req->part_ex_description;
                $part_ex['customer_id'] = $customer_id;
                $part_ex['warehouse_id'] = $req->warehouse;
                $part_ex['legal_owner'] = (int) $req->legal_owner;

                $q = PartEx::create($part_ex);
                if($q){
                    $all_questions = CustomerCustomFields::get_cash_purchase_all_questions();
                    $all_files = CustomerCustomFields::get_cash_purchase_all_questions(true);
                    $part_ex_questions = array();
                    $i = 0;
                    foreach($all_questions as $k => $ques){
                        $part_ex_questions[$i]['part_ex_id'] = $q->id;
                        $part_ex_questions[$i]['question_id'] = $ques->question_id;
                        $part_ex_questions[$i]['customer_id'] = $customer_id;
                        if(!empty($req->question[$ques->question_id])){
                            $part_ex_questions[$i]['question_answer'] = $req->question[$ques->question_id];
                        }else{
                            $part_ex_questions[$i]['question_answer'] = '';
                        }
                        $i++;
                    }

                    foreach($all_files as $k => $file){
                        $part_ex_questions[$i]['part_ex_id'] = $q->id;
                        $part_ex_questions[$i]['question_id'] = $file->question_id;
                        $part_ex_questions[$i]['customer_id'] = $customer_id;
                        if(isset($req->question_file[$file->question_id])){
                            $name = 'part_ex_c_'.$customer_id.'q_'.$file->question_id.'pe_'.$q->id;
                            $file_path = Files::saveFile($req->question_file[$file->question_id], 'part-ex', $name);
                            if(!empty($file_path)){
                                $part_ex_questions[$i]['question_answer'] = $file_path;
                            }else{
                                $part_ex_questions[$i]['question_answer'] = '';
                            }
                        }else{
                            $part_ex_questions[$i]['question_answer'] = '';
                        }


                        $i++;
                    }
                    // echo '<pre>';
                    // print_r($all_files);
                    // die();
                    CustomerCustomFields::part_ex_answers_save($part_ex_questions);
                    return back()->with(['success'=>'Successfully Regsitered', 'part_ex_id' => $q->id, 'customer_name' => $req->customer_name]);

                }else{
                    //PosCustomers::where('id', $customer_id)->delete();
                    return back()->with('error', 'Cannot be Registered');
                }
            }else{
                return back()->with('error', 'Cannot be Registered');
            }

        }else{
            return view('pos.pos_customers.part_ex_form', $data);
        }


    }


    public function addInstantCustomer(Request $req)
    {

        if(User::is_login()){
            if(!empty($req->input())){
                $req->validate([
                    'customer_name'      =>  'required',
                    'customer_email'     =>  'required|email|unique:pos_customers,customer_email',
                    // 'customer_address'   =>  'required',
                ]);
                $query = PosCustomers::save_customers($req, 1);
                if($query){
                    return $query;
                }else{
                    return false;
                }

            }else{

                return false;
            }

        }
    }

    public function customerInterfaceLinks(Request $req)
    {   $data['is_admin'] = Roles::is_admin(Session::get('role'));
        if($data['is_admin']){
            if(!empty($req->input()) && isset($req->warehouse)){
                $req->validate([
                    'warehouse'      =>  'required|numeric|min:0',
                ]);
                $has_cache = viewsController::has_view_cache_warehouse($req->warehouse, 'pos.pos_customers.customer_interface_links');

                if($has_cache == true){
                    return viewsController::cached_view_warehouse($req->warehouse, '', 'pos.pos_customers.customer_interface_links', '10');
                }else{
                    $data['warehouse'] = Warehouse::warehouse_details($req->warehouse);
                    if(empty($data['warehouse'])){
                        return redirect(route('customer.interface.links'));
                    }
                    return viewsController::cached_view_warehouse($req->warehouse, $data, 'pos.pos_customers.customer_interface_links', '10');
                    //return view('pos.pos_customers.customer_interface_links', $data);
                }
                // echo "<pre>";
                // print_r($req->input());
                // die();


            }else{
                if(User::is_login()){
                    $data['warehouses'] = Warehouse::all();
                    $data['form_url'] = route('customer.interface.links');
                    return view('pos.pos_customers.initial_warehouse_select', $data);
                }else{
                    return redirect(route('admin.dashboard'));
                }
            }
        }else{
            $has_cache = viewsController::has_view_cache_warehouse(Session::get('warehouse'), 'pos.pos_customers.customer_interface_links');

            if($has_cache == true){
                return viewsController::cached_view_warehouse(Session::get('warehouse'), '', 'pos.pos_customers.customer_interface_links', '10');
            }else{
                $data['warehouse'] = Warehouse::warehouse_details(Session::get('warehouse'));
                if(empty($data['warehouse'])){
                    return redirect(route('customer.interface.links'));
                }
                return viewsController::cached_view_warehouse(Session::get('warehouse'), $data, 'pos.pos_customers.customer_interface_links', '10');
                //return view('pos.pos_customers.customer_interface_links', $data);
            }
        }
    }

    public function customerInterface(Request $req)
    {
        if(!empty($req->input()) && isset($req->warehouse)){
            $req->validate([
                'warehouse'      =>  'required|numeric|min:0',
            ]);
            $data['warehouse'] = Warehouse::warehouse_details($req->warehouse);
            if(isset($req->email) && filter_var($req->email, FILTER_VALIDATE_EMAIL)){
                $data['email'] = $req->email;
            }
            return view('pos.pos_customers.customer_interface', $data);

        }else{
            return view('admin.errors.404');
            // $data['warehouses'] = Warehouse::all();
            // $data['form_url'] = route('customer.interface.links');
            // return view('pos.pos_customers.initial_warehouse_select', $data);
        }
    }
    public function customerInterface2(Request $req)
    {
        if(!empty($req->input()) && isset($req->warehouse)){
            $req->validate([
                'warehouse'      =>  'required|numeric|min:0',
            ]);
            $data['warehouse'] = Warehouse::warehouse_details($req->warehouse);
            if(isset($req->email) && filter_var($req->email, FILTER_VALIDATE_EMAIL)){
                $data['email'] = $req->email;
            }
            return view('pos.pos_customers.customer_interface2', $data);

        }else{
            return view('admin.errors.404');
            // $data['warehouses'] = Warehouse::all();
            // $data['form_url'] = route('customer.interface.links');
            // return view('pos.pos_customers.initial_warehouse_select', $data);
        }
    }

    public function loadCustomerForm(Request $req)
    {
        if(!empty($req->input()) && isset($req->warehouse)){
            $req->validate([
                'warehouse'      =>  'required|numeric|min:0',
                'email'      =>  'required|email',
                'form'      =>  'required',
            ]);
            $data['warehouse'] = Warehouse::warehouse_details($req->warehouse);
            $data['settings'] = Settings::web_settings();
            $data['custom_fields']  = CustomerCustomFields::all_active_fields();
            $data['bike_questions']  = CustomerCustomFields::get_cash_purchase_bike_questions();
            $data['bike_questions_files']  = CustomerCustomFields::get_cash_purchase_bike_questions(true);
            $data['other_questions']  = CustomerCustomFields::get_cash_purchase_other_questions();
            $data['other_questions_files']  = CustomerCustomFields::get_cash_purchase_other_questions(true);

            $data['form_type'] = $req->form;
            $data['email'] = $req->email;
            $data['customer'] = PosCustomers::where('customer_email', $req->email)->where('warehouse', $req->warehouse)->first();

            if($req->form == 'service'){
                if(!empty($data['customer'])){
                    $result['status'] = 'already-register';
                    $result['msg'] = 'Your email is already register with us. <br><br>You can give your email address to the biller to proceed. <br><br>Or you can register with a new email address.';
                    return $result;
                }
            }

            $result['view'] = view('pos.pos_customers.customer_interface_forms', $data)->render();
            if(empty($result['view'])){
                $result['status'] = 'error';
                $result['msg'] = 'Could not proceed with the registration.';
            }else{
                $result['status'] = 'success';
                $result['msg'] = 'Fill out the registration form';
            }
            return $result;

        }else{
            $result['status'] = 'error';
            $result['msg'] = 'Could not proceed with the registration.';
            return $result;

        }
    }

    public function submitLoadCustomerForm(Request $req)
    {
        // echo "<pre>";
        // print_r($req->input());
        // die();
        if($req->form_type == 'service'){
            $query = PosCustomers::save_customers($req, 1);
            if($query){
                $result['status'] = 'success';
                $result['msg'] = 'Successfully Register';
                $result['type'] = 'service';
                return $result;
            }else{
                $result['status'] = 'error';
                $result['msg'] = 'Could not proceed with the registration.';
                return $result;
            }

        }elseif($req->form_type == 'cash-purchase'){
            if($req->already_customer == "0" && $req->customer_id == "0"){
                $query = PosCustomers::save_customers($req, 0, 1);
                $customer_id = $query->id;
            }else{
                $customer_id = $req->customer_id;
                $query = PosCustomers::where('id', $customer_id)->update(['is_cash_purchase' => '1']);
            }

            if($query){
                $cash_purchase['is_bike'] = (int) $req->is_bike;
                $cash_purchase['cash_purchase_description'] = $req->cash_purchase_description;
                $cash_purchase['customer_id'] = $customer_id;
                $cash_purchase['warehouse_id'] = $req->warehouse;
                $cash_purchase['legal_owner'] = (int) $req->legal_owner;

                $q = CashPurchases::create($cash_purchase);
                if($q){
                    $all_questions = CustomerCustomFields::get_cash_purchase_all_questions();
                    $all_files = CustomerCustomFields::get_cash_purchase_all_questions(true);
                    $cash_purchase_questions = array();
                    $i = 0;
                    foreach($all_questions as $k => $ques){
                        $cash_purchase_questions[$i]['cash_purchase_id'] = $q->id;
                        $cash_purchase_questions[$i]['question_id'] = $ques->question_id;
                        $cash_purchase_questions[$i]['customer_id'] = $customer_id;
                        if(!empty($req->question[$ques->question_id])){
                            $cash_purchase_questions[$i]['question_answer'] = $req->question[$ques->question_id];
                        }else{
                            $cash_purchase_questions[$i]['question_answer'] = '';
                        }
                        $i++;
                    }

                    foreach($all_files as $k => $file){
                        $cash_purchase_questions[$i]['cash_purchase_id'] = $q->id;
                        $cash_purchase_questions[$i]['question_id'] = $file->question_id;
                        $cash_purchase_questions[$i]['customer_id'] = $customer_id;
                        if(isset($req->question_file[$file->question_id])){
                            $name = 'cash_purchase_c_'.$customer_id.'q_'.$file->question_id.'cp_'.$q->id;
                            $file_path = Files::saveFile($req->question_file[$file->question_id], 'cash-purchase', $name);
                            if(!empty($file_path)){
                                $cash_purchase_questions[$i]['question_answer'] = $file_path;
                            }else{
                                $cash_purchase_questions[$i]['question_answer'] = '';
                            }
                        }else{
                            $cash_purchase_questions[$i]['question_answer'] = '';
                        }
                        $i++;
                    }
                    CustomerCustomFields::cash_purchase_answers_save($cash_purchase_questions);

                    $result['status'] = 'success';
                    $result['msg'] = 'Successfully processed Cash Purchase';
                    $result['type'] = 'cash-purchase';
                    $result['token'] = $q->id;
                    return $result;
                }else{
                    $result['status'] = 'error';
                    $result['msg'] = 'Could not proceed with the registration.';
                    return $result;
                }
            }

        }elseif($req->form_type == 'partex'){
            if($req->already_customer == "0" && $req->customer_id == "0"){
                $query = PosCustomers::save_customers($req, 1, 0, 1);
                $customer_id = $query->id;
            }else{
                $customer_id = $req->customer_id;
                $query = PosCustomers::where('id', $customer_id)->update(['is_part_ex' => '1', 'is_general' => '1']);
            }
            if($query){
                $part_ex['is_bike'] = (int) $req->is_bike;
                $part_ex['part_ex_description'] = $req->part_ex_description;
                $part_ex['customer_id'] = $customer_id;
                $part_ex['warehouse_id'] = $req->warehouse;
                $part_ex['legal_owner'] = (int) $req->legal_owner;

                $q = PartEx::create($part_ex);
                if($q){
                    $all_questions = CustomerCustomFields::get_cash_purchase_all_questions();
                    $all_files = CustomerCustomFields::get_cash_purchase_all_questions(true);
                    $part_ex_questions = array();
                    $i = 0;
                    foreach($all_questions as $k => $ques){
                        $part_ex_questions[$i]['part_ex_id'] = $q->id;
                        $part_ex_questions[$i]['question_id'] = $ques->question_id;
                        $part_ex_questions[$i]['customer_id'] = $customer_id;
                        if(!empty($req->question[$ques->question_id])){
                            $part_ex_questions[$i]['question_answer'] = $req->question[$ques->question_id];
                        }else{
                            $part_ex_questions[$i]['question_answer'] = '';
                        }
                        $i++;
                    }

                    foreach($all_files as $k => $file){
                        $part_ex_questions[$i]['part_ex_id'] = $q->id;
                        $part_ex_questions[$i]['question_id'] = $file->question_id;
                        $part_ex_questions[$i]['customer_id'] = $customer_id;
                        if(isset($req->question_file[$file->question_id])){
                            $name = 'part_ex_c_'.$customer_id.'q_'.$file->question_id.'pe_'.$q->id;
                            $file_path = Files::saveFile($req->question_file[$file->question_id], 'part-ex', $name);
                            if(!empty($file_path)){
                                $part_ex_questions[$i]['question_answer'] = $file_path;
                            }else{
                                $part_ex_questions[$i]['question_answer'] = '';
                            }
                        }else{
                            $part_ex_questions[$i]['question_answer'] = '';
                        }


                        $i++;
                    }
                    CustomerCustomFields::part_ex_answers_save($part_ex_questions);
                    $result['status'] = 'success';
                    $result['msg'] = 'Successfully processed PartEx';
                    $result['type'] = 'partex';
                    $result['token'] = $q->id;
                    return $result;
                }else{
                    $result['status'] = 'error';
                    $result['msg'] = 'Could not proceed with the registration.';
                    return $result;
                }
            }
        }else{
            $result['status'] = 'error';
            $result['msg'] = 'Could not proceed with the registration.';
            return $result;
        }



            $result['status'] = 'error';
            $result['msg'] = 'Could not proceed with the registration.';
            return $result;


    }

    public function getCustomerDetailsFromPhone(Request $req){
        return PosCustomers::where('customer_phone', $req->customer_phone)->where('warehouse', $req->warehouse)->first();
    }

    public function sendEmail(Request $req){
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_view_customers', Session::get('role'));
            $data['settings'] = Settings::web_settings();
            $data['warehouses'] =Warehouse::all();
            if($data['is_admin'] || $priv){
                if(!empty($req->input())){
                    $web_data['subject'] = $req->subject;
                    $web_data['message'] = $req->message;

                    if(!empty($req->emails_list)){
                        $web_data['emails_list'] = $req->emails_list;
                    }

                    $web_data['is_sent'] = '1';
                    $web_data['is_draft'] = '0';
                    $web_data['send_at'] = date('Y-m-d H:i:s', strtotime('now'));
                    $web_data['warehouse_id'] = $req->warehouse;
                    if($req->send_to == 'all'){
                        $web_data['send_to_all'] = '1';
                        $web_data['send_to_subscribers'] = '0';
                        $web_data['send_to_individual'] = '0';
                    }elseif($req->send_to == 'subscribers'){
                        $web_data['send_to_all'] = '0';
                        $web_data['send_to_subscribers'] = '1';
                        $web_data['send_to_individual'] = '0';
                    }elseif($req->send_to == 'individual'){
                        $web_data['send_to_all'] = '0';
                        $web_data['send_to_subscribers'] = '0';
                        $web_data['send_to_individual'] = '1';
                    }


                    //return $web_data;

                    $query = EmailsLog::create($web_data);
                    if($query){
                        $job = (new \App\Jobs\SendBulkEmail($query))
                                ->delay(now()->addSeconds(2));
                        dispatch($job);
                        Artisan::call('queue:work --once');
                        return back()->with('success', 'Mail send successfully !!');
                    }else{
                        return back()->with('error', 'Cannot Send Email');
                    }


                }

                return view('admin.customer_center.send_email', $data);

            }else{
                return viewsController::error_cache_view('admin.errors.404');
            }
        }else{
            return redirect(route('admin.dashboard'));
        }
    }

}

