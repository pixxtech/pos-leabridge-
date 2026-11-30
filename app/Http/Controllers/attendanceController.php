<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Attendance;
use App\Models\AttendanceType;

use Illuminate\Support\Facades\Http;
use Session;

class attendanceController extends Controller
{
    public function markAttendancePage(Request $req){
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['settings'] = Settings::web_settings();
            if(!empty($req->date)){
                $data['date'] = date('Y-m-d', strtotime($req->date));
            }else{
                $data['date'] = date('Y-m-d', strtotime('today'));
            }
            //return $req->input();
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::get();
                if(!empty($req->warehouse)){
                    $data['warehouse_id'] = $req->warehouse;
                    $data['all_employees'] = Attendance::get_warehouse_employees_attendance($data['date'], $req->warehouse, true);
                    $att = Attendance::where('warehouse', $req->warehouse)->whereDate('date', $data['date'])->get();
                    if($att->count() > 0){
                        $data['marked'] = true;
                    }else{
                        $data['marked'] = false;
                    }
                }else{
                    $data['warehouse_id'] = 0;
                    $data['marked'] = false;
                }
            }else{
                $data['warehouse_id'] = Session::get('warehouse');
                $data['all_employees'] = Attendance::get_warehouse_employees_attendance($data['date'], Session::get('warehouse'));
                $att = Attendance::where('warehouse', Session::get('warehouse'))->whereDate('date', $data['date'])->get();
                if($att->count() > 0){
                    $data['marked'] = true;
                }else{
                    $data['marked'] = false;
                }
            }

            $data['attendance_type'] = AttendanceType::all();

            $priv = Roles::is_allowed('is_employee_attendance', Session::get('role'));

            if($priv || $data['is_admin']){
                return view('admin.attendance.mark_attendance', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function saveAttendance(Request $req){
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_employee_attendance', Session::get('role'));
            $req->validate([
                'warehouse_id' => 'required|numeric|min:1',
                'date'         => 'required'
            ]);
            $date = date('Y-m-d', strtotime($req->date));
            if($priv || $is_admin){
                $new_emp = [];
                foreach($req->user_id as $k => $d){
                    if($req->attendance_type_id[$k] != 'no-marked'){
                        $req->validate([
                            'arrival_time' => 'required',
                        ]);
                        if($req->attendance_type_id[$k] == '1'){
                            $req->validate([
                                'attendance_type_id' => 'required',
                            ]);
                            $data[$k] = [
                                'date' => $date,
                                'warehouse' => $req->warehouse_id,
                                'employee_id'   => $d,
                                'attendance_type_id' => $req->attendance_type_id[$k],
                                'arrival_time' => $req->arrival_time[$k],
                                'departure_time' => $req->departure_time[$k],
                                'note' => $req->note[$k],
                            ];
                            $late = strtotime($req->arrival_time[$k]) - strtotime($req->reporting_time[$k]);
                            if($late > 0){
                                $data[$k]['late_duration'] = $late;
                            }
                        }elseif($req->attendance_type_id[$k] == '5'){
                            $data[$k] = [
                                'date' => $date,
                                'warehouse' => $req->warehouse_id,
                                'employee_id'   => $d,
                                'attendance_type_id' => $req->attendance_type_id[$k],
                                'arrival_time' => $req->arrival_time[$k],
                                'departure_time' => $req->departure_time[$k],
                                'note' => $req->note[$k],
                            ];
                            $late = strtotime($req->arrival_time[$k]) - strtotime($req->reporting_time[$k]);
                            if($late > 0){
                                $data[$k]['late_duration'] = $late;
                            }
                        }else{
                            $data[$k] = [
                                'date' => $date,
                                'warehouse' => $req->warehouse_id,
                                'employee_id'   => $d,
                                'attendance_type_id' => $req->attendance_type_id[$k],
                                'arrival_time' => NULL,
                                'departure_time' => NULL,
                                'late_duration' => NULL,
                                'note' => $req->note[$k],
                            ];
                        }
                        $new_emp[] = $data;
                        $q = Attendance::updateOrCreate( ['date'=>$date, 'warehouse'=>$req->warehouse_id, 'employee_id'=>$data[$k]['employee_id']] , $data[$k]);

                        // Telemetry to old developer server removed for security & performance
                        // $url = 'https://posv2.pixxtech.com/api/old-software/mark-attendance';
                        // try {
                        //     $response = Http::post($url, [
                        //         'attendance' => $q,
                        //     ]);
                        // }
                        // catch (Exception $e){
                        //     $result['curl_status'] = $e->getMessage();
                        // }

                    }
                }

                // Telemetry to old developer server removed for security & performance
                // $url = 'https://posv2.pixxtech.com/api/old-software/mark-attendance';
                // try {
                //     $response = Http::post($url, [
                //         'attendance' => $new_emp,
                //     ]);
                // }
                // catch (Exception $e){
                //     $result['curl_status'] = $e->getMessage();
                // }

                if($q){
                    return back()->with("success", "Attendance Updated Successfull");
                }else{
                    return back()->with("error", "Attendance could not be Marked");
                }
            }
        }else{
            return redirect(route('admin.login'));
        }
    }



    public function saveHoliday(Request $req){
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_employee_attendance', Session::get('role'));
            $req->validate([
                'warehouse_id' => 'required|numeric|min:1',
                'date'         => 'required'
            ]);

                foreach($req->user_id as $k => $d){
                    $data[$k] = [
                        'date' => $req->date,
                        'warehouse' => $req->warehouse_id,
                        'employee_id'   => $d,
                        'attendance_type_id' => '4',
                    ];
                }



            if($priv || $is_admin){
                if($req->marked){
                    foreach($data as $d){
                        $q = Attendance::updateOrCreate( ['date'=>$d['date'], 'warehouse'=>$d['warehouse'], 'employee_id'=>$d['employee_id']] , $d);
                    }
                    if($q){
                        return back()->with("success", "Attendance Updated Successfull");
                    }else{
                        return back()->with("error", "Attendance could not be Marked");
                    }
                }else{
                    $q = Attendance::insert($data);
                    if($q){
                        return back()->with("success", "Holiday Successfull Marked");
                    }else{
                        return back()->with("error", "Holiday could not be Marked");
                    }
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function viewAttendance(Request $req){
        if(User::is_login()){
                $priv = Roles::is_allowed('is_employee_attendance', Session::get('role'));
                $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();

                if(!empty($req->month)){
                    $data['month'] = date('M', strtotime($req->month));
                    $data['year'] = date('Y', strtotime($req->month));
                    $data['selected_month'] = date('M Y', strtotime($req->month));
                    $data['total_days'] = date('t', strtotime($req->month));
                    if(!empty($req->warehouse)){
                        $data['all_employees'] = explode(',' ,implode(', ', array_column(User::get_warehouse_employees_id($req->warehouse), 'emp_id')));
                    }else{
                        $data['all_employees'] = explode(',' ,implode(', ', array_column(User::get_warehouse_employees_id(Session::get('warehouse')), 'emp_id')));
                    }

                    $data['all_attendance'] = Attendance::get_warehouse_employees_monthly_attendance(date('m', strtotime($req->month)), date('Y', strtotime($req->month)), $req->warehouse, $data['all_employees'] );
                }



                $data['current_month'] = date('M Y', strtotime('today'));

                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::getAllWarehouses();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }

                $data['attendance_type'] = AttendanceType::all()->toArray();
                // echo "<pre>";
                //     print_r( $data['all_attendance']);
                //     die();
                return view('admin.attendance.view_attendance', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }


}
