<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Roles;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\OnlineOrders;
use App\Models\Supplier;
use App\Models\PosOrders;
use App\Models\PosOrderAccount;
use App\Models\PosOrderProducts;
use App\Models\CashPurchases;
use App\Models\SalaryAccount;
use App\Models\Stock;
use App\Models\PosLog;
use App\Models\SoldProducts;
use App\Models\Deposits;
use App\Models\Daysheet;
use App\Models\RegisterTiming;

use App\Http\Controllers\mailController;
use Session;
use View;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

use Illuminate\Support\Facades\Http;

class reportsController extends Controller
{
    public function generatePayrollReport(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();

                }else{
                    $data['warehouse'] = Session::get('warehouse');
                    $data['warehouse_timings'] = Settings::warehouse_timings($data['warehouse']);
                }
                if(!empty($req->warehouse) && !empty($req->report_type) && !empty($req->employee) || !empty($req->duration_start)){
                    $data['warehouse_timings'] = Settings::warehouse_timings($req->warehouse);
                    $data['type'] = $req->report_type;

                    if($req->report_type == 'Hourly'){
                        $data['employee'] = Attendance::get_employee_attendance($req->warehouse,$req->employee,$req->duration_start,$req->duration_end);
                        $data['start'] = $req->duration_start;
                        $data['end'] = $req->duration_end;

                        $total_hours = 0;
                        $total_wage = 0;
                        foreach($data['employee']['attendance'] as $k => $att){
                            if($att['attendance_type_id'] != '3'){
                                $start = strtotime($att['arrival_time']);
                                if(!empty($att['departure_time'])){
                                    $end = strtotime($att['departure_time']);
                                }else{
                                    $day = strtolower(date('D',strtotime($att['date'])));
                                    $end = strtotime($data['warehouse_timings'][$day.'_closing']);
                                }

                                if((($end - $start)/3600) > 0){
                                    $data['employee']['attendance'][$k]['hours'] = number_format(($end - $start)/3600, 1);
                                    $total_hours += ($end - $start)/3600;
                                    $data['employee']['attendance'][$k]['wage'] =  number_format(($data['employee']['wage'] * ($end - $start)/3600), 2);
                                    $total_wage += ($data['employee']['wage'] * ($end - $start)/3600);
                                }else{
                                    $data['employee']['attendance'][$k]['hours'] = 0;
                                    $data['employee']['attendance'][$k]['wage'] = 0;
                                    $total_hours += 0;
                                    $total_wage += 0;
                                }


                            }else{
                                $data['employee']['attendance'][$k]['hours'] = 0;
                                $data['employee']['attendance'][$k]['wage'] = 0;
                                $total_hours += 0;
                                $total_wage += 0;
                            }
                        }


                        $data['employee']['total_hours'] = $total_hours;
                        $data['employee']['total_wage'] =  number_format($total_wage, 2);

                    }elseif($req->report_type == 'Daily'){
                        $data['employee'] = Attendance::get_employee_attendance($req->warehouse,$req->employee,$req->duration_start,$req->duration_end);
                        $data['start'] = $req->duration_start;
                        $data['end'] = $req->duration_end;
                        $data['all_days'] = round((strtotime($req->duration_end) - strtotime($req->duration_start))/ (60 * 60 * 24));
                        $total_days = 0;
                        $total_wage = 0;
                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage'],2);
                                $total_wage += $data['employee']['wage'];
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }

                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);

                    }elseif($req->report_type == 'Weekly'){
                        $data['end'] = date('Y-m-d', strtotime($req->dur_start) + ($req->duration * 7 * 24 * 3600));

                        $data['employee'] = Attendance::get_employee_attendance($req->warehouse,$req->employee,$req->dur_start,$data['end']);
                        $data['start'] = $req->dur_start;
                        $data['all_days'] = round((strtotime($req->dur_start) + ($req->duration * 7 * 24 * 3600) - strtotime($req->dur_start))/ (60 * 60 * 24));
                        $total_days = 0;
                        $total_wage = 0;

                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage']/7,2);
                                $total_wage += $data['employee']['wage']/7;
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }
                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);



                    }elseif($req->report_type == 'Monthly'){
                        $data['month'] = date('M', strtotime($req->month));
                        $data['year'] = date('Y', strtotime($req->month));
                        $data['all_days'] = date('t', strtotime($req->month));

                        $data['employee'] = Attendance::get_employee_attendance_from_month($req->warehouse,$req->employee,$req->month);
                        $total_days = 0;
                        $total_wage = 0;
                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage']/$data['all_days'],2);
                                $total_wage += $data['employee']['wage']/$data['all_days'];
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }
                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);

                        // echo "<pre>";
                        // print_r($req->input());
                        // die();

                    }
                }elseif(!empty($req->warehouse)){
                    return back()->with("error", "Kindly Select all given options.");
                }
                return view('admin.reports.individual_payroll', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function generatePayrollSheet(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                $data['warehouse_timings'] = Settings::warehouse_timings(Session::get('warehouse'));

                if(!empty($req->warehouse) && !empty($req->report_type) && !empty($req->employee) || !empty($req->duration_start)){
                    $data['warehouse_timings'] = Settings::warehouse_timings($req->warehouse);
                    $data['type'] = $req->report_type;

                    if($req->report_type == 'Hourly'){
                        $data['employees'] = Attendance::get_employees_range_attendance($req->duration_start,$req->duration_end,$req->warehouse,$req->report_type);
                        $data['start'] = $req->duration_start;
                        $data['end'] = $req->duration_end;

                        foreach ($data['employees'] as $n => $e) {
                            $total_hours = 0;
                            $total_wage = 0;

                            foreach($e['attendance'] as $k => $att){
                                if($att['attendance_type_id'] != '3'){
                                    $start = strtotime($att['arrival_time']);
                                    if(!empty($att['departure_time'])){
                                        $end = strtotime($att['departure_time']);
                                    }else{
                                        $day = strtolower(date('D',strtotime($att['date'])));
                                        $end = strtotime($data['warehouse_timings'][$day.'_closing']);
                                    }

                                    if((($end - $start)/3600) > 0){
                                        $data['employees'][$n]['attendance'][$k]['hours'] = number_format(($end - $start)/3600, 1);
                                        $total_hours += ($end - $start)/3600;
                                        $data['employees'][$n]['attendance'][$k]['wage'] =  number_format(($e['wage'] * ($end - $start)/3600), 2);
                                        $total_wage += ($e['wage'] * ($end - $start)/3600);
                                    }else{
                                        $data['employees'][$n]['attendance'][$k]['hours'] = 0;
                                        $data['employees'][$n]['attendance'][$k]['wage'] = 0;
                                        $total_hours += 0;
                                        $total_wage += 0;
                                    }


                                }else{
                                    $data['employees'][$n]['attendance'][$k]['hours'] = 0;
                                    $data['employees'][$n]['attendance'][$k]['wage'] = 0;
                                    $total_hours += 0;
                                    $total_wage += 0;
                                }
                            }

                            $data['employees'][$n]['total_hours'] = $total_hours;
                            $data['employees'][$n]['total_wage'] =  number_format($total_wage, 2);



                        }
                        // echo "<pre>";
                        // print_r($data['employees']);
                        // die();


                        // $total_hours = 0;
                        // $total_wage = 0;
                        // foreach($data['employee']['attendance'] as $k => $att){
                        //     if($att['attendance_type_id'] != '3'){
                        //         $start = strtotime($att['arrival_time']);
                        //         if(!empty($att['departure_time'])){
                        //             $end = strtotime($att['departure_time']);
                        //         }else{
                        //             $day = strtolower(date('D',strtotime($att['date'])));
                        //             $end = strtotime($data['warehouse_timings'][$day.'_closing']);
                        //         }

                        //         if((($end - $start)/3600) > 0){
                        //             $data['employee']['attendance'][$k]['hours'] = number_format(($end - $start)/3600, 1);
                        //             $total_hours += ($end - $start)/3600;
                        //             $data['employee']['attendance'][$k]['wage'] =  number_format(($data['employee']['wage'] * ($end - $start)/3600), 2);
                        //             $total_wage += ($data['employee']['wage'] * ($end - $start)/3600);
                        //         }else{
                        //             $data['employee']['attendance'][$k]['hours'] = 0;
                        //             $data['employee']['attendance'][$k]['wage'] = 0;
                        //             $total_hours += 0;
                        //             $total_wage += 0;
                        //         }


                        //     }else{
                        //         $data['employee']['attendance'][$k]['hours'] = 0;
                        //         $data['employee']['attendance'][$k]['wage'] = 0;
                        //         $total_hours += 0;
                        //         $total_wage += 0;
                        //     }
                        // }


                        // $data['employee']['total_hours'] = $total_hours;
                        // $data['employee']['total_wage'] =  number_format($total_wage, 2);

                    }elseif($req->report_type == 'Daily'){
                        $data['employee'] = Attendance::get_employee_attendance($req->warehouse,$req->employee,$req->duration_start,$req->duration_end);
                        $data['start'] = $req->duration_start;
                        $data['end'] = $req->duration_end;
                        $data['all_days'] = round((strtotime($req->duration_end) - strtotime($req->duration_start))/ (60 * 60 * 24));
                        $total_days = 0;
                        $total_wage = 0;
                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage'],2);
                                $total_wage += $data['employee']['wage'];
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }

                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);

                    }elseif($req->report_type == 'Weekly'){
                        $data['end'] = date('Y-m-d', strtotime($req->dur_start) + ($req->duration * 7 * 24 * 3600));

                        $data['employee'] = Attendance::get_employee_attendance($req->warehouse,$req->employee,$req->dur_start,$data['end']);
                        $data['start'] = $req->dur_start;
                        $data['all_days'] = round((strtotime($req->dur_start) + ($req->duration * 7 * 24 * 3600) - strtotime($req->dur_start))/ (60 * 60 * 24));
                        $total_days = 0;
                        $total_wage = 0;

                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage']/7,2);
                                $total_wage += $data['employee']['wage']/7;
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }
                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);



                    }elseif($req->report_type == 'Monthly'){
                        $data['month'] = date('M', strtotime($req->month));
                        $data['year'] = date('Y', strtotime($req->month));
                        $data['all_days'] = date('t', strtotime($req->month));

                        $data['employee'] = Attendance::get_employee_attendance_from_month($req->warehouse,$req->employee,$req->month);
                        $total_days = 0;
                        $total_wage = 0;
                        foreach($data['employee']['attendance'] as $k => $i){
                            if($i['attendance_type_id'] != '3'){
                                $total_days++;
                                $data['employee']['attendance'][$k]['wage'] = number_format($data['employee']['wage']/$data['all_days'],2);
                                $total_wage += $data['employee']['wage']/$data['all_days'];
                            }else{
                                $data['employee']['attendance'][$k]['wage'] = 0;
                            }
                        }
                        $data['employee']['total_days'] = $total_days;
                        $data['employee']['total_wage'] = number_format($total_wage, 2);



                    }
                }elseif(!empty($req->warehouse)){
                    return back()->with("error", "Kindly Select all given options.");
                }
                return view('admin.reports.payroll_sheet', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function daysheetList(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));

            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['current_month'] = date('M', strtotime('this month'));
                $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::getAllWarehouses();
                $data['current_warehouse'] = 0;
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                    ]);
                    $data['current_warehouse'] = $req->warehouse;
                    if(!empty($req->month)){
                        $data['month'] = date('Y-m', strtotime($req->month));
                        $start = date('Y-m-d 00:00:00', strtotime('first day of '.$data['month']));
                        $end = date('Y-m-d 23:59:00', strtotime('last day of '.$data['month']));

                        $data['daysheets'] = DB::table('pos_register_timing AS pt')->join('daysheet AS d', 'd.daysheet_id', 'pt.daysheet_id')->where('pt.warehouse_id', $req->warehouse)->whereBetween('pt.opening_time', [$start, $end])->orderBy('d.daysheet_date', 'DESC')->get();

                    }else{
                        $data['daysheets'] = DB::table('pos_register_timing AS pt')->join('daysheet AS d', 'd.daysheet_id', 'pt.daysheet_id')->where('pt.warehouse_id', $req->warehouse)->orderBy('d.daysheet_date', 'DESC')->get();
                    }
                }

                return view('admin.reports.daysheet_list', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function MonthlyDaysheetSummary(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));

            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['current_month'] = date('M', strtotime('this month'));
                $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::getAllWarehouses();
                $data["warehouse_name"] = "";
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                        'start_date'     => 'required',
                        'end_date'     => 'required',
                    ]);
                    $start = date('Y-m-d', strtotime($req->start_date)) . ' 00:00:00';
                    $end = date('Y-m-d', (strtotime($req->end_date))).' 23:59:59';

                    if(!empty($req->start_date)){
                        $data['dates'] = CarbonPeriod::create($start, $end);
                        $data['warehouse_id'] = $req->warehouse;

                        // foreach ($data['dates'] as $date) {
                        //     echo PosOrderAccount::get_all_sales_by_payment_type($data['warehouse'], $date->format('Y-m-d'), 'cash', true).'<br>';
                        // }

                        // die();
                        $data['daysheets'] = DB::table('pos_register_timing AS pt')->join('daysheet AS d', 'd.daysheet_id', 'pt.daysheet_id')->where('pt.warehouse_id', $req->warehouse)->whereBetween('pt.opening_time', [$start, $end])->get();

                        $data['start'] = $start;
                        $data['end'] = $end;

                        // return Warehouse::where('id', $req->warehouse)->first();
                        $data["warehouse_name"] = Warehouse::where('id', $req->warehouse)->first()->warehouse_name;
                    }
                }

                return view('admin.reports.daysheets.monthly_summary', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function InvoiceVatReport(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['selected_warehouses'] = [];
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                // $data['current_month'] = date('M', strtotime('this month'));
                // $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::getAllWarehouses();
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                        'start_date' => 'required',
                        'end_date' => 'required',
                        //'percentage_sales' => 'required|numeric|min:0|max:100',
                    ]);

                    //return $req->input();
                    //$data['month'] = date('Y-m', strtotime($req->month));
                    $start = date('Y-m-d 00:00:00', strtotime($req->start_date));
                    $end = date('Y-m-d 23:59:00', strtotime($req->end_date));

                    //return [$start, $end];

                    // $data['sales'] = PosOrders::select(['w.warehouse_name', 'pos_orders.*', 'pos_orders.id AS order_id', DB::raw('
                    //         EXISTS (
                    //             SELECT 1 FROM pos_order_products 
                    //             WHERE pos_order_products.order_id = pos_orders.id 
                    //             AND pos_order_products.product_type = "1"
                    //             AND pos_order_products.product_condition = "2"
                    //         ) AS contains_old_bike
                    //     ')])
                    //     ->join('warehouse AS w', 'w.id', 'pos_orders.warehouse')
                    //     ->where('pos_orders.is_sale', '1')
                    //     ->whereDate('pos_orders.created_at', '>=', $start)
                    //     ->whereDate('pos_orders.created_at', '<=',$end)
                    //     ->whereIn('pos_orders.warehouse', $req->warehouse)
                    //     // ->where('pos_orders.payment_method', '<>', 'cash')
                    //     //->orderBy('pos_orders.warehouse','ASC')
                    //     ->orderBy('pos_orders.order_completed_date','ASC')
                    //     ->get()->toArray();
                        
                        
                        $data['sales'] = PosOrders::select([
                            'w.warehouse_name', 
                            'w.id as warehouse_id', 
                            'pos_orders.*', 
                            'pos_orders.id AS order_id', 
                            DB::raw('
                                EXISTS (
                                    SELECT 1 FROM pos_order_products 
                                    WHERE pos_order_products.order_id = pos_orders.id 
                                    AND pos_order_products.product_type = "1"
                                    AND pos_order_products.product_condition = "2"
                                ) AS contains_old_bike
                            '),
                            DB::raw('
                                (SELECT SUM(
                                    CASE 
                                        WHEN pos_order_products.product_type = "1" 
                                             AND pos_order_products.product_condition = "2" THEN pos_order_products.sub_total -- Old bike, VAT excluded
                                        WHEN pos_order_products.product_sale_note LIKE "%helmet%" 
                                             THEN pos_order_products.sub_total 
                                        ELSE pos_order_products.sub_total / 1.2 -- Remove VAT (assuming VAT rate = 20%)
                                    END
                                ) FROM pos_order_products 
                                WHERE pos_order_products.order_id = pos_orders.id
                                ) AS calculated_ex_value
                            '),
                            DB::raw('
                                (SELECT SUM(
                                    CASE 
                                        WHEN pos_order_products.product_type = "1" 
                                             AND pos_order_products.product_condition = "2" THEN 0 -- Old bike, VAT = 0
                                        WHEN pos_order_products.product_sale_note LIKE "%helmet%" 
                                             THEN 0 -- No VAT if "helmet" is found
                                        ELSE pos_order_products.sub_total - (pos_order_products.sub_total / 1.2) -- Extract VAT
                                    END
                                ) FROM pos_order_products 
                                WHERE pos_order_products.order_id = pos_orders.id
                                ) AS calculated_total_vat
                            ')
                        ])
                        ->join('warehouse AS w', 'w.id', 'pos_orders.warehouse')
                        ->where('pos_orders.is_sale', '1')
                        ->whereDate('pos_orders.created_at', '>=', $start)
                        ->whereDate('pos_orders.created_at', '<=', $end)
                        ->whereIn('pos_orders.warehouse', $req->warehouse)
                        ->orderBy('pos_orders.order_completed_date', 'ASC')
                        ->get()
                        ->toArray();



                        
                    $data['vat_tax'] = 0.2;

                    $data["start"] = $req->start_date;
                    $data["end"] = $req->end_date;
                    $data["selected_warehouses"] = $req->warehouse;

                    $data["selected_warehouses_names"] = [];

                    foreach ($data['warehouses'] as $w){
                        if(in_array($w["id"], $req->warehouse)){
                            $data["selected_warehouses_names"][] = $w["warehouse_name"];
                        }
                    }

                    $data["selected_warehouses_names"] = implode(', ', $data["selected_warehouses_names"]);

                    // echo "<pre>";
                    // print_r($data);
                    // die();
                }

                return view('admin.reports.vat.invoice_vat', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function MonthlyVatReport(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));

            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['current_month'] = date('M', strtotime('this month'));
                $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::getAllWarehouses();
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                        'month' => 'required',
                        'percentage_sales' => 'required|numeric|min:0|max:100',
                    ]);

                    $data['month'] = date('Y-m', strtotime($req->month));
                    $start = date('Y-m-d 00:00:00', strtotime('first day of '.$data['month']));
                    $end = date('Y-m-d 23:59:00', strtotime('last day of '.$data['month']));
                    // $period = CarbonPeriod::create($start, $end);
                    // $data['dates'] = $period->toArray();

                    // echo "<pre>";
                    // print_r($dates);
                    // die();


                    if($req->warehouse > 0){
                        $data['warehouse_details'] = Warehouse::warehouse_details($req->warehouse);
                    }else{
                        $data['all_warehouses'] = true;
                    }


                    $paypal = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$start, $end], 'paypal');
                    $data['sales']['paypal']['num'] = $paypal->count();
                    $data['sales']['paypal']['amount'] = $paypal->sum('amount');
                    $data['sales']['paypal']['net'] = $data['sales']['paypal']['amount']/1.2;
                    $data['sales']['paypal']['vat'] = $data['sales']['paypal']['amount'] - $data['sales']['paypal']['net'];
                    $data['sales']['paypal']['gross'] = $data['sales']['paypal']['amount'];

                    $workshop = PosOrderAccount::get_workshop_method_sales($req->warehouse, [$start, $end]);
                    $data['sales']['workshop']['num'] = $workshop->count();
                    $data['sales']['workshop']['amount'] = $workshop->sum('amount');
                    $data['sales']['workshop']['net'] = $data['sales']['workshop']['amount']/1.2;
                    $data['sales']['workshop']['vat'] = $data['sales']['workshop']['amount'] - $data['sales']['workshop']['net'];
                    $data['sales']['workshop']['gross'] = $data['sales']['workshop']['amount'];

                    $card = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$start, $end], 'card:master');
                    $data['sales']['card']['num'] = $card->count();
                    $data['sales']['card']['amount'] = $card->sum('amount');
                    $data['sales']['card']['net'] = $data['sales']['card']['amount']/1.2;
                    $data['sales']['card']['vat'] = $data['sales']['card']['amount'] - $data['sales']['card']['net'];
                    $data['sales']['card']['gross'] = $data['sales']['card']['amount'];
                    echo "<pre>";
                    dd($data['sales']);
                    die();
                    // if(!empty($files_ids)){
                    //     $ids = array_column($files_ids->toArray(), 'file_id');
                    // }else{
                    //     $ids = array();
                    // }

                    //$data['sales'] = array_merge($cash_sales, $card_sales);
                    $data['vat_tax'] = 0.2;
                    // echo "<pre>";
                    // print_r($data);
                    // die();
                }

                return view('admin.reports.vat.monthly_vat', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function VatSummaryReport(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['selected_warehouses'] = [];
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();

                $data['warehouses'] = Warehouse::getAllWarehouses();
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required',
                        'start_date' => 'required',
                        'end_date' => 'required',
                    ]);


                    $report_data = [];
                    $data["selected_warehouses_names"] = [];
                    $data['start_date'] = $start = date('Y-m-d 00:00:00', strtotime($req->start_date));
                    $data['end_date'] = $end = date('Y-m-d 23:59:00', strtotime($req->end_date));


                    foreach ($req->warehouse as $w){
                        $warehouse = Warehouse::warehouse_details($w);
                        $sales_data = reportsController::daysheet_data($w, [$start, $end]);

                        $sales_data['cash_refund_orders'] = array_column($sales_data['cash_refund_details'], 'order_id');
                        $sales_data['cash_refund_orders'] = implode(',', $sales_data['cash_refund_orders']);

                        $sales_data['card_refund_orders'] = array_column($sales_data['card_refund_details'], 'order_id');
                        $sales_data['card_refund_orders'] = implode(',', $sales_data['card_refund_orders']);

                        $sales_data['cash_withdraw_orders'] = array_column($sales_data['cash_withdraw_details'], 'order_id');
                        $sales_data['cash_withdraw_orders'] = implode(',', $sales_data['cash_withdraw_orders']);

                        $sales_data['new_bikes_orders'] = array_column($sales_data['new_bikes_sold'], 'order_id');
                        $sales_data['new_bikes_orders'] = implode(',', $sales_data['new_bikes_orders']);

                        $sales_data['old_bikes_orders'] = array_column($sales_data['old_bikes_sold'], 'order_id');
                        $sales_data['old_bikes_orders'] = implode(',', $sales_data['old_bikes_orders']);
                        
                        $new_helmets = SoldProducts::selectRaw('item_title AS name, unit_price, quantity, unit_price*quantity AS total, sold_date, sold_by, sold_by_id as order_id')
                            ->where('sold_by', 'pos')
                            ->where('item_title',"LIKE" , "%helmet%")
                            ->where('warehouse', $warehouse["warehouse_id"])
                            ->where('product_condition', 1)
                            ->whereBetween('sold_date', [$start, $end])
                            ->get();
                        
                        $sales_data['new_hemlet_orders'] = implode(',', array_column($new_helmets->toArray(), 'order_id'));
                        $sales_data['new_helmets_sold'] = $new_helmets->sum("total");
                        $sales_data['total_new_helmets_sold'] = $new_helmets->sum("quantity");
                        
                        $old_helmets = SoldProducts::selectRaw('item_title AS name, unit_price, quantity, unit_price*quantity AS total, sold_date, sold_by, sold_by_id as order_id')
                            ->where('sold_by', 'pos')
                            ->where('item_title',"LIKE" , "%helmet%")
                            ->where('warehouse', $warehouse["warehouse_id"])
                            ->where('product_condition', 2)
                            ->whereBetween('sold_date', [$start, $end])
                            ->get();
                        
                        $sales_data['old_hemlet_orders'] = implode(',', array_column($old_helmets->toArray(), 'order_id'));
                        $sales_data['old_helmets_sold'] = $old_helmets->sum("total");
                        $sales_data['total_old_helmets_sold'] = $old_helmets->sum("quantity");
                            
                        // $old_helmets = SoldProducts::selectRaw('item_title AS name, unit_price, quantity, unit_price*quantity AS total, sold_date, sold_by')
                        //     ->where('sold_by', 'pos')
                        //     ->where('warehouse', $warehouse->id)
                        //     ->where('product_condition', 2)
                        //     ->whereBetween('sold_date', [$start, $end])
                        //     ->get();
                        
                        $sales_data['old_bikes_orders'] = array_column($sales_data['old_bikes_sold'], 'order_id');
                        $sales_data['old_bikes_orders'] = implode(',', $sales_data['old_bikes_orders']);

                        // $sales_data['old_bikes_orders'] = array_column($sales_data['old_bikes_orders'], 'order_id');
                        // $sales_data['old_bikes_orders'] = implode(',', $sales_data['old_bikes_orders']);

                        $report_data[] = array_merge($warehouse, $sales_data);

                        $data["selected_warehouses_names"][] = $warehouse["warehouse_name"];
                    }



                    $data['vat_tax'] = 0.2;

                    $data["start"] = date('d/m/Y', strtotime($req->start_date));
                    $data["end"] = date('d/m/Y', strtotime($req->end_date));
                    $data["selected_warehouses"] = $req->warehouse;


                    $data["selected_warehouses_names"] = implode(', ', $data["selected_warehouses_names"]);
                    $data['report_data'] = $report_data;
                    // echo "<pre>";
                    // print_r($data['report_data']);
                    // die();
                }

                return view('admin.reports.vat.vat_summary', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function getEmployeeFromType(Request $req){
        if($req->type == 'Hourly'){
            $data['employees'] = Payroll::get_hourly_employees($req->warehouse);
        }elseif($req->type == 'Daily'){
            $data['employees'] = Payroll::get_daily_employees($req->warehouse);
        }elseif($req->type == 'Weekly'){
            $data['employees'] = Payroll::get_weekly_employees($req->warehouse);
        }elseif($req->type == 'Monthly'){
            $data['employees'] = Payroll::get_monthly_employees($req->warehouse);
        }

        return $data['employees'];
    }

    public function daySheetReportsPage(Request $req){
    //     $cash = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
    //                 ->join('pos_cash_purchases AS pp', 'pp.cash_purchase_id', 'po.cash_purchase_id')
    //                 ->where('po.payment_method', 'Cash Purchase')
    //                 ->where('po.is_sale', '0')
    //                 ->where('pos_order_account.is_negative', '1')
    //                 ->get()->toArray();

    //     $cash_ids = array_column($cash, "order_id");

    //    $orders = PosOrders::whereNotIn("id", $cash_ids)->where('payment_method', 'Cash Purchase')->get();
    //     $acc = [];

    //     foreach($orders as $n => $o){
    //         $acc[] = [
    //             'order_id' => $o->id,
    //             'ref_no' => $o->ref_no,
    //             'customer_id' => $o->customer_id,
    //             'biller_id' => $o->biller_id,
    //             'amount' => $o->paid_amount,
    //             'entry_type' => 'Cash',
    //             'is_negative' => 1,
    //             'entry_comments' => "Cash Purchase # ".$o->cash_purchase_id,
    //         ];

    //     }
    //     PosOrderAccount::insert($acc);
    //     return $acc;
    //    return $order_ids = array_column($orders, "id");


        if(!empty($req->date) && !empty($req->w)){
            $d['warehouse'] = Warehouse::where('id', $req->w)->first();
            if(empty($d['warehouse'])){
                return view('admin.errors.404');
            }
            $d['settings'] = Settings::web_settings();

            $d['date'] = date('Y-m-d', strtotime($req->date));
            $register_details = RegisterTiming::where('warehouse_id', $req->w)->whereDate('opening_time', $d['date'])->first();
            if(empty($register_details)){
                return redirect(route('pos'));
            }elseif(!empty($register_details->closing_time) && !empty($register_details->daysheet_id)){
                return redirect(route('reports.final.daysheet')."?daysheet=".$register_details->daysheet_id);
            }else{
                $d['register_details'] = $register_details->toArray();
            }


           $daysheet_data = reportsController::daysheet_data($req->w, $d['date']);
            // echo "<pre>";
            // print_r($daysheet_data);
            // return;
            $data = array_merge($d,$daysheet_data);
            // echo "<pre>";
            // print_r($data);
            // return $data;
            if(!empty($data)){
                return view('admin.reports.day_sheet', $data);
            }else{
                return redirect('/admin');
            }
            return $data;
        }else{
            return view('admin.errors.404');
        }


    }

    public function daySheetFinalReportsPage(Request $req){
        $data['roles'] = Roles::where('id', Session::get('role'))->first();

        $d['daysheet'] = Daysheet::where('daysheet_id', $req->daysheet)->first();
        if(!$data['roles']['is_admin'] && date("Y-m-d", strtotime($d['daysheet']->daysheet_date)) !== date("Y-m-d")){
                return response("Page Not Found", 404);
            }

        if(!empty($d['daysheet'])){
            $d['warehouse'] = Warehouse::where('id', $d['daysheet']->warehouse_id)->first();

            if(empty($d['warehouse'])){
                return view('admin.errors.404');
            }
            $d['logs'] = PosLog::getLogs($d['daysheet']->warehouse_id, $d['daysheet']->daysheet_date);
            $d['settings'] = Settings::web_settings();

            $daysheet_data = reportsController::daysheet_data($d['daysheet']->warehouse_id, $d['daysheet']->daysheet_date);

            $data = array_merge($d,$daysheet_data);
            $data['roles'] = Session::get('roles');
            if(!empty($data)){

                if($req->send_email == '1'){
                    $email = '';
                    $name = Session::get('first_name').' '.Session::get('last_name');
                    $subject = $data['warehouse']->warehouse_name .' - Daysheet Report - '. $data['date'];
                    $message = 'Daysheet download link: <br> <a target="_blank" href="'.route('reports.final.daysheet')."?&print_pdf=1&daysheet=".$req->daysheet.'" >'. $subject .'</a>';
                    $custom_mail_title = 'Daysheet - '. $data['warehouse']->warehouse_name .' - '. $data['date'];
                    mailController::sendInternalMail($email, $name , $subject, $message, $custom_mail_title);
                }

                if($req->print_pdf == '1'){
                    $data['print_pdf'] = '1';
                }

                return view('admin.reports.final_daysheet', $data)->render();
            }else{
                return redirect('/admin');
            }

            return $data;
        }else{
            return view('admin.errors.404');
        }


    }

    public function daySheetReportsSave(Request $req){
        $settings = Settings::web_settings();
        if(User::is_login()){

            $req->validate([
                //'cash_total'   => 'required|numeric|min:0',
                'adjustment_amount'  => 'required|numeric',
                'closing_amount'   => 'required|numeric',
            ]);

            $daysheet['daysheet_date'] = $req->date;
            $daysheet['adjustment_amount'] = $req->adjustment_amount;
            $daysheet['cash_sale'] = $req->cash_sale;
            $daysheet['cash_purchase'] = $req->cash_purchase;
            $daysheet['card_purchase'] = $req->card_purchase;
            $daysheet['part_ex'] = $req->part_ex;
            $daysheet['bank_transfer'] = $req->bank_transfer;
            $daysheet['repair_voucher'] = $req->repair_voucher;
            $daysheet['credit_notes'] = $req->credit_notes;
            $daysheet['cycle_scheme'] = $req->cycle_scheme;
            $daysheet['card_sale'] = $req->card_sale;
            $daysheet['paypal_sale'] = $req->paypal_sale;
            $daysheet['workshop_sale'] = $req->workshop_sale;
            $daysheet['total_sale'] = $req->total_sale;
            $daysheet['cash_refund'] = $req->cash_refund;
            $daysheet['card_refund'] = $req->card_refund;
            $daysheet['service_sale'] = $req->service_sale;
            $daysheet['wages'] = $req->wages;
            $daysheet['cash_in_envelope'] = $req->cash_in_envelope;
            $daysheet['sales_note'] = $req->sales_note;
            $daysheet['general_note'] = $req->general_note;
            $daysheet['cash_in_hand'] = $req->cash_in_hand;
            $daysheet['opening_amount'] = $req->opening_amount;
            $daysheet['today_cash'] = $req->today_cash;
            $daysheet['closing_amount'] = $req->closing_amount;
            $daysheet['cash_total'] = $req->cash_total;
            $daysheet['warehouse_id'] = $req->warehouse_id;

            // echo "<pre>";
            // print_r($daysheet);
            // die();

            $query = Daysheet::updateOrCreate([
                'daysheet_date' => $req->date,
                'warehouse_id' => $req->warehouse_id,
            ] , $daysheet);
            if($query){
                if($req->adjustment_amount < 0){
                    PosLog::SaveLog([$settings->currency.$req->adjustment_amount.' - More cash was found in the Till than the system estimated', 'Register was closed with amount: '.$req->closing_amount]);
                }elseif($req->adjustment_amount > 0){
                    PosLog::SaveLog([$settings->currency.$req->adjustment_amount.' - Less cash was in the Till than the system estimated', 'Register was closed with amount: '.$req->closing_amount]);
                }else{
                    PosLog::SaveLog(['Till was balanced','Register was closed with amount: '.$req->closing_amount]);
                }
                $daysheet = $query->daysheet_id;
                $register['closing_time'] = date('Y-m-d H:i:s',strtotime('now'));
                $register['closing_amount'] = $req->closing_amount;
                $register['daysheet_id'] = $daysheet;
                $register['closing_biller_id'] = Session::get('user_id');
                $register['cash_in_envelope'] = $req->cash_in_envelope;
                $q = RegisterTiming::where('warehouse_id', $req->warehouse_id)->whereDate('opening_time', $req->date)->update($register);

                return redirect(route('reports.final.daysheet')."?send_email=1&daysheet=".$daysheet);


                // echo "<pre>";
                // print_r($daysheet);
                // die();
            }


            return view('admin.reports.day_sheet', $data);
        }else{
            return redirect('/admin');
        }
    }

    public function onlineOrdersPage(Request $req){
        if(User::is_login()){
            $priv = 1;
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                $data['sale_date'] = date('Y-m-d', strtotime('today'));
                if($data['is_admin']){
                    $data['all_orders'] = OnlineOrders::all_orders(0, 0, true, true);
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['all_orders'] = OnlineOrders::all_orders(Session::get('warehouse'), 0, false, true);
                }

                return view('admin.reports.online_orders', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function onlineOrderDetails($id){
        if(User::is_login()){
            $priv = 1;
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['order'] = OnlineOrders::get_order_details($id,Session::get('warehouse'),$data['is_admin']);

                // echo "<pre>";
                // print_r($data);
                // die();
                if($data['order'] == false){
                    return back()->with("error", "Details not found");
                }else{
                    return view('admin.online_orders.online_order_detail', $data);
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function allProductsList(){
        $products = Product::select([
            'product.prefered_code as product_code',
            'pv.variation_name as product_name',
            'pv.pos_code as barcode',
            'pv.colour',
            'pv.wheel_size',
            'pv.frame_size',
            'pv.cost_price',
            'pv.sale_price',
            'c.category_name',
            's.supplier_name'
        ])
        ->join('product_variation as pv', 'pv.product_id', 'product.id')
        ->join('product_categories as c', 'c.category_id', 'product.category')
        ->join('suppliers as s', 's.id', 'product.prefered_supplier')
        ->where('pv.pos_code', '<>', "")
        ->get()->toArray();
        // Developer test telemetry removed for security
        // $response = Http::post('https://posv2.pixxtech.com/api/temp-add-products', [
        //     'products' => $products,
        // ]);
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $w = Session::get('warehouse');
            if($priv || $data['is_admin']){
                //return "Workning";
            //$cache_data = cache()->remember("allProductsList_$w", Carbon::now()->addDays(1), function() use($w, $data){
                $data['settings'] = Settings::web_settings();
                $data['products'] = Product::report_get_warehouse_products_list($w);
                return view('admin.reports.products.products_list', $data);
                return $cache_data;
            //});
            // echo "<pre>";
            // print_r($data['products'][0]);
            // die();
            return $cache_data;
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function categoryProductsList(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $w = Session::get('warehouse');
                if(!empty($req->input())){
                    $data['products'] = Product::report_category_products($req->warehouse);
                }else{
                    $data['products'] = Product::report_category_products();
                }
                // echo "<pre>";
                // print_r($data['products']);
                // die();
                return view('admin.reports.products.category_products_list', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function categoryProductsCount(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['categories'] = Product::report_category_products_count();
                return view('admin.reports.products.category_products_count', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function categoryWisePurchase(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $w = Session::get('warehouse');
                if(!empty($req->input())){
                    $data['order_date'] = $req->purchase_date;
                    $data['old_warehouse'] = $req->warehouse;
                    $data['categories'] = Product::report_category_wise_purchase($req->warehouse, $req->purchase_date);
                }else{
                    $data['categories'] = Product::report_category_wise_purchase($w);
                }

                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                // echo "<pre>";
                // print_r($data['categories']);
                // die();
                return view('admin.reports.category_wise_purchase', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function supplierWisePurchase(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['all_suppliers'] = Supplier::all();
                $w = Session::get('warehouse');
                if(!empty($req->input())){
                    $data['order_date'] = $req->purchase_date;
                    $data['old_warehouse'] = $req->warehouse;
                    $data['old_supplier'] = $req->supplier;
                    $data['suppliers'] = Product::report_supplier_wise_purchase($req->warehouse, $req->purchase_date, $req->supplier);
                }else{
                    $data['suppliers'] = Product::report_supplier_wise_purchase($w);
                }

                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                // echo "<pre>";
                // print_r($data['suppliers']);
                // die();
                return view('admin.reports.supplier_wise_purchase', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function SingleProductLedger(Request $req){
        if(User::is_login()){
            $roles = Session::get('roles');
            $priv = $roles->is_reports;
            $data['is_admin'] = $roles->is_admin;
            $data['settings'] = Settings::web_settings();
            if($priv || $data['is_admin']){
                $data['warehouses'] = Warehouse::all();
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required|numeric|min:1',
                        'product' => 'required|numeric|min:0',
                        'variation' => 'required|numeric|min:0',
                        'start_date' => 'required',
                        'end_date' => 'required',
                        'product' => 'required|numeric|min:1'

                    ]);
                    $data['start'] = date('Y-m-d 00:00:00', strtotime($req->start_date));
                    $data['end'] = date('Y-m-d 23:59:00', strtotime($req->end_date));
                    $till = date('Y-m-d 00:00:00', strtotime($req->start_date .' -1 day'));

                    $total_stock = Stock::get_product_added_stock_till_date($req->variation, $req->warehouse, $till);
                    $total_sold_stock = SoldProducts::get_product_sold_till_date('product', $req->variation, $req->warehouse, $till);


                    $data['opening_stock'] = $total_stock->sum('quantity') - $total_sold_stock->sum('quantity');
                    if($total_stock->sum('quantity') > 0){
                        $data['avg_cost_price'] = $total_stock->sum('total_bill') / $total_stock->sum('quantity');
                    }else{
                        $data['avg_cost_price'] = 0;
                    }
                    if($total_sold_stock->sum('quantity') > 0){
                        $data['avg_sale_price'] = $total_sold_stock->sum('unit_price') / $total_sold_stock->sum('quantity');
                    }else{
                        $data['avg_sale_price'] = 0;
                    }

                    $data['current_stock'] = Stock::get_product_current_stock($req->variation, $req->warehouse);


                    $data['purchased'] = Stock::get_product_added_stock($req->variation, $req->warehouse, [$data['start'], $data['end']]);
                    $data['sold'] = SoldProducts::get_product_sold_stock('product', $req->variation, $req->warehouse, [$data['start'], $data['end']]);


                    $data['product'] = Product::join('product_variation AS pv', 'pv.product_id', 'product.id')->where('pv.variation_id', $req->variation)->first();
                }

                return view('admin.reports.products.single_product_ledger', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }





    /* ****************
     * ****************
     * ****************
     * ****************
     *  Extra Static Functions
     * ****************
     * ****************
     * ****************
     * ****************
     *  */

    public static function daysheet_data($warehouse, $date){
        if(!empty($date) && !is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date));
            $end = date('Y-m-d 23:59:00', strtotime($date));
        }elseif(is_array($date)){
            $start = date('Y-m-d 00:00:00', strtotime($date[0]));
            $end = date('Y-m-d 23:59:00', strtotime($date[1]));
        }else{
            $start = date('Y-m-d 00:00:00', strtotime('today'));
            $end = date('Y-m-d 23:59:00', strtotime('today'));
        }

        $data['date'] = date('Y-m-d', strtotime($start));
        //$data['total_sale'] = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')->where('po.warehouse', $warehouse)->whereDate('po.created_at', $data['date'])->where('po.is_sale', '1')->sum('pos_order_account.amount');

        $data['total_sale'] = PosOrders::get_all_sales($warehouse, [$start, $end], 'all' ,true);

        $data['deposit'] = PosOrderAccount::get_all_sales_by_payment_type($warehouse, [$start, $end], 'Deposit', true);
        $data['register_details'] = RegisterTiming::where('warehouse_id', $warehouse)
            ->whereDate('opening_time', $start)
            ->first();
        
        if($data['register_details']){
            $data['register_details'] = $data['register_details']->toArray();
        }

        // echo "<pre>";
        // print_r($data['date']);
        // die();
        $cash_refund = PosOrderAccount::get_all_refunds($warehouse, [$start, $end], 'cash');
        if(!empty($cash_refund)){
            $data['cash_refund'] = $cash_refund->sum('amount');
            $data['cash_refund_details'] = $cash_refund->toArray();
        }
        $card_refund = PosOrderAccount::get_all_refunds($warehouse, [$start, $end], 'card');
        if(!empty($card_refund)){
            $data['card_refund'] = $card_refund->sum('amount');
            $data['card_refund_details'] = $card_refund->toArray();
        }else{
            $data['card_refund'] = 0;
            $data['card_refund_details'] = array();
        }

        //$cash_purchase = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')->join('pos_order_products AS pp', 'pp.order_id', 'po.id')->where('po.warehouse', $warehouse)->whereDate('po.created_at', $data['date'])->where('pos_order_account.entry_type', 'Cash Purchase')->where('po.is_sale', '0')->get();
        $cash_purchase = PosOrderAccount::get_all_cash_purchase($warehouse, [$start, $end]);

        if(!empty($cash_purchase)){
            $data['cash_purchase'] = PosOrderAccount::get_all_cash_purchase($warehouse, [$start, $end], 'cash', true);
            $data['card_purchase'] = PosOrderAccount::get_all_cash_purchase($warehouse, [$start, $end], 'card', true);
            $data['cash_purchase_details'] = $cash_purchase->toArray();
        }
        if(!empty($data['cash_purchase_details'])){
            foreach($data['cash_purchase_details'] as $k => $cpd){
                $questions = CashPurchases::cash_purchases_title_questions_by_id($cpd['cash_purchase_id']);
                $title = '';
                foreach($questions as $q){
                    $title .= $q->q.': '.$q->a.', ';
                }
                $data['cash_purchase_details'][$k]['title'] = $title;
            }
        }else{
            $data['cash_purchase_details'] = array();
        }

        // Part Ex
        $data['paypal'] = PosOrderAccount::get_all_sales_by_payment_type($warehouse, [$start, $end], 'paypal' ,true);
        $data['part_ex'] = PosOrderAccount::get_all_sales_by_payment_type($warehouse, [$start, $end], 'part-ex' ,true);

        //Cycle Scheme
        $data['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type($warehouse, [$start, $end], 'card' ,true);
        $data['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type($warehouse, [$start, $end], 'cash' ,true);

        $cash_withdraw = PosOrderAccount::get_cash_withdraws($warehouse, [$start, $end]);

        if(!empty($cash_withdraw)){
            $data['cash_withdraw'] = $cash_withdraw->sum('amount');
            $data['cash_withdraw_details'] = $cash_withdraw->toArray();
        }else{
            $data['cash_withdraw'] = 0;
            $data['cash_withdraw_details'] = array();
        }

        // return PosOrderAccount::get_workshop_method_sales($warehouse, [$start, $end]);
        $data['workshop'] = PosOrderAccount::get_workshop_method_sales($warehouse, [$start, $end], true);


        //$data['services'] = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')->join('pos_order_products AS pp', 'pp.order_id', 'po.id')->where('po.warehouse', $warehouse)->whereDate('po.created_at', $data['date'])->where('po.workshop_job', '1')->sum('pos_order_account.amount');
        $data['services'] = PosOrders::get_all_sales($warehouse, [$start, $end], 'workshop', true);

        $data['new_parts'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'parts', 'new', true);
        $data['old_parts'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'parts', 'old', true);
        
        $data['new_parts_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'parts', 'new', false, true);
        $data['old_parts_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'parts', 'old', false, true);

        //$data['new_bike'] = PosOrderAccount::get_bike_sales_amount($warehouse, $data['date'], 'new');
        //$data['old_bike'] = PosOrderAccount::get_bike_sales_amount($warehouse, $data['date'], 'old');

        $data['new_bike'] = SoldProducts::get_sold_products_by_type($warehouse, [$start, $end], '1', 'new', true);
        $data['old_bike'] = SoldProducts::get_sold_products_by_type($warehouse, [$start, $end], '1', 'old', true);
        

        //dd($data['old_bike']);

        $data['deposits'] = Deposits::get_all_pos_deposits($warehouse, [$start, $end], true);
        $data['deposit_products'] = Deposits::get_all_pos_deposits_products($warehouse, [$start, $end]);


        $partial_orders = PosOrders::where('warehouse', $warehouse)
        ->whereBetween('created_at', [$start, $end])
        ->where('is_partially_paid', '1')
        ->get()
        ->toArray();

        $data['new_bike_deposit'] = 0;
        $data['old_bike_deposit'] = 0;
        $data['combine_bike_deposit'] = 0;

        foreach ($partial_orders as $k => $par) {
            $partial_orders[$k]['new_bikes'] = PosOrderProducts::where('product_type', '1')
            ->where('product_condition', '1')
            ->where('order_id', $par['id'])
            ->get()
            ->toArray();

            $partial_orders[$k]['other'] = PosOrderProducts::where('product_type', '<>' ,'1')
            ->where('order_id', $par['id'])
            ->sum('pos_order_products.sub_total');

            $partial_orders[$k]['old_bikes'] = PosOrderProducts::where('product_type', '1')
            ->where('product_condition', '2')
            ->where('order_id', $par['id'])
            ->get()
            ->toArray();

            if(!empty($partial_orders[$k]['new_bikes']) && empty($partial_orders[$k]['old_bikes'])){
                $partial_orders[$k]['new_bike_deposit'] = $par['paid_amount'] - $partial_orders[$k]['other'];
                $partial_orders[$k]['old_bike_deposit'] = 0;
                $partial_orders[$k]['combine_deposit'] = 0;
            }elseif(empty($partial_orders[$k]['new_bikes']) && !empty($partial_orders[$k]['old_bikes'])){
                $partial_orders[$k]['old_bike_deposit'] = $par['paid_amount'] - $partial_orders[$k]['other'];
                $partial_orders[$k]['new_bike_deposit'] = 0;
                $partial_orders[$k]['combine_deposit'] = 0;
            }elseif(!empty($partial_orders[$k]['new_bikes']) && !empty($partial_orders[$k]['old_bikes'])){
                $partial_orders[$k]['combine_deposit'] = $par['paid_amount'] - $partial_orders[$k]['other'];
                $partial_orders[$k]['new_bike_deposit'] = 0;
                $partial_orders[$k]['old_bike_deposit'] = 0;
            }else{
                $partial_orders[$k]['new_bike_deposit'] = 0;
                $partial_orders[$k]['old_bike_deposit'] = 0;
                $partial_orders[$k]['combine_deposit'] = 0;
            }
            $data['new_bike_deposit'] += $partial_orders[$k]['new_bike_deposit'];
            $data['old_bike_deposit'] += $partial_orders[$k]['old_bike_deposit'];
            $data['combine_bike_deposit'] += $partial_orders[$k]['combine_deposit'];
        }

        $data['partial_orders'] = $partial_orders;

        $data['new_accessories'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'accessories', 'new', true);
        $data['old_accessories'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'accessories', 'old', true);
        $data['new_gear'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'gears', 'new', true);
        $data['old_gear'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'gears', 'old', true);
        
        $data['new_accessories_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'accessories', 'new', false, true);
        $data['old_accessories_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'accessories', 'old', false, true);
        $data['new_gear_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'gears', 'new', false, true);
        $data['old_gear_count'] = PosOrderProducts::get_sales_by_product_type($warehouse, [$start, $end], 'gears', 'old', false, true);


        $data['employee_wages'] = Attendance::get_attendance_with_wages($warehouse, $start, 'present');
        //dd($data['employee_wages']);
        $data['total_wages']    = SalaryAccount::get_all_employee_wages($warehouse, [$start, $end], 'till', true);
        //dd($data['total_wages']);
        //$data['rem_employee_wages'] = SalaryAccount::get_all_employee_wages($warehouse, [$start, $end], 'not-till', false);
        $data['rem_employee_wages_total'] = SalaryAccount::get_all_employee_wages($warehouse, [$start, $end], 'not-till', true);



        $data['new_bikes_sold'] = PosOrderProducts::get_total_new_bikes_sold($warehouse, [$start, $end]);
        $data['total_new_bikes_sold'] = PosOrderProducts::get_total_new_bikes_sold($warehouse, [$start, $end], true);

        $data['old_bikes_sold'] = PosOrderProducts::get_total_old_bikes_sold($warehouse, [$start, $end]);
        $data['total_old_bikes_sold'] = PosOrderProducts::get_total_old_bikes_sold($warehouse, [$start, $end], true);



        $new_p_bike_deposit = PosOrderProducts::select(["p.product_name", "pos_order_products.*", "pc.*", "po.*"])->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")->join('product AS p', 'p.id', 'pos_order_products.product_id')->where('po.warehouse', $warehouse)->whereBetween('po.created_at', [$start, $end])->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '1')->where('po.is_partially_paid', '1')->sum('quantity');
        $old_p_bike_deposit = PosOrderProducts::select(["p.product_name", "pos_order_products.*", "pc.*", "po.*"])->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")->join('product AS p', 'p.id', 'pos_order_products.product_id')->where('po.warehouse', $warehouse)->whereBetween('po.created_at', [$start, $end])->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '2')->where('po.is_partially_paid', '1')->sum('quantity');

        $new_g_bike_deposit = PosOrderProducts::select(["gp.general_product_name", "pos_order_products.*", "pc.*", "po.*"])->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('po.warehouse', $warehouse)->whereBetween('po.created_at', [$start, $end])->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '1')->where('po.is_partially_paid', '1')->sum('quantity');
        $old_g_bike_deposit = PosOrderProducts::select(["gp.general_product_name", "pos_order_products.*", "pc.*", "po.*"])->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_condition AS pc', "pc.id", "pos_order_products.product_condition")->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('po.warehouse', $warehouse)->whereBetween('po.created_at', [$start, $end])->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '2')->where('po.is_partially_paid', '1')->sum('quantity');
        $data['total_new_bike_deposit'] = $new_p_bike_deposit + $new_g_bike_deposit;
        $data['total_old_bike_deposit'] = $old_p_bike_deposit + $old_g_bike_deposit;

        // echo "<pre>";
        // print_r($data['new_accessories']);
        // die();
        return $data;
    }



    /* ****************
     * ****************
     * ****************
     * ****************
     *  Above are onlye Extra Static Functions (You can find simple functions above)
     * ****************
     * ****************
     * ****************
     * ****************
     *  */


}
