<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use App\Models\SalaryAccount;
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
use App\Models\CashPurchases;
use App\Models\PartEx;
use App\Models\BikesInventory;
use App\Models\PosLog;
use App\Models\SoldProducts;
use App\Models\Deposits;
use App\Models\OnlineBookings;
use App\Models\RegisterTiming;

use App\Http\Controllers\mailController;
use Illuminate\Support\Facades\Http;

use Carbon\Carbon;
use Session;

use Storage;


class posController extends Controller
{
    public function index(Request $req)
    {

        if(User::is_login()){

            $data['roles'] = Session::get('roles');
            if($data['roles']['is_pos'] || $data['roles']['is_admin']){

                $w = Settings::active_warehouse();
                $u = Session::get('user_id');

                $date = date('Y-m-d', strtotime('today'));
                if(!empty($req->date)){
                    $date = date('Y-m-d', strtotime($req->date));
                }
                if(!empty($req->admin_open)){
                    $data['admin_open'] = 1;
                }
                $data['date'] = $date;
                $data['warehouse'] = Session::get('warehouse');
                if(!empty($req->warehouse)){
                    $data['warehouse'] = $req->warehouse;
                }
                $data['warehouse_details'] = Warehouse::get_warehouse_details($data['warehouse']);

                $is_open = RegisterTiming::where('warehouse_id', $data['warehouse'])->whereDate('opening_time', $date)->first();


                if(empty($is_open) && empty($data['admin_open'])){
                    $data['biller_id'] = Session::get('user_id');
                    $data['settings'] = Settings::web_settings();

                    $latest = RegisterTiming::where('warehouse_id', $data['warehouse'])->latest('opening_time')->first();
                    if(!empty($latest)){
                        $data['last_closing_amount'] = $latest->closing_amount;
                    }else{
                        $data['last_closing_amount'] = 0;
                    }

                    return view('pos.opening_register', $data);
                }else if(empty($data['admin_open'])){
                    if(!empty($is_open->closing_time) && !empty($is_open->daysheet_id)){
                        $data['daysheet_id'] = $is_open->daysheet_id;
                        return view('pos.already_closed', $data);
                    }
                }
                //$cache_data = cache()->remember("pos_page_$w-$u", Carbon::now()->addHours(2), function() use($w, $data){
                    if($data['roles']['is_pos_multi_warehouse']  || $data['roles']['is_admin']){
                        $data['warehouses'] = Warehouse::getAllWarehouses();
                    }else{
                        $data['warehouse'] = $data['warehouse'];
                    }

                    $data['custom_fields']  = CustomerCustomFields::all_active_pos_fields();
                    $data['general_products'] = POSGeneralProducts::all_general_products();
                    $data['taxes'] = Tax::where('for_products', '1')->get();

                    $data['sale_person'] = User::find(Session::get('user_id'));
                    $data['countries'] = Country::all_countries();
                    $data['settings'] = Settings::web_settings();
                    $data['online_bookings'] = OnlineBookings::get_bookings_by_date($data['warehouse'], $date);
                    // $data['bike_questions']  = CustomerCustomFields::get_cash_purchase_bike_questions();
                    $data['bike_questions_files']  = CustomerCustomFields::get_cash_purchase_bike_questions(true);

                    $cache_data = view('pos.pos_index', $data)->render();
                    return $cache_data;
               //});
                return $cache_data;
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function posWorkshop()
    {
        if(User::is_login()){
            $data['roles'] = Session::get('roles');
            if($data['roles']['is_pos']){

                $w = Session::get('warehouse');
                $u = Session::get('user_id');

                $date = date('Y-m-d', strtotime('today'));

                $data['warehouse'] = Session::get('warehouse');
                $data['general_products'] = POSGeneralProducts::all_general_products();
                $data['sale_person'] = User::find(Session::get('user_id'));
                $data['settings'] = Settings::web_settings();
                $data['pending_jobs'] = Workshop::pending_jobs($w);
                $cache_data = view('pos.workshop.main', $data)->render();
                return $cache_data;
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function index2()
    {
        if(User::is_login()){
            $data['roles'] = Session::get('roles');
            if($data['roles']['is_pos']){

                $w = Settings::active_warehouse();
                $u = Session::get('user_id');

                $date = date('Y-m-d', strtotime('today'));
                if($data['roles']['is_admin']){
                    $is_open = RegisterTiming::where('warehouse_id', $w)->whereDate('opening_time', $date)->first();
                }else{
                    $is_open = RegisterTiming::where('warehouse_id', Session::get('warehouse'))->whereDate('opening_time', $date)->first();
                }

                if(empty($is_open)){
                    $data['biller_id'] = Session::get('user_id');
                    $data['settings'] = Settings::web_settings();
                    $data['warehouse'] = Session::get('warehouse');
                    $data['warehouse_details'] = Warehouse::get_warehouse_details(Session::get('warehouse'));
                    $latest = RegisterTiming::where('warehouse_id', Session::get('warehouse'))->latest('opening_time')->first();
                    if(!empty($latest)){
                        $data['last_closing_amount'] = $latest->closing_amount;
                    }else{
                        $data['last_closing_amount'] = 0;
                    }

                    return view('pos.opening_register2', $data);
                }else{
                    if($is_open->closing_time != "" && $is_open->daysheet_id != ""){
                        $data['daysheet_id'] = $is_open->daysheet_id;
                        return view('pos.already_closed', $data);
                    }
                }
                //$cache_data = cache()->remember("pos_page_$w-$u", Carbon::now()->addHours(2), function() use($w, $data){
                    if($data['roles']['is_pos_multi_warehouse']  || $data['roles']['is_admin']){
                        $data['warehouses'] = Warehouse::getAllWarehouses();
                    }else{
                        $data['warehouse'] = Session::get('warehouse');
                    }

                    $data['custom_fields']  = CustomerCustomFields::all_active_pos_fields();
                    $data['general_products'] = POSGeneralProducts::all_general_products();
                    $data['taxes'] = Tax::where('for_products', '1')->get();

                    $data['sale_person'] = User::find(Session::get('user_id'));
                    $data['countries'] = Country::all_countries();
                    $data['settings'] = Settings::web_settings();
                    $cache_data = view('pos.pos_2', $data)->render();
                    return $cache_data;
               //});
                return $cache_data;
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function openRegister(Request $req)
    {
        if(User::is_login()){
            if(empty($req->input())){
                return view('admin.errors.404');
            }
            if($req->biller_id == '' || $req->biller_id == '0'){
                $data['opening_biller_id'] = Session::get('user_id');
            }else{
                $data['opening_biller_id'] = $req->biller_id;
            }

            if($req->warehouse == '' || $req->warehouse == '0'){
                $data['warehouse_id'] = Session::get('warehouse');
            }else{
                $data['warehouse_id'] = $req->warehouse;
            }

            $data['opening_amount'] = $req->opening_amount;
            if($req->previous_closing_amount != $req->opening_amount){
                $data['opening_diff'] = ($req->opening_amount - $req->previous_closing_amount);
            }else{
                $data['opening_diff'] = 0;
            }
            $data['opening_time'] = date('Y-m-d H:i:s',strtotime('now'));
            $query = RegisterTiming::insert($data);
            if($query){
                PosLog::SaveLog('Shop opened with amount: '.$req->opening_amount);
                if($data['opening_diff'] < 0){
                    PosLog::SaveLog('Till was lesser than previous by amount: '.abs($data['opening_diff']));
                }elseif($data['opening_diff'] > 0){
                    PosLog::SaveLog('Till was more than previous by amount: '.abs($data['opening_diff']));
                }elseif($data['opening_diff'] == 0){
                    PosLog::SaveLog('Till was checked by the biller and there was no difference.');
                }
                return redirect(route('pos'));
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }

        }else{
            return redirect('/admin/login');
        }
    }

    public function openPreviousRegister(Request $req)
    {
        if(User::is_login()){
            $data['roles'] = Session::get('roles');

            if(!$data['roles']["is_admin"]){
                return view('admin.errors.404');
            }

            $data['warehouses'] = Warehouse::getAllWarehouses();
            return view('pos.open_previous_register', $data)->render();

        }else{
            return redirect('/admin/login');
        }
    }

    public function posJsSave(Request $req){
        // return $req->input();
        // echo "<pre>";
        // print_r($req->input());
        // die();

        $req->validate([
            'warehouse_id'  =>    'required|numeric|min:1',
            'sale_person'  =>    'required|numeric|min:1',
            'paying_amount' => 'required|numeric|min:0'
        ]);


        if(empty($req->previous_open) && empty($req->order_date) && empty($req->admin_open)){
            $close_check = RegisterTiming::where('warehouse_id', $req->warehouse_id)->whereDate('opening_time', date('Y-m-d', strtotime('now')))->first();
            if(!empty($close_check)){
                if(!empty($close_check->closing_time) && !empty($close_check->daysheet_id)){
                    $result['status'] = 'Error';
                    $result['msg'] = 'Register is already Closed.';
                    $result['already_closed'] = true;
                    return $result;
                }
            }
        }

        $order_date = date('Y-m-d H:i:s', strtotime('now'));

        if(!empty($req->order_date)){
            $order_date = date('Y-m-d H:i:s', strtotime($req->order_date));
            $pos_order['created_at'] = $order_date;
        }

        $pos_order['warehouse'] = $req->warehouse_id;
        $pos_order['biller_id'] = $req->sale_person;
        $pos_order['customer_id'] = $req->customer_id;
        $pos_order['total_items'] = $req->item;
        $pos_order['total_quantity'] = $req->total_qty;
        if(!empty($req->discount)){
            $pos_order['total_discount'] = array_sum($req->discount);
        }else{
               $pos_order['total_discount'] = 0;
        }
        if(!empty($req->tax)){
            $pos_order['total_tax'] = array_sum($req->tax);
        }else{
               $pos_order['total_tax'] = 0;
        }

        $pos_order['total_amount'] = (float) $req->total_price;
        $pos_order['order_discount'] = $req->order_discount;
        $pos_order['order_tax_rate'] = $req->order_tax_rate;
        $pos_order['order_tax'] = $req->order_tax;
        $pos_order['order_shipping'] = $req->shipping_cost;
        $pos_order['grand_total'] = $req->grand_total;
        $pos_order['received_amount'] = $req->paying_amount;
        $pos_order['change_amount'] = $req->change_amount;
        if((float) $req->change_amount >= 0){
            $pos_order['paid_amount'] = abs($req->paying_amount - $req->change_amount);
        }else{
            $pos_order['change_amount'] = 0;
            $pos_order['paid_amount'] = abs($req->paying_amount);

        }
        $pos_order['is_partially_paid'] = 1;
        if($pos_order['paid_amount'] >= $pos_order['grand_total']){
            $pos_order['is_partially_paid'] = 0;
            $pos_order['is_order_completed'] = 1;
            $pos_order['order_completed_date'] = $order_date;
        }

        //$pos_order['paid_amount'] = $req->paid_amount;
        $pos_order['is_sale'] = (int) $req->is_sale;
        if(is_array($req->sale_note) && !empty($req->sale_note)){
            $pos_order['sale_note'] = implode(',', $req->sale_note);
        }else{
            $pos_order['sale_note'] = $req->sale_note;
        }
        $pos_order['amount_split'] = $req->split_amount;

        if(!empty($req->paid_by_id)){
            $pos_order['payment_method'] = $req->paid_by_id;
        }else{
            $pos_order['payment_method'] = 0;
        }

        $pos_order['workshop_job'] = $req->workshop_job;
        $pos_order['workshop_job_id'] = $req->workshop_job_id;

        $pos_order['is_cash_purchase'] = $req->is_cash_purchase;
        $pos_order['cash_purchase_id'] = $req->cash_purchase_id;

        $pos_order['is_part_ex'] = $req->is_part_ex;
        $pos_order['part_ex_id'] = $req->part_ex_id;

        $pos_order['order_status'] = '3';

        if($pos_order['payment_method'] == 'Paypal'){
            //Paypal Gateway
            $pos_order['order_status'] = '3';
        }

        if($pos_order['payment_method'] == 'Workshop'){
            $pos_order['order_status'] = '6';
            $pos_order['is_sale'] = 0;
        }

        if($req->sale_status == 'Draft'){
            $pos_order['order_status'] = '1';
        }

        if($req->sale_status == 'no-sale'){
            $pos_order['order_status'] = '6';
            $pos_order['payment_method'] = "No Sale";
        }

        if($req->sale_status == 'Withdraw'){
            $pos_order['payment_method'] = "Cash Withdraw";
        }

        if($req->split_amount){
            $pos_order['payment_method'] = "Split";
            $pos_order['is_sale'] = 1;
        }

        if($req->sale_status == 'Cash Refund' || $req->sale_status == 'Card Refund' || $req->sale_status == 'Cash Purchase' || $req->sale_status == 'Part Ex'){
            $pos_order['payment_method'] = $req->sale_status;
        }

        if($req->sale_status == 'Cash Refund' || $req->sale_status == 'Card Refund' || $req->sale_status == 'Cash Purchase'){
            $pos_order['is_sale'] = 0;
        }

        if($req->sale_status == 'Cash Refund' || $req->sale_status == 'Card Refund' || $req->sale_status == 'Cash Purchase' || $req->sale_status == 'Withdraw'){
            $is_negative = 1;
        }else{
            $is_negative = 0;
        }

        $ref = PosOrders::get_pos_ref_invoice($req->warehouse_id, $pos_order['payment_method']);
        $pos_order['ref_no'] = $ref['ref_no'];
        $pos_order['invoice_no'] = $ref['invoice_no'];

        if(empty($pos_order['payment_method']) || $pos_order['payment_method'] == '0'){
            $result['status'] = 'Error';
            $result['msg'] = 'Kindly re-confirm the Payment Method.';
            $result['order'] = 'Error';
            return $result;
        }
        $query = PosOrders::create($pos_order);

        if($query){
            if(!empty($req->admin_open)){
                PosOrders::where('id', $query->id)->update(['created_at'=> $order_date, 'updated_at'=> $order_date]);
            }
            if(trim($req->refund_ref_no) != ''){
                PosOrders::where('ref_no', trim($req->refund_ref_no))->update(['is_refunded'=> '1']);
            }
            //$order_id = PosOrders::get_order_id($pos_order['ref_no']);
                $order_id = $query->id;
                $pos_items = [];
                $stock_items = [];
                $new_soft_sold_products = [];
            if($req->sale_status != 'no-sale'){

                $bike = array();
                foreach($req->qty as $k => $q){

                    if($req->type[$k] == '1' && (int) $req->product_id[$k] > 0 && (int) $req->variation_id[$k] > 0 && !empty($req->db_number[$k])){
                        $bike[$k]['warehouse'] = $pos_order['warehouse'];
                        $bike[$k]['bike_status_id'] = 1;
                        $bike[$k]['product_id'] = (int) $req->product_id[$k];
                        $bike[$k]['variation_id'] = (int) $req->variation_id[$k];
                        $bike[$k]['db_number'] = (int) $req->db_number[$k];
                        $bike[$k]['sold'] = 1;
                    }
                    if($pos_order['is_partially_paid'] == '0'){
                        if($req->item_type[$k] != 'Withdraw' && $req->item_type[$k] != 'Workshop'){
                            //dd($req->type[$k]);
                            if($req->gen_product_id[$k] != '0' && $req->gen_product_id[$k] != ""){
                                $sold_item['item_type'] = 'general product';
                                $sold_item['item_type_id'] = (int) $req->gen_product_id[$k];
                            }else{
                                if($req->type[$k] == '1'){
                                    $sold_item['item_type'] = 'bike';
                                    $sold_item['item_type_id'] = (int) $req->product_id[$k];
                                }else{
                                    $sold_item['item_type'] = 'product';
                                    $sold_item['item_type_id'] = (int) $req->variation_id[$k];
                                }
                            }

                            $sold_item['sold_by'] = 'pos';
                            $sold_item['sold_by_id'] = $order_id;
                            $sold_item['unit_price'] = $req->net_unit_price[$k];
                            $sold_item['quantity'] =  $q;
                            $sold_item['sold_date'] = $order_date;
                            $sold_item['item_title'] = $req->product_sale_note[$k];
                            $sold_item['warehouse'] = $req->warehouse_id;
                            $sold_item['product_type'] = (int) $req->type[$k];
                            $sold_item['product_condition'] = (int) $req->condition[$k];

                            SoldProducts::create($sold_item);
                            if(!empty($req->product_id[$k])){
                                $pr = Product::where("id", (int) $req->product_id[$k])->first();
                                if($pr){
                                    $sold_item['item_type_id'] = $pr->new_product_id;
                                    $new_soft_sold_products[] = $sold_item;
                                }
                            }


                        }
                    }



                    $pos_items[$k] = [
                        'order_id' => $order_id,
                        'is_general_title' => $req->is_general_title[$k],
                        'product_id' => (int) $req->product_id[$k],
                        // 'db_number' => (int) $req->db_number[$k],
                        'gen_product_id' => (int) $req->gen_product_id[$k],
                        'is_general' => (int) $req->is_general[$k],
                        'variation_id' => (int) $req->variation_id[$k],
                        'service_id' => (int) $req->service_id[$k],
                        'quantity' => $q,
                        'net_unit_price' => $req->net_unit_price[$k],
                        'discount' => $req->unit_discount[$k],
                        'tax_rate' => $req->tax_rate[$k],
                        'tax' => $req->tax[$k],
                        'sub_total' => $req->subtotal[$k],
                        'product_type' => (int) $req->type[$k],
                        'product_condition' => (int) $req->condition[$k],
                        'workshop_job_id' => (int) $req->product_workshop_job_id[$k],
                        'part_ex_id' => (int) $req->product_part_ex_id[$k],
                        'cash_purchase_id' => (int) $req->product_cash_purchase_id[$k],
                        'product_sale_note' => $req->product_sale_note[$k],
                    ];


                    if(empty($pos_items[$k]['product_sale_note']) && empty($pos_items[$k]['is_general_title']) && $pos_items[$k]['is_general_title'] != '0')
                        $pos_items[$k]['product_sale_note'] = $pos_items[$k]['is_general_title'];

                    if(!empty($req->item_type[$k])){
                        $pos_items[$k]['item_type'] = $req->item_type[$k];
                    }
                    if(!empty($req->item_type_id[$k])){
                        $pos_items[$k]['item_type_id'] = $req->item_type_id[$k];
                    }



                    if($req->sale_status == 'Withdraw'){
                        $pos_items[$k]['net_unit_price'] = $req->net_unit_price[$k];
                        $pos_items[$k]['discount'] = '0';
                        $pos_items[$k]['sub_total'] = $req->subtotal[$k];
                    }

                    if((int) $req->product_id[$k] != 0){
                        $stock_items[$k] = [
                            'product_id' => (int) $req->product_id[$k],
                            'variation_id' => (int) $req->variation_id[$k],
                            'quantity' => $q,
                            'warehouse' => $pos_order['warehouse'],
                            'product_condition' => (int) $req->variation_id[$k]

                        ];
                    }



                    if((int) $req->product_cash_purchase_id[$k] != 0){
                        CashPurchases::where('cash_purchase_id', $req->product_cash_purchase_id[$k])->update(['is_sold' => '1', 'cash_purchase_sold_time' => $order_date, 'cash_purchase_sold_amount' => $req->subtotal[$k]]);
                    }

                    if((int) $req->product_part_ex_id[$k] != 0){
                        PartEx::where('part_ex_id', $req->product_part_ex_id[$k])->update(['is_sold' => '1', 'part_ex_sold_time' => $order_date, 'part_ex_sold_amount' => $req->subtotal[$k]]);
                    }

                }

                // echo "<pre>";
                // print_r($stock_items);
                // die();
                //$sold_pr_for_new = SoldProducts::whereBetween("sold_date", ["2022-12-07 00:00:00", "2022-12-15 23:59:59"])->where("warehouse", "<>", "6")->get()->toArray();


                // Telemetry to old developer server removed for security & performance
                // $url = 'https://posv2.pixxtech.com/api/old-software/update-stock-on-order';
                // try {
                //     $response = Http::post($url, [
                //         'products' => $new_soft_sold_products,
                //     ]);
                // }
                // catch (Exception $e){
                //     $result['curl_status'] = $e->getMessage();
                // }

                //Storage::disk('local')->put("custom-logs/js-save-add-products.txt", json_encode($response->body()));
                $pos_query = PosOrderProducts::insert($pos_items);
                if($pos_query){
                    $stock_query = StockDetails::stock_purchased($stock_items);
                    if($stock_query){
                        if($req->sale_status == 'Draft'){
                            $result['status'] = 'Success';
                            $result['msg'] = 'Order Placed as Draft';
                            $result['order'] = 'Draft';
                            return $result;
                        }else{
                            if(!empty($bike)){
                                foreach($bike as $b){
                                    BikesInventory::updateOrCreate(['db_number' => $b['db_number'], 'product_id' => $b['product_id'], 'variation_id' => $b['variation_id']], $b);
                                }
                            }
                            if($req->split_amount){
                                foreach ($req->split_paying_amount as $k => $val) {
                                    if((float) $val > 0){
                                        $acc[$k]['order_id'] = $query->id;
                                        $acc[$k]['ref_no'] = $query->ref_no;
                                        $acc[$k]['customer_id'] = $query->customer_id;
                                        $acc[$k]['biller_id'] = $query->biller_id;
                                        $acc[$k]['amount'] = $val;

                                        if (strpos($req->split_paid_by[$k], ':') !== false) {
                                            $type = explode(':', $req->split_paid_by[$k]);
                                            $acc[$k]['entry_type'] = $type[0];
                                            if(!empty($type[1])){
                                                $acc[$k]['card_type'] = $type[1];
                                            }
                                        }else{
                                            $acc[$k]['entry_type'] = $req->split_paid_by[$k];
                                            $acc[$k]['card_type'] = null;
                                        }

                                        $acc[$k]['entry_comments'] = $req->split_comments[$k];
                                        $acc[$k]['is_negative'] = $is_negative;
                                        if($req->split_paid_by[$k] == 'Part-ex'){
                                            if($pos_order['payment_method'] == 'Part Ex'){
                                                PartEx::where('part_ex_id', $req->part_ex_id)->update(['is_paid' => '1', 'part_ex_amount' => $val]);
                                            }
                                        }
                                    }
                                }
                                PosOrderAccount::insert($acc);
                                $result['status'] = 'Success';
                                $result['msg'] = 'Order Successfull';
                                $result['order'] = "Split";
                                $result['url'] = route('sales.invoice', $order_id);
                                //return $result;
                            }else{
                                $acc['order_id'] = $order_id;
                                $acc['ref_no'] = $query->ref_no;
                                $acc['customer_id'] = $query->customer_id;
                                $acc['biller_id'] = $query->biller_id;
                                $acc['amount'] = $query->paid_amount;

                                if (strpos($req->paid_by_id, ':') !== false) {
                                    $type = explode(':', $req->paid_by_id);
                                    $acc['entry_type'] = $type[0];
                                    if(!empty($type[1])){
                                        $acc['card_type'] = $type[1];
                                    }
                                }elseif($pos_order['payment_method'] == "Cash Withdraw"){
                                    $acc['entry_type'] = 'Cash';
                                }elseif($pos_order['payment_method'] == "Cash Refund"){
                                    $acc['entry_type'] = 'Cash';
                                }elseif($pos_order['payment_method'] == "Card Refund"){
                                    $acc['entry_type'] = 'Card';
                                    $acc['card_type'] = 'Other';
                                }elseif($pos_order['payment_method'] == "Workshop"){
                                    $acc['entry_type'] = 'workshop';
                                }else{
                                    $acc['entry_type'] = $req->paid_by_id;
                                }

                                $acc['is_negative'] = $is_negative;
                                $acc['entry_comments'] = $pos_order['sale_note'];
                                PosOrderAccount::create($acc);

                                $result['status'] = 'Success';
                                $result['msg'] = 'Order Successfull';
                                $result['order'] = $pos_order['payment_method'];
                                $result['url'] = route('sales.invoice', $order_id);
                                //return $result;
                            }
                            if($pos_order['payment_method'] == 'Cash Purchase'){
                                CashPurchases::where('cash_purchase_id', $pos_order['cash_purchase_id'])->update(['is_paid'=> '1', 'cash_purchase_amount' => $query->paid_amount]);
                            }
                            return $result;
                        }
                    }else{
                        PosOrders::where('id', $order_id)->delete();
                        PosOrderProducts::where('order_id', $order_id)->delete();
                        $result['status'] = 'Error';
                        $result['msg'] = 'Technical Error Order cannot be placed, Contact the IT departement. Try again after refreshing the page.';
                        return $result;

                    }
                }else{
                    PosOrders::where('id', $order_id)->delete();
                    $result['status'] = 'Error';
                    $result['msg'] = 'Technical Error Order cannot be placed, Contact the IT departement. Try again after refreshing the page.';
                    return $result;
                }
            }else{
                $result['status'] = 'Success';
                $result['msg'] = 'Order Successfull';
                $result['order'] = 'No-Sale';
                $result['url'] = route('sales.invoice', $order_id);
                return $result;
            }

        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Technical Error Order cannot be placed, Contact the IT departement.';
            return $result;
        }
    }



    public function posJsDepositSave(Request $req){
        // echo "<pre>";
        // print_r($req->input());
        // die();

        $req->validate([
            'warehouse_id'  =>    'required|numeric|min:1',
            'sale_person'  =>    'required|numeric|min:1',
        ]);

        $deposit['deposit_from'] = 'pos';
        $deposit['total_items'] = $req->item;
        $deposit['grand_total'] = $req->grand_total;
        $deposit['initial_deposit'] = $req->paying_amount;
        $deposit['deposit_date'] = date('Y-m-d H:i:s', strtotime('now'));
        $deposit['deposit_status'] = 'pending';
        $deposit['biller_id'] = $req->sale_person;
        $deposit['customer_id'] = $req->customer_id;
        $deposit['warehouse'] = $req->warehouse_id;

        $query = Deposits::create($deposit);

        if($query){
            foreach($req->qty as $k => $q){
                $dep_products[$k] = [
                    'deposit_id' => $query->deposit_id,
                    'item_title' => $req->product_sale_note[$k],
                    'quantity' => $q,
                    'unit_price' => $req->net_unit_price[$k],
                    'discount' => $req->unit_discount[$k],
                    'product_type' => (int) $req->type[$k],
                    'product_condition' => (int) $req->condition[$k],
                ];
                if(!empty($req->item_type[$k])){
                    $dep_products[$k]['item_type'] = $req->item_type[$k];
                }
                if(!empty($req->item_type_id[$k])){
                    $dep_products[$k]['item_type_id'] = $req->item_type_id[$k];
                }

                Deposits::save_multiple_products($dep_products);



                $pos_order['order_against'] = 'deposit';
                $pos_order['order_against_id'] = $query->deposit_id;
                $pos_order['warehouse'] = $req->warehouse_id;
                $pos_order['biller_id'] = $req->sale_person;
                $pos_order['customer_id'] = $req->customer_id;
                $pos_order['total_items'] = '1';
                $pos_order['total_quantity'] = '1';
                $pos_order['total_amount'] = (float) $req->paying_amount;
                $pos_order['grand_total'] = $req->paying_amount;
                $pos_order['received_amount'] = $req->paying_amount;
                $pos_order['change_amount'] = 0;
                $pos_order['paid_amount'] = $req->paying_amount;
                $pos_order['is_partially_paid'] = 0;
                $pos_order['is_order_completed'] = 1;
                $pos_order['order_completed_date'] = date('Y-m-d H:i:s', strtotime('now'));
                $pos_order['is_sale'] = 1;

                if(is_array($req->sale_note) && !empty($req->sale_note)){
                    $pos_order['sale_note'] = implode(',', $req->sale_note);
                }else{
                    $pos_order['sale_note'] = $req->sale_note;
                }
                $pos_order['amount_split'] = $req->split_amount;

                if(!empty($req->paid_by_id)){
                    $pos_order['payment_method'] = $req->paid_by_id;
                }else{
                    $pos_order['payment_method'] = 0;
                }

                $pos_order['order_status'] = '3';
                if($req->split_amount){
                    $pos_order['payment_method'] = "Split";
                }

                $ref = PosOrders::get_pos_ref_invoice($req->warehouse_id, $pos_order['payment_method']);
                $pos_order['ref_no'] = $ref['ref_no'];
                $pos_order['invoice_no'] = $ref['invoice_no'];

                if(empty($pos_order['payment_method']) || $pos_order['payment_method'] == '0'){
                    $result['status'] = 'Error';
                    $result['msg'] = 'Kindly re-confirm the Payment Method.';
                    $result['order'] = 'Error';
                    return $result;
                }

                $pos = PosOrders::create($pos_order);

                if($pos){
                    $pos_items = [
                        'order_id' => $pos->id,
                        'is_general_title' => 'Deposit Ref # '.$query->deposit_id,
                        'is_general' => '1',
                        'quantity' => '1',
                        'net_unit_price' => $req->paying_amount,
                        'discount' => 0,
                        'tax_rate' => 0,
                        'tax' => 0,
                        'sub_total' => $req->paying_amount,
                        'product_sale_note' => 'Deposit Ref # '.$query->deposit_id,
                    ];

                    $pos_items['item_type'] = 'Deposit';
                    $pos_items['item_type_id'] = $query->deposit_id;

                    PosOrderProducts::create($pos_items);

                    if($req->split_amount){
                        foreach ($req->split_paying_amount as $k => $val) {
                            if((float) $val > 0){
                                $acc[$k]['order_id'] = $pos->id;
                                $acc[$k]['ref_no'] = $pos->ref_no;
                                $acc[$k]['customer_id'] = $pos->customer_id;
                                $acc[$k]['biller_id'] = $pos->biller_id;
                                $acc[$k]['amount'] = $val;

                                if (strpos($req->split_paid_by[$k], ':') !== false) {
                                    $type = explode(':', $req->split_paid_by[$k]);
                                    $acc[$k]['entry_type'] = $type[0];
                                    if(!empty($type[1])){
                                        $acc[$k]['card_type'] = $type[1];
                                    }
                                }else{
                                    $acc[$k]['entry_type'] = $req->split_paid_by[$k];
                                    $acc[$k]['card_type'] = null;
                                }

                                $acc[$k]['entry_comments'] = $req->split_comments[$k];
                                $acc[$k]['is_negative'] = 0;
                                if($req->split_paid_by[$k] == 'Part-ex'){
                                    if($pos_order['payment_method'] == 'Part Ex'){
                                        PartEx::where('part_ex_id', $req->part_ex_id)->update(['is_paid' => '1', 'part_ex_amount' => $val]);
                                    }
                                }
                            }
                        }
                        PosOrderAccount::insert($acc);
                        $result['status'] = 'Success';
                        $result['msg'] = 'Order Successfull';
                        $result['order'] = "Split";
                        $result['url'] = route('sales.invoice', $pos->id);
                        //return $result;
                    }else{
                        $acc['order_id'] = $pos->id;
                        $acc['ref_no'] = $pos->ref_no;
                        $acc['customer_id'] = $pos->customer_id;
                        $acc['biller_id'] = $pos->biller_id;
                        $acc['amount'] = $pos->paid_amount;

                        if (strpos($req->paid_by_id, ':') !== false) {
                            $type = explode(':', $req->paid_by_id);
                            $acc['entry_type'] = $type[0];
                            if(!empty($type[1])){
                                $acc['card_type'] = $type[1];
                            }
                        }else{
                            $acc['entry_type'] = $req->paid_by_id;
                        }

                        $acc['is_negative'] = 0;
                        $acc['entry_comments'] = $pos_order['sale_note'];
                        PosOrderAccount::create($acc);

                        $result['status'] = 'Success';
                        $result['msg'] = 'Order Successfull';
                        $result['order'] = $pos_order['payment_method'];
                        $result['url'] = route('sales.invoice', $pos->id);
                        //return $result;
                    }
                    return $result;
                }


            }


        }

        $result['status'] = 'Error';
        $result['msg'] = 'Technical Error Order cannot be placed, Contact the IT departement.';
        return $result;
    }

    public function get_warehouse_product(Request $req){
        $data = Product::get_pos_product_details($req->variation, $req->warehouse);
        if(!empty($data['product'])){
            $discount = 0;
            if(!empty($data['discount'])){
                foreach ($data['discount'] as $k => $d ){
                    if($d->product_id == $data['product']->p_id){
                        if($d->discount_type == 'Percentage'){
                            $discount = $discount + ($data['product']->sale_price * $d->discount_amount / 100);
                        }elseif($d->discount_type == 'Fix'){
                            $discount = $discount + $d->discount_amount;
                        }
                    }
                }
            }
            $data['product']['discount'] = $discount;
            $data['product']['price'] = ($data['product']->sale_price - $discount);

            // echo "<pre>";
            // print_r($data['product']);

            return $data['product'];
        }else{
            return 0;
        }
    }

    public function get_warehouse_product_from_barcode(Request $req){
        //Product::fundd();
        $data = Product::get_pos_product_details_from_barcode($req->barcode, $req->warehouse);
        if(!empty($data['product'])){
            $discount = 0;
            if(!empty($data['discount'])){
                foreach ($data['discount'] as $k => $d ){
                    if($d->product_id == $data['product']->p_id){
                        if($d->discount_type == 'Percentage'){
                            $discount = $discount + ($data['product']->sale_price * $d->discount_amount / 100);
                        }elseif($d->discount_type == 'Fix'){
                            $discount = $discount + $d->discount_amount;
                        }
                    }
                }
            }
            $data['product']['discount'] = $discount;
            $data['product']['price'] = ($data['product']->sale_price - $discount);

            // echo "<pre>";
            // print_r($data['product']);

            return $data['product'];
        }else{
            return 0;
        }
    }


    public function get_search_warehouse_product(Request $req){
        //return $req->input();
        $settings = Settings::web_settings();
        $products = Product::all_pos_search_products($req->warehouse, $req->term);
        $cash_purchases = CashPurchases::all_pos_search_products($req->warehouse, $req->term);
        $part_ex = PartEx::all_pos_search_products($req->warehouse, $req->term);


        $data = '';
        if(!empty($cash_purchases)){
            foreach ($cash_purchases as $cp){
                //$title = 'Cash Purcahse:';
                $title = '';
                foreach($cp->questions as $q){
                    $title .= $q->q.': '.$q->a.', ';
                }
                $data .= '<option value="'.$cp->cash_purchase_id.'" data-price="'.$cp->cash_purchase_amount.'" data-is_cash_purchase="1" data-title="'.$title.'">'.$title.'</option>';
            }
        }

        if(!empty($part_ex)){
            foreach ($part_ex as $pe){
                //$title = 'Part Ex:';
                $title = '';
                foreach($pe->questions as $q){
                    $title .= $q->q.': '.$q->a.', ';
                }
                $data .= '<option value="'.$pe->part_ex_id.'" data-price="'.$pe->part_ex_amount.'" data-is_part_ex="1" data-title="'.$title.'">'.$title.'</option>';
            }
        }
        //s
        if(!empty($products)){

            foreach ($products as $p){
                $data .= '<option value="'.$p->variation_id.'" data-pos="'.$p->pos_code.'" data-price="'.$p->sale_price.'" data-title="'.$p->variation_name.'">'.$p->variation_name.' | '. $settings->currency.$p->sale_price .' | '. (int) $p->available_quantity .' | '. $p->brand_name .' |- '.$p->condition_code.' </option>';
            }
        }
        if(empty($data)){
            return 0;
        }else{
            return $data;
        }


    }

    public function get_warehouse_service(Request $req){
        $service = Service::where('warehouse', $req->warehouse)->where('pos_code', $req->code)->first();
        if(!empty($service)){
            return $service;
        }else{
            return 0;
        }
    }

    public function get_archive_product(Request $req){
        if($req->brand == "0"){
            $products = Product::get_pos_products_from_category_id($req->category);
        }elseif($req->category == "0"){
            $products = Product::get_pos_products_from_brand_id($req->brand);
        }

        if(!empty($products)){
            return $products;
        }else{
            return 0;
        }
    }

    public function get_type_product(Request $req){
        $products = Product::get_pos_products_from_type_id($req->type);
        if(!empty($products) && sizeof($products) > 0){
            return $products;
        }else{
            return 0;
        }
    }

    public function get_featured_product(Request $req){
        $products = Product::get_warehouse_featured_products($req->warehouse);

        if(!empty($products)){
            return $products;
        }else{
            return 0;
        }
    }


    public function get_services(Request $req){
        $services = Service::get_pos_warehouse_services($req->warehouse);
        if(!empty($services)){
            return $services;
        }else{
            return 0;
        }
    }


    public function get_warehouse_customers($warehouse, Request $req){
        if(!empty($req->cash_purchase) && $req->cash_purchase == '1'){
            $cash_purchase = 1;
        }else{
            $cash_purchase = 0;
        }
        if(!empty($req->part_ex) && $req->part_ex == '1'){
            $part_ex = 1;
        }else{
            $part_ex = 0;
        }
        $customers = PosCustomers::get_pos_customers($warehouse, $cash_purchase, $part_ex);
        $data = '<option value="0" selected>--- Walk in Customer ---</option>';
        if(!empty($customers)){
            foreach($customers as $c){
                $data .= '<option value="'.$c->customer_id.'">'.$c->customer_name.'</option>';
            }
        }
        return $data;
    }

    public function get_warehouse_services($warehouse){
        $services =  Service::get_pos_warehouse_services($warehouse);
        if(!empty($services)){
            $data = '<div class="row">';
            // $data = '<select required name="service_id" id="service_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select service..." style="width: 100px">';
            // $data .= '<option value="0" selected>--- Select a Service ---</option>';
            // foreach($services as $s){
            //     $data .= '<option value="'.$s->pos_code.'">'.$s->service_name.'</option>';
            // }


            // foreach($services as $s){
            //     $data .= '<div class="button-group-pills col-sm-6 col-md-4" data-toggle="buttons">';
            //     $data .= '<label class="btn btn-default form-control">';
            //     $data .= '<input type="checkbox" class="job-services-list" value="'.$s->id.'" name="services[]" id="service_'.$s->id.'" data-price="'.$s->service_price.'" data-title="'.$s->service_name.'"> ';
            //     $data .= '<div> '.$s->service_name.' - <b>'.Settings::active_currency().$s->service_price.'</b> </div>';
            //     $data .= '</label>';
            //     $data .= '</div>';
            // }
            foreach($services as $s){
                $data .= '<div class="col-sm-6 col-md-4 mb-1">';
                $data .= '<span class="job-services-list btn btn-block btn-info" data-value="'.$s->id.'" id="service_'.$s->id.'" data-price="'.$s->service_price.'" data-title="'.$s->service_name.'"> ';
                $data .= $s->service_name.' - <b>'.Settings::active_currency().$s->service_price.'</b>';
                $data .= '</span>';
                $data .= '</div>';
            }
            $data .= '</div>';
        }else{
            $data = '<div class="row"> <div class="col-12">No Services Available for this Warehouse.</div>';
            //$data = '<row required name="service_id" id="service_id" class="selectpicker form-control" data-live-search="true" data-live-search-style="begins" title="Select Service..." style="width: 100px">';
            //$data .= '<option value="0" selected>--- Select a Service ---</option>';
            $data .= '</div>';
        }

        return $data;
    }

    public function posSaveJob(Request $req){
        $close_check = RegisterTiming::where('warehouse_id', $req->warehouse)->whereDate('opening_time', date('Y-m-d', strtotime('now')))->first();
        if(!empty($close_check)){
            if(!empty($close_check->closing_time) && !empty($close_check->daysheet_id)){
                $result['status'] = 'Error';
                $result['msg'] = 'Register is already Closed.';
                $result['already_closed'] = true;
                return $result;
            }
        }
        $data['customer_id'] = $req->customer_id;
        $data['description'] = $req->job_description;
        if(empty($req->job_due_date)){
            $data['due_date'] = date("Y-m-d H:i:s", strtotime('now'));
        }else{
            $data['due_date'] = date("Y-m-d H:i:s", strtotime($req->job_due_date));
        }
        $data['job_status'] = $req->job_status;
        $data['dropped_items'] = (int) $req->dropped_items;
        $data['deposit_taken'] = (float) $req->deposit_taken;
        $data['total_bill'] = (float) $req->services_bill;
        $data['bike_make'] = $req->bike_make;
        $data['bike_model'] = $req->bike_model;
        $data['bike_colour'] = $req->bike_colour;
        $data['warehouse'] = $req->warehouse;

        if($data['deposit_taken'] >= $data['total_bill']){
            $data['is_completed'] = 1;
            $data['job_status'] = 'Completed';
            $data['completed_date'] = date("Y-m-d H:i:s", strtotime('now'));
        }

        $job_id = Workshop::save_pos_job($req->workshop_job_id, $data);
        if($job_id != false){
            WorkshopProducts::where('job_id', $job_id)->delete();
            $job_data = [];
            $key = 0;
            if(!empty($req->services)){
                foreach($req->services as $k => $s){
                    if(!empty($req->services_name[$k])){
                        $job_data[$key]['general_title'] = $req->services_name[$k];
                    }else{
                        $job_data[$key]['general_title'] = '';
                    }

                    $job_data[$key]['item_type'] = 'Service';
                    $job_data[$key]['item_type_id'] = $s;
                    $job_data[$key]['job_id'] = $job_id;
                    $job_data[$key]['product_id'] = 0;
                    $job_data[$key]['variation_id'] = 0;
                    $job_data[$key]['service_id'] = $s;
                    $job_data[$key]['is_general_service'] = 0;
                    $job_data[$key]['is_general_product'] = 0;
                    $job_data[$key]['general_product_id'] = 0;
                    $job_data[$key]['quantity'] = (int) $req->services_quantity[$k];
                    $job_data[$key]['net_unit_price'] = (float) $req->services_price[$k];
                    $job_data[$key]['sub_total'] = ($job_data[$key]['quantity'] * $job_data[$key]['net_unit_price']);
                    $key++;
                }
            }

            if(!empty($req->gen_services_price)){
                foreach($req->gen_services_price as $n => $gs){
                    $job_data[$key]['general_title'] = $req->gen_services_title[$n];
                    $job_data[$key]['item_type'] = 'General Service';
                    $job_data[$key]['item_type_id'] = null;
                    $job_data[$key]['job_id'] = $job_id;
                    $job_data[$key]['product_id'] = 0;
                    $job_data[$key]['variation_id'] = 0;
                    $job_data[$key]['service_id'] = 0;
                    $job_data[$key]['is_general_service'] = 1;
                    $job_data[$key]['is_general_product'] = 0;
                    $job_data[$key]['general_product_id'] = 0;
                    $job_data[$key]['quantity'] = (int) $req->gen_services_quantity[$n];
                    $job_data[$key]['net_unit_price'] = (float) $gs;
                    $job_data[$key]['sub_total'] = ($job_data[$key]['quantity'] * $job_data[$key]['net_unit_price']);
                    $key++;
                }
            }


            if(!empty($req->services_products)){
                foreach($req->services_products as $v => $sp){
                    if(!empty($req->services_products_name[$v])){
                        $job_data[$key]['general_title'] = $req->services_products_name[$v];
                    }else{
                        $job_data[$key]['general_title'] = '';
                    }
                    $job_data[$key]['item_type'] = 'Product';
                    $job_data[$key]['item_type_id'] = $sp;
                    $job_data[$key]['job_id'] = $job_id;
                    $job_data[$key]['product_id'] = 0;
                    $job_data[$key]['variation_id'] = $sp;
                    $job_data[$key]['service_id'] = 0;
                    $job_data[$key]['is_general_service'] = 0;
                    $job_data[$key]['is_general_product'] = 0;
                    $job_data[$key]['general_product_id'] = 0;
                    $job_data[$key]['quantity'] = (int) $req->services_products_quantity[$v];
                    $job_data[$key]['net_unit_price'] = (float) $req->services_products_price[$v];
                    $job_data[$key]['sub_total'] = ($job_data[$key]['quantity'] * $job_data[$key]['net_unit_price']);
                    $key++;
                }
            }

            if(!empty($req->general_products)){
                foreach($req->general_products as $i => $gp){
                    $job_data[$key]['general_title'] = $req->general_title[$i];
                    $job_data[$key]['item_type'] = 'General Product';
                    $job_data[$key]['item_type_id'] = $gp;
                    $job_data[$key]['job_id'] = $job_id;
                    $job_data[$key]['product_id'] = 0;
                    $job_data[$key]['variation_id'] = 0;
                    $job_data[$key]['service_id'] = 0;
                    $job_data[$key]['is_general_service'] = 0;
                    $job_data[$key]['is_general_product'] = 1;
                    $job_data[$key]['general_product_id'] = $gp;
                    $job_data[$key]['quantity'] = (int) $req->general_quantity[$i];
                    $job_data[$key]['net_unit_price'] = (float) $req->general_price[$i];
                    $job_data[$key]['sub_total'] = ($job_data[$key]['quantity'] * $job_data[$key]['net_unit_price']);
                    $key++;
                }
            }


            $query = WorkshopProducts::insert($job_data);
            if($query){
                if($data['customer_id'] > 0){
                    $email_data['customer'] = PosCustomers::get_customer_details_by_id($data['customer_id']);

                    if(!empty($email_data['customer']->customer_email) && filter_var($email_data['customer']->customer_email, FILTER_VALIDATE_EMAIL)){
                        $email_data['job_id'] = $job_id;
                        $email_data['job'] = Workshop::get_job_details_from_id($job_id);
                        $email_data['workshop'] = Workshop::get_job_product_details_from_id($job_id);
                        $email_data['warehouse'] = Warehouse::warehouse_details($data['warehouse']);
                        $email_data['settings'] = Settings::web_settings();
                        $email_data['base_url'] = url("/");


                        if(!empty($email_data['warehouse']['warehouse_email']) && filter_var($email_data['warehouse']['warehouse_email'], FILTER_VALIDATE_EMAIL)){
                            //mailController::sendServiceBookMail($email_data);
                            $result['mail-status'] = 'Sent';

                        }
                    }
                }

                $result['status'] = 'Success';
                $result['msg'] = 'Job Saved Successfully';
                $result['job_id'] = $job_id;
                $result['amount_taken'] = $data['deposit_taken'];
                $result['job_title'] = 'Services - Ref # '. $job_id;
                return $result;
            }else{
                Workshop::where('job_id', $job_id)->delete();
                $result['status'] = 'Error';
                $result['msg'] = 'Job Cannot be saved';
                return $result;
            }
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Job Cannot be saved';
            return $result;
        }


    }

    public function posCompleteJob(Request $req){
        if(empty($req->job_id) || (int) $req->job_id <= 0){
            $result['status'] = 'Error';
            $result['msg'] = 'Job ID is not valid';
            return $result;
        }
        $data['is_completed'] = 1;
        $data['completed_date'] = date("Y-m-d H:i:s", strtotime('now'));
        $data['completed_amount_taken'] = $req->amount;
        $job_id = Workshop::complete_pos_job($req->job_id, $data);
        if($job_id != false){
            $result['status'] = 'Success';
            $result['msg'] = 'Job Completed Successfully';
            $result['job_id'] = $req->job_id;
            $result['amount_taken'] = $req->amount;
            $result['job_title'] = 'Services - Completed Ref # '. $req->job_id;
            return $result;
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Job Cannot be loaded. Try again later.';
            return $result;
        }


    }

    public function employeeTodayWages(Request $req){
        if(empty($req->warehouse) || (int) $req->warehouse <= 0){
            $result['status'] = 'Error';
            $result['msg'] = 'Warehouse is not valid';
            return $result;
        }

        $date = date('Y-m-d', strtotime('today'));
        $salary = SalaryAccount::whereDate('pay_date', $date)->where('warehouse_id', $req->warehouse)->get();
        if($salary->count() > 0){
            $data ='<tr>';
            $data .='<td colspan="7" class="alert alert-success">Wages Already Paid</td>';
            $data .='</tr>';
            $result['status'] = 'Success';
            $result['msg'] = 'Wages Already Paid';
            $result['is_already_paid_wages'] = '1';
            $result['employee_list'] = $data;
            return $result;
        }

        $employees = User::get_warehouse_wages_employee($req->warehouse);
        $data = '';
        if(!empty($employees)){
            $i = 1;
            foreach ($employees as $e){
                $data .='<tr>';
                $data .='<td>'.$i.'</td>';$i++;
                $data .='<td>'.$e->first_name.' '.$e->last_name.'</td>';
                $data .='<td><input type="float" class="form-control" name="wages['.$e->id.']" value="0"></td>';
                $data .='<td><input type="checkbox" name="is_bonus['.$e->id.']" id="is_bonus_'.$e->id.'" value="1"> <label for="is_bonus_'.$e->id.'">Bonus</label></td>';
                $data .='<td>';
                $data .='<input type="radio" name="attendance_type_id['.$e->id.']" id="attendance_type_id_p'.$e->id.'" value="1" checked> <label for="attendance_type_id_p'.$e->id.'">Present &nbsp;</label>';
                $data .='<input type="radio" name="attendance_type_id['.$e->id.']" id="attendance_type_id_a'.$e->id.'" value="3"> <label for="attendance_type_id_a'.$e->id.'">Absent</label></td>';
                $data .='<td><input type="time" class="form-control" name="arrival_time['.$e->id.']" ></td>';
                $data .='<td><input type="time" class="form-control" name="departure_time['.$e->id.']" ></td>';
                $data .='</tr>';
            }
            $result['status'] = 'Success';
            $result['msg'] = 'Employees Loaded you can now pay wages';
            $result['is_already_paid_wages'] = '0';
            $result['employee_list'] = $data;
            return $result;
        }else{
            $data .='<tr>';
            $data .='<td colspan="7" class="alert alert-danger">No Employees Found</td>';
            $data .='</tr>';
            $result['status'] = 'Error';
            $result['msg'] = 'There are no Employees listed on Wages';
            $result['is_already_paid_wages'] = '0';
            $result['employee_list'] = $data;
            return $result;
        }


    }

    public function payEmployeeTodayWages(Request $req){
        //return $req->input();
        $date = date('Y-m-d', strtotime('today'));
        if(empty($req->wages)){
            $result['status'] = 'Error';
            $result['msg'] = 'There are no wages for employees';
            return $result;
        }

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
            $web_data[$emp]['pay_date'] = $date;
            $web_data[$emp]['warehouse_id'] = $req->warehouse_id;
            $web_data[$emp]['from_till'] = 1;

            $att_data[$emp]['date'] = $date;
            $att_data[$emp]['employee_id'] = $emp;
            $att_data[$emp]['attendance_type_id'] = $req->attendance_type_id[$emp];
            $att_data[$emp]['warehouse'] = $req->warehouse_id;

            if(!empty($req->arrival_time[$emp])){
                $att_data[$emp]['arrival_time'] = $req->arrival_time[$emp];
            }

            if(!empty($req->departure_time[$emp])){
                $att_data[$emp]['departure_time'] = $req->departure_time[$emp];
            }
            $q = Attendance::updateOrCreate( ['date'=>$date, 'warehouse'=>$req->warehouse_id, 'employee_id'=>$emp] , $att_data[$emp]);
        }

        if(!empty($web_data)){
            $query = SalaryAccount::insert($web_data);
            if($query){
                $result['status'] = 'Success';
                $result['msg'] = 'Wages for today have been paid successfully';
                $result['is_already_paid_wages'] = '1';
                return $result;
            }else{
                $result['status'] = 'Error';
                $result['msg'] = 'Wages Could not be paid';
                $result['is_already_paid_wages'] = '0';
                return $result;
            }
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Wages Could not be paid';
            $result['is_already_paid_wages'] = '0';
            return $result;
        }


        return 'Working';
        // $data['is_completed'] = 1;
        // $data['completed_date'] = date("Y-m-d H:i:s", strtotime('now'));
        // $data['completed_amount_taken'] = $req->amount;
        // $job_id = Workshop::complete_pos_job($req->job_id, $data);
        if($job_id != false){
            $result['status'] = 'Success';
            $result['msg'] = 'Job Completed Successfully';
            $result['job_id'] = $req->job_id;
            $result['amount_taken'] = $req->amount;
            $result['job_title'] = 'Services - Completed Ref # '. $req->job_id;
            return $result;
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Employees Cannot be loaded. Try again later.';
            return $result;
        }


    }


    public function allSales(Request $req){
        //No Sales

        $data = '';
        $data .= '<tr>';
        $data .= '<td>No Sales Found</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '<td>---</td>';
        $data .= '</tr>';
        return $data;

        //No Sales




        if($req->warehouse > 0){
            $sales = PosOrders::all_sales($req->warehouse, $req->date, $req->type, $req->date_end, $req->status,  0);
            if(!empty($sales)){
                $data = '';
                $i = 1;
                foreach($sales as $s){
                    $data .= '<tr>';
                    $data .= '<td>'.$i.'</td>';
                    $data .= '<td  style="min-width:200px;max-width:250px;">'.date('d-m-Y h:i A', strtotime($s['created_at'])).'</td>';
                    if($s['workshop_job'] == '1'){
                        $service = Workshop::get_job_details_from_id($s['workshop_job_id']);
                        if(!empty($service)){
                            $data .= '<td>Service: '.$s['workshop_job_id'].'<br>'.$s['ref_no'].'</td>';
                        }

                    }else{
                        $data .= '<td>'.$s['ref_no'].'</td>';
                    }

                    // $data .= '<td>';
                    // if($s['workshop_job'] == '1'){
                    //     if(!empty($service)){
                    //         if($service->is_completed == '1'){
                    //             $data .= 'Completed';
                    //         }elseif($service->is_cancelled == '1'){
                    //             $data .= 'Cancelled';
                    //         }else{
                    //             $data .= 'Pending';
                    //         }
                    //     }
                    // }else{
                    //     $data .= '---';
                    // }
                    // $data .= '</td>';

                    $data .= '<td>';
                    if($s['workshop_job'] == '1'){
                        if(($service['deposit_taken'] + $service['completed_amount_taken']) < $service['total_bill']){
                            $data .= 'Partial Paid';
                        }else{
                            $data .= 'Full Paid';
                        }

                    }else{
                        if($s['received_amount'] < $s['grand_total']){
                            $data .= 'Partial Paid';
                        }else{
                            $data .= 'Full Paid';
                        }

                    }
                    $data .= '</td>';


                    $data .= '<td>';
                    if($s['workshop_job'] == '1'){
                        $job_data = Workshop::get_job_product_details_from_id($s['workshop_job_id']);
                        foreach($job_data['services'] as $p){
                            $data .= '<li>'.$p['service_name'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['gen_services'] as $p){
                            $data .= '<li>'.$p['general_title'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['products'] as $p){
                            $data .= '<li>'.$p['product_name'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['gen_products'] as $p){
                            $data .= '<li>'.$p['general_product_name'].' x '. $p['quantity'] .'</li>';
                        }


                    }else{
                        $data .= '---';
                    }
                    $data .= '</td>';

                    $data .= '<td>';
                    $data .= $s['payment_method'];
                    $data .= '</td>';

                    if($s['workshop_job'] == '1'){
                        $data .= '<td>Initial: '.$service['deposit_taken'];
                        if((float) $service['completed_amount_taken'] > 0){
                            $data .= ', 2nd Deposit: '. $service['completed_amount_taken'];
                        }
                        $data .='</td>';
                    }else{
                        $data .= '<td>'.$s['grand_total'].'</td>';
                    }

                    // $data .= '<td style="min-width:100px;max-width:130px;">';



                    $data .= '<td>';
                    $data .= '<div class="btn-group">';
                    if($s['is_refunded'] != '1' && $s['is_sale'] == '1'){
                        $data .= '<span class="btn btn-warning btn-sm refund-invoice" title="Refund" data-ref_no="'.$s['ref_no'].'" data-full_amount="'.$s['received_amount'].'"><i class="fa fa-refresh"></i></span>&nbsp;';
                    }
                    $data .= '<a href="'.route('sales.invoice', $s['id']).'" class="btn btn-info btn-sm" title="Print" target="_blank"><i class="dripicons-print"></i></a>&nbsp;';
                    if($s['workshop_job'] == '1'){
                        if($service->is_completed != '1' && $service->is_cancelled != '1'){
                            $data .= '<span class="btn btn-warning btn-sm complete-workshop" title="Complete Workshop" data-ref_no="'.$s['ref_no'].'" data-id="'.$service->job_id.'" data-deposit_taken="'.$service->deposit_taken.'" data-total_bill="'.$service->total_bill.'"><i class="fa fa-mail-forward"></i></span>&nbsp;';
                            $data .= '<span class="btn btn-danger btn-sm cancel-workshop" title="Cancel Workshop" data-ref_no="'.$s['ref_no'].'" data-id="'.$service->job_id.'" data-deposit_taken="'.$service->deposit_taken.'" data-total_bill="'.$service->total_bill.'"><i class="fa fa-times"></i></span>&nbsp;';
                        }
                    }

                    $data .= '</div>';
                    $data .= '</td>';
                    $data .= '</tr>';

                    $i++;
                }
                return $data;
            }else{
                $data = '';
                $data .= '<tr>';
                $data .= '<td>No Sales Found</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '<td>---</td>';
                $data .= '</tr>';
                return $data;
            }

        }
        return 0;
    }


    public function recentWorkshop(Request $req){
        if($req->warehouse > 0){
            $sales = PosOrders::recent_workshop($req->warehouse);
            if(!empty($sales)){
                $data = '';
                foreach($sales as $s){
                    $data .= '<tr>';
                    $data .= '<td>'.date('d-m-Y h:i A', strtotime($s['created_at'])).'</td>';
                    $data .= '<td>'.$s['ref_no'].'</td>';
                    $data .= '<td>';
                    if($s['workshop_job'] == '1'){
                        $data .= 'Yes';
                    }else{
                        $data .= '---';
                    }
                    $data .= '<td>';
                    if($s['customer_id'] == '0'){
                        $data .= 'Walk in Customer';
                    }else{
                        $data .= 'Regular Customer';
                    }
                    $data .= '</td>';
                    $data .= '<td>'.$s['grand_total'].'</td>';
                    $data .= '<td>';
                    $data .= '<div class="btn-group">';
                        //{{-- <a href="#" class="btn btn-success btn-sm" title="Edit"><i class="dripicons-eye"></i></a>&nbsp; --}}
                    $data .= '<a href="'.route('sales.invoice', $s['id']).'" class="btn btn-info btn-sm" title="Print" target="_blank"><i class="dripicons-print"></i></a>&nbsp;';
                    $data .= '</div>';
                    $data .= '</td>';
                    $data .= '</tr>';
                }
                return $data;
            }else{
                return '';
            }

        }
        return 0;
    }

    public function recentSales(Request $req){
        if($req->warehouse > 0){
            $sales = PosOrders::recent_sales($req->warehouse);
            if(!empty($sales)){
                $data = '';
                $i = 1;
                foreach($sales as $s){
                    $data .= '<tr>';
                    $data .= '<td>'.$i.'</td>';
                    $data .= '<td  style="min-width:200px;max-width:250px;">'.date('d-m-Y h:i A', strtotime($s['created_at'])).'</td>';
                    if($s['workshop_job'] == '1'){
                        $data .= 'Service - ';
                        $service = Workshop::get_job_details_from_id($s['workshop_job_id']);
                        if(!empty($service)){
                            $data .= '<td>Service: '.$s['workshop_job_id'].'<br>'.$s['ref_no'].'</td>';
                        }

                    }else{
                        $data .= '<td>'.$s['ref_no'].'</td>';
                    }


                    // $data .= '<td>';
                    // if($s['workshop_job'] == '1'){
                    //     $data .= 'Service - ';
                    //     if(!empty($service)){
                    //         if($service->is_completed == '1'){
                    //             $data .= 'Completed';
                    //         }elseif($service->is_cancelled == '1'){
                    //             $data .= 'Cancelled';
                    //         }else{
                    //             $data .= 'Pending';
                    //         }
                    //     }
                    // }else{
                    //     $data .= '---';
                    // }
                    // $data .= '</td>';

                    $data .= '<td>';
                    if($s['workshop_job'] == '1'){
                        if(($service['deposit_taken'] + $service['completed_amount_taken']) < $service['total_bill']){
                            $data .= 'Partial Paid';
                        }else{
                            $data .= 'Full Paid';
                        }

                    }else{
                        if($s['received_amount'] < $s['grand_total']){
                            $data .= 'Partial Paid';
                        }else{
                            $data .= 'Full Paid';
                        }

                    }
                    $data .= '</td>';

                    $data .= '<td style="min-width:100px;max-width:130px;">';

                    if($s['workshop_job'] == '1'){
                        $job_data = Workshop::get_job_product_details_from_id($s['workshop_job_id']);
                        foreach($job_data['services'] as $p){
                            $data .= '<li>'.$p['service_name'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['gen_services'] as $p){
                            $data .= '<li>'.$p['general_title'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['products'] as $p){
                            $data .= '<li>'.$p['product_name'].' x '. $p['quantity'] .'</li>';
                        }

                        foreach($job_data['gen_products'] as $p){
                            $data .= '<li>'.$p['general_product_name'].' x '. $p['quantity'] .'</li>';
                        }
                    }else{
                        $data .= '---';
                    }
                    $data .= '</td>';

                    $data .= '<td>';
                    $data .= $s['payment_method'];
                    $data .= '</td>';

                    if($s['workshop_job'] == '1'){
                        $data .= '<td>Service Deposit: '.$service['deposit_taken'];
                        if((float) $service['completed_amount_taken'] > 0){
                            $data .= ', 2nd Deposit: '. $service['completed_amount_taken'];
                        }
                        if($s['grand_total'] > $service['deposit_taken']){
                            $data .='<br> <b>Total Bill</b>: '.$s['grand_total'];
                        }
                        $data .='</td>';
                    }else{
                        $data .= '<td>'.$s['grand_total'].'</td>';
                    }


                    $data .= '<td>';
                    $data .= '<div class="btn-group">';
                    if($s['is_refunded'] != '1' && $s['is_sale'] == '1'){
                        $data .= '<span class="btn btn-warning btn-sm refund-invoice" title="Refund" data-ref_no="'.$s['ref_no'].'" data-full_amount="'.$s['received_amount'].'"><i class="fa fa-refresh"></i></span>&nbsp;';
                    }
                    $data .= '<a href="'.route('sales.invoice', $s['id']).'" class="btn btn-info btn-sm" title="Print" target="_blank"><i class="dripicons-print"></i></a>&nbsp;';
                    if($s['workshop_job'] == '1'){
                        if($service->is_completed != '1' && $service->is_cancelled != '1'){
                            $data .= '<span class="btn btn-warning btn-sm complete-workshop" title="Complete Workshop" data-ref_no="'.$s['ref_no'].'" data-id="'.$service->job_id.'" data-deposit_taken="'.$service->deposit_taken.'" data-total_bill="'.$service->total_bill.'"><i class="fa fa-mail-forward"></i></span>&nbsp;';
                            $data .= '<span class="btn btn-danger btn-sm cancel-workshop" title="Cancel Workshop" data-ref_no="'.$s['ref_no'].'" data-id="'.$service->job_id.'" data-deposit_taken="'.$service->deposit_taken.'" data-total_bill="'.$service->total_bill.'"><i class="fa fa-times"></i></span>&nbsp;';
                        }
                    }

                    $data .= '</div>';
                    $data .= '</td>';
                    $data .= '</tr>';

                    $i++;
                }
                return $data;
            }else{
                return '';
            }

        }
        return 0;
    }

    public function recentDraft(Request $req){
        if($req->warehouse > 0){
            $drafts = PosOrders::recent_drafts($req->warehouse, 10);
            // return "Empty";
            if(!empty($drafts)){
                $data = '';
                foreach($drafts as $s){
                    $data .= '<tr>';
                    $data .= '<td>'.date('d-m-Y h:i A', strtotime($s['created_at'])).'</td>';
                    $data .= '<td>'.$s['ref_no'].'</td>';
                    $data .= '<td>';
                    if($s['workshop_job'] == '1'){
                        $data .= 'Yes';
                    }else{
                        $data .= '---';
                    }
                    $data .= '<td>';
                    if($s['customer_id'] == '0'){
                        $data .= 'Walk in Customer';
                    }else{
                        $data .= 'Regular Customer';
                    }
                    $data .= '</td>';
                    $data .= '<td>'.$s['grand_total'].'</td>';
                    $data .= '<td>';
                    //$data .= '<div class="btn-group">';
                        //{{-- <a href="#" class="btn btn-success btn-sm" title="Edit"><i class="dripicons-eye"></i></a>&nbsp; --}}
                    //$data .= '<a href="'.route('sales.invoice', $s['id']).'" class="btn btn-info btn-sm" title="Print" target="_blank"><i class="dripicons-print"></i></a>&nbsp;';
                    //$data .= '</div>';
                    $data .= '</td>';
                    $data .= '</tr>';
                }
                return $data;
            }else{
                return '';
            }

        }
        return 0;
    }

    public function getUnpaidJobs(Request $req){
        if($req->warehouse > 0){
            $jobs = Workshop::get_unpaid_jobs($req->warehouse,[ date('Y-m-d') , "today -2 weeks"]);
            if($jobs){
                return $jobs;
            }else{
                return false;
            }
        }
        return false;
    }

    public function TillSaleData(Request $req){
        if($req->warehouse > 0){
            $date = date('Y-m-d', strtotime('today'));
            $register_details = RegisterTiming::where('warehouse_id', $req->warehouse)->whereDate('opening_time', $date)->first();
            if(empty($register_details)){
                $data['status'] = 'error';
                $data['msg'] = "Register has not been open for this Warehouse. Could not find till details.";
                return $data;
            }

            $data['status'] = 'success';
            $data['opening_amount'] = $register_details->opening_amount;
            // $card = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'card' ,true);
            // $card_ref = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'card' ,true, 1);

            // $data['card_sale'] = $card - $card_ref;

            // $cash = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'cash' ,true);
            // $cash_ref = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'cash' ,true, 1);
            $data['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'card' ,true);
            $data['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $date, 'cash' ,true);

            $cash_out = PosOrderAccount::get_all_negative_sales_by_payment_type($req->warehouse, $date, 'cash' ,true);
            $card_out = PosOrderAccount::get_all_negative_sales_by_payment_type($req->warehouse, $date, 'card' ,true);
            $data['cash_out'] = $cash_out;
            $data['card_out'] = $card_out;
            $data['cash_in_till'] = ($data['opening_amount'] + $data['cash_sale']) - $cash_out;
            $data['total_sale'] = PosOrders::get_all_sales($req->warehouse, $date, 'all' ,true);
            $data['total_sale'] = $data['total_sale'] - $cash_out - $card_out;
            return $data;
        }
        return 0;
    }

    public function orderSearch(Request $req){
        if(!empty($req->term)){
            $term = $req->term;
            $order = PosOrders::where('is_sale', '1')->where('ref_no', $term)->first();
            if(!empty($order)){
                $order['order_date'] = date('d-m-Y h:i A', strtotime($order->created_at));
                return $order;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function cashPurchaseDetailsFromId(Request $req){
        if(!empty($req->cash_purchase_id)){
            $purchase = CashPurchases::join('pos_customers AS pc', 'pc.id', 'pos_cash_purchases.customer_id')->where('pos_cash_purchases.cash_purchase_id', $req->cash_purchase_id)->first();
            if(!empty($purchase)){
                $questions = CustomerCustomFields::get_cash_purchase_answers_from_cash_id($purchase->cash_purchase_id);
                if(!empty($questions)){
                    $data = '';
                    foreach($questions as $q){
                        $data .= '<tr>';
                        $data .= '<td>'.$q->question_title.'</td>';
                        if($q->question_type == 'file'){
                            if($q->question_answer != ''){
                                $data .= '<td><a target="_blank" href="/storage/'.$q->question_answer.'">Open File</a></td>';
                            }else{
                                $data .= '<td>---</td>';
                            }
                        }else{
                            $data .= '<td>'.$q->question_answer.'</td>';
                        }
                        $data .= '<td colspan="2"></td>';
                        $data .= '</tr>';
                    }
                    $purchase['purchase_details'] = $data;
                }
                return $purchase;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function partExDetailsFromId(Request $req){
        if(!empty($req->part_ex_id)){
            $purchase = PartEx::join('pos_customers AS pc', 'pc.id', 'pos_part_ex.customer_id')->where('pos_part_ex.part_ex_id', $req->part_ex_id)->first();
            if(!empty($purchase)){
                $questions = CustomerCustomFields::get_part_ex_answers_from_part_id($purchase->part_ex_id);
                if(!empty($questions)){
                    $data = '';
                    foreach($questions as $q){
                        $data .= '<tr>';
                        $data .= '<td>'.$q->question_title.'</td>';
                        if($q->question_type == 'file'){
                            if($q->question_answer != ''){
                                $data .= '<td><a target="_blank" href="/storage/'.$q->question_answer.'">Open File</a></td>';
                            }else{
                                $data .= '<td>---</td>';
                            }
                        }else{
                            $data .= '<td>'.$q->question_answer.'</td>';
                        }
                        $data .= '<td colspan="2"></td>';
                        $data .= '</tr>';
                    }
                    $purchase['purchase_details'] = $data;
                }
                return $purchase;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function checkUserLogin(){
        if(User::is_login()){
            return 'login';
        }else{
            return 'not-login';
        }
    }

    public function deleteOrder($id){
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            if($is_admin){
                $order = PosOrders::where("id", $id)->first();
                if(!empty($order)){
                    $q = PosOrders::where("id", $id)->delete();
                    SoldProducts::where([
                        'sold_by' => 'pos',
                        'sold_by_id' => $id,
                    ])->delete();
                    PosOrderProducts::where([
                        'order_id' => $id
                    ])->delete();
                    if($q){
                        $wq = Workshop::where('job_id', $order->workshop_job_id)->delete();
                        return back()->with("success", "Order has been deleted.");
                    }else{
                        return back()->with("error", "Order not found.");
                    }
                }else{
                    abort(404);
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            abort(404);
        }
    }


}
