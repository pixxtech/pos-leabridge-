<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\SalaryAccount;
use Session;


class payrollController extends Controller
{
    public function addEmployeePayrollPage()
    {

        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_payroll', Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();

                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                    $data['hourly_emloyees'] = Payroll::get_all_hourly_employees();
                    $data['daily_emloyees'] = Payroll::get_all_daily_employees();
                    $data['weekly_emloyees'] = Payroll::get_all_weekly_employees();
                    $data['monthly_emloyees'] = Payroll::get_all_monthly_employees();
                }else{
                    $data['users'] = User::all_user_details(Session::get('warehouse'));
                    $data['hourly_emloyees'] = Payroll::get_hourly_employees(Session::get('warehouse'));
                    $data['daily_emloyees'] = Payroll::get_daily_employees(Session::get('warehouse'));
                    $data['weekly_emloyees'] = Payroll::get_weekly_employees(Session::get('warehouse'));
                    $data['monthly_emloyees'] = Payroll::get_monthly_employees(Session::get('warehouse'));
                }
                return view('admin.payroll.add_payroll', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addEmployeePayroll(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_payroll', Session::get('role'));
            if($priv || $is_admin){
                $req->validate([
                    'employee' => 'required|unique:payroll,user_id',
                    'wage' => 'required|numeric|min:1',
                    'payroll_type' => 'required',
                    'reporting_time' => 'required',
                ]);
                if($is_admin){
                    $req->validate([
                        'warehouse' => 'required',
                    ]);
                    $data['warehouse'] = $req->warehouse;
                }

                $data['user_id'] = $req->employee;
                $data['payroll_type'] = $req->payroll_type;
                $data['wage'] = $req->wage;
                $data['reporting_time'] = $req->reporting_time;

                $q = Payroll::create($data);
                if($q){
                    return back()->with("success", "Payroll Added to the employee.");
                }else{
                    return back()->with("error", "Payroll Cannot be added");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }

        }else{
            return redirect('/admin/login');
        }

    }

    public function editEmployeePayrollPage($id)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_payroll', Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();

                if($data['is_admin']){
                    $data['employee'] = Payroll::get_employee_payroll_details($id);
                    if(empty($data['employee'])){
                        return redirect(route('admin.dashboard'))->with("error", "No Employee Found");
                    }
                    $data['warehouses'] = Warehouse::all();
                    $data['users'] = User::all_user_details($data['employee']->warehouse);
                    $data['hourly_emloyees'] = Payroll::get_all_hourly_employees();
                    $data['daily_emloyees'] = Payroll::get_all_daily_employees();
                    $data['weekly_emloyees'] = Payroll::get_all_weekly_employees();
                    $data['monthly_emloyees'] = Payroll::get_all_monthly_employees();
                }else{
                    $data['users'] = User::all_user_details(Session::get('warehouse'));
                    $data['employee'] = Payroll::get_warehouse_employee_payroll_details(Session::get('warehouse') , $id);
                    if(empty($data['employee'])){
                        return redirect(route('admin.dashboard'))->with("error", "No Employee Found");
                    }
                    $data['hourly_emloyees'] = Payroll::get_hourly_employees(Session::get('warehouse'));
                    $data['daily_emloyees'] = Payroll::get_daily_employees(Session::get('warehouse'));
                    $data['weekly_emloyees'] = Payroll::get_weekly_employees(Session::get('warehouse'));
                    $data['monthly_emloyees'] = Payroll::get_monthly_employees(Session::get('warehouse'));
                }
                return view('admin.payroll.edit_payroll', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editEmployeePayroll(Request $req)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_payroll', Session::get('role'));
            if($priv || $is_admin){
                $req->validate([
                    'employee' => 'required|unique:payroll,user_id,'.$req->payroll_id,
                    'wage' => 'required|numeric|min:1',
                    'payroll_type' => 'required',
                    'reporting_time' => 'required',
                ]);
                if($is_admin){
                    $req->validate([
                        'warehouse' => 'required',
                    ]);
                }

                $data['user_id'] = $req->employee;
                $data['payroll_type'] = $req->payroll_type;
                $data['wage'] = $req->wage;
                $data['reporting_time'] = $req->reporting_time;

                $q = Payroll::where('id', $req->payroll_id)->update($data);
                if($q){
                    return back()->with("success", "The Employee Payroll Updated.");
                }else{
                    return back()->with("error", "Payroll Cannot be updated");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }

        }else{
            return redirect('/admin/login');
        }

    }

    public function getEmployees($w)
    {
        if(User::is_login()){
            $users = User::all_user_details($w);
            if(!empty($users)){
                $data = '<option value="0">Select</option>';
                foreach($users as $r){
                    $data .= '<option value="'. $r->id .'">'.$r->first_name.' '.$r->last_name.' - '.$r->title.'</option>';
                }
                return $data;
            }else{
                return false;
            }
        }
    }

    public function payWages(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['settings'] = Settings::web_settings();
            $priv = Roles::is_allowed('is_payroll', Session::get('role'));
            if($priv || $data['is_admin']){
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['pay_warehouse'] = Session::get('warehouse');
                    $data['employees'] = User::all_user_details($data['warehouse']);
                }
                if(!empty($req->input())){
                    if(empty($req->wages) && !is_array($req->wages)){
                        $data['employees'] = User::all_user_details($req->warehouse);
                        $data['pay_warehouse'] = $req->warehouse;
                    }else{
                        $req->validate([
                            'pay_date' => 'required|date',
                        ]);
                        $web_data = [];
                        foreach($req->wages as $emp => $wage){
                            $web_data[$emp]['employee_id'] = $emp;
                            if((float) $wage > 0){
                                $web_data[$emp]['amount'] = (float) $wage;
                            }else{
                                $web_data[$emp]['amount'] = 0;
                            }
                            if(!empty($req->is_bonus[$emp])){
                                $web_data[$emp]['is_bonus'] = $req->is_bonus[$emp];
                            }else{
                                $web_data[$emp]['is_bonus'] = 0;
                            }
                            if(!empty($req->notes[$emp])){
                                $web_data[$emp]['notes'] = $req->notes[$emp];
                            }else{
                                $web_data[$emp]['notes'] = "";
                            }
                            $web_data[$emp]['pay_date'] = $req->pay_date;
                            $web_data[$emp]['warehouse_id'] = $req->pay_warehouse;
                        }

                        if(!empty($web_data)){
                            // echo "<pre>";
                            // print_r($web_data);
                            // die();
                            $query = SalaryAccount::insert($web_data);
                            return back()->with("success", "Successfully paid the wages.");
                        }else{
                            return back()->with("error", "Enter At least one Wage that is greater than zero");
                        }

                    }
                }

                return view('admin.payroll.pay_wages', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }



    


}
