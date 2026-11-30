<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Settings;
use App\Models\Gallery;
use App\Models\Warehouse;
use App\Models\PosCustomers;
use App\Models\Tax;
use App\Models\Service;
use App\Models\PosOrders;
use App\Models\PosOrderProducts;
use App\Models\PosOrderAccount;
use App\Models\StockDetails;
use App\Models\Country;
use App\Models\Workshop;
use App\Models\WorkshopProducts;
use App\Models\ProductType;
use App\Models\POSGeneralProducts;
use App\Models\CustomerCustomFields;
use App\Models\BikesInventory;
use App\Models\OnlineBookings;

use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use Session;
use Storage;

class workshopController extends Controller
{
    public function viewWorkshopJobs(Request $req)
    {
        if(User::is_login()){
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            if ($priv || $data['is_admin']){
                $data['settings'] = Settings::where('id', Settings::web_settings_id())->first();

                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::all();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                if(!empty($req->input())){
                    $req->validate([
                        'warehouse' => 'required|numeric',
                    ]);
                    $data['all_jobs'] = Workshop::get_all_jobs($req->warehouse, $req->job_type, [$req->start_date, $req->end_date]);
                    // echo "<pre>";
                    // print_r($data['all_jobs']);
                    // die();
                }
                return view("admin.workshop.view_booked_workshops", $data);
            }else{
                return view("admin.errors.404");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteWorkshopJob($id)
    {
        if(User::is_login()){

            $priv = Roles::is_allowed('is_pos', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Workshop::where("job_id", $id)->delete();
                if($query){
                    return back()->with("success", "Job has been deleted.");
                }else{
                    return back()->with("error", "Job not found.");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function cancelWorkshopJob($id)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_pos', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query=Workshop::where("job_id", $id)->update([
                    'job_status' => 'Canceled',
                    'is_cancelled' => '1',
                    'cancelled_date' => date('Y-m-d H:i:s', strtotime('now'))
                ]);
                if($query){
                    $res['status'] = 'success';
                    $res['msg'] = 'Job Canceled';
                    return $res;
                }else{
                    $res['status'] = 'error';
                    $res['msg'] = 'Job not found';
                    return $res;
                }

            }else{
                $res['status'] = 'error';
                $res['msg'] = 'Not Allowed';
                return $res;
            }
        }else{
            return redirect('/admin/login');
        }
    }
    //Wordpress Plugin
    public function saveBookingOnServer(Request $req){
        $book = $req->booking;
        if(!empty($book['booking_code']))$booking['booking_code'] = $book['booking_code'];
        if(!empty($book['comments']))$booking['comments'] = $book['comments'];
        if(!empty($book['price']))$booking['price'] = $book['price'];
        if(!empty($book['duration']))$booking['duration'] = $book['duration'];
        if(!empty($book['coupon_discount']))$booking['coupon_discount'] = $book['coupon_discount'];
        if(!empty($book['payment_portion']))$booking['payment_portion'] = $book['payment_portion'];
        if(!empty($book['start_time']))$booking['start_time'] = $book['start_time'];
        if(!empty($book['end_time']))$booking['end_time'] = $book['end_time'];
        $booking['warehouse_id'] = $req->shop;
        $b = OnlineBookings::create($booking);
        if($b){
            if(!empty($book['customer']))$data['customer'] = $book['customer'];
            if(!empty($book['services']))$data['services'] = $book['services'];
            $q = Storage::disk('local')->put('online_bookings/'.$b->booking_id, json_encode($data));
            $res['success'] = true;
            $res['msg'] = $req->input();
            return $res;
        }

        $res['success'] = false;
        $res['msg'] = '';
        return $res;
        //return Warehouse::getAllWarehouses();
    }
}
