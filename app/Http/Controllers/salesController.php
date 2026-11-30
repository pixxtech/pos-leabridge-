<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
use App\Models\Workshop;
use App\Models\WorkshopProducts;
use App\Models\PosOrderAccount;
use App\Models\SoldProducts;
use App\Models\Deposits;
use App\Models\PosLog;
use App\Models\Daysheet;
use App\Models\RegisterTiming;
use Session;

class salesController extends Controller
{
    public function workshopSlip($id, Request $req)
    {
        
        
        
        $data['roles'] = Roles::where('id', Session::get('role'))->first();
        if($data['roles']['is_pos'] || $data['roles']['is_admin'] || $data['roles']['is_sales_invoice'] ){
            $data['settings'] = Settings::web_settings();
            $data['workshop'] = Workshop::get_workshop_job_from_id($id);
           
        }else{
            return back()->with("error", "You are not allowed to access the page.");
        }
        
        // return $data['workshop'];
        return view('admin.sales.workshop_slip', $data);
        // return $data;
    }
    
    public function salesInvoice($id, Request $req)
    {

        if(!empty($req->input())){
            if($req->do_print){
                $data['do_print'] = 1;
            }
        }
        $data['roles'] = Roles::where('id', Session::get('role'))->first();
        if($data['roles']['is_pos'] || $data['roles']['is_admin'] || $data['roles']['is_sales_invoice'] ){
            $data['settings'] = Settings::web_settings();
            $data['order_details'] = PosOrders::get_invoice_details($id);

            if(!$data['roles']['is_admin'] && date("Y-m-d", strtotime($data['order_details']['order']->created_at)) !== date("Y-m-d")){
                return response("Page Not Found", 404);
            }

            if($data['order_details'] != 0){
                if($data['order_details']['order']->workshop_job){
                    $data['workshop'] = PosOrders::get_invoice_workshop_details($id);
                }

                $data['payment_methods'] = PosOrderAccount::where('ref_no',$data['order_details']['order']->ref_no)->get();

                return view('admin.sales.invoice', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return back()->with("error", "You are not allowed to access the page.");
        }
    }

    public function editSalesInvoice(Request $req)
    {
        // echo "<pre>";
        // print_r($req->input());
        // echo "</pre>";
        // return $req->input();
        $req->validate([
            'order_id' => 'required|numeric|min:1'
        ]);
        $methods = $req->method;
        $amount = $req->payment_amount;
        $new_data = [];

        if(!empty($req->product_price)){
            foreach ($req->product_price as $id => $subtotal) {
                PosOrderProducts::where("id", $id)->update([
                    "sub_total" => $subtotal,
                    "net_unit_price" => $subtotal/$req->product_quantity[$id]
                ]);
                
                $pro = PosOrderProducts::where("id", $id)->first();
                SoldProducts::where([
                        'sold_by' => "pos",
                        'sold_by_id' => $pro->order_id,
                        'item_title' => $pro->product_sale_note,
                    ])->update([
                    "quantity" => $req->product_quantity[$id],
                    "unit_price" => $subtotal/$req->product_quantity[$id]
                ]);
            }
        }

        if(!empty($req->workshop_product_price)){
            foreach ($req->workshop_product_price as $id => $subtotal) {
                WorkshopProducts::where("id", $id)->update([
                    "sub_total" => $subtotal,
                    "net_unit_price" => $subtotal/$req->workshop_product_quantity[$id]
                ]);
                $pro = WorkshopProducts::where("id", $id)->first();
                SoldProducts::where([
                        'sold_by' => "workshop",
                        'sold_by_id' => $pro->job_id,
                        'item_title' => $pro->general_title,
                    ])->update([
                    "quantity" => $req->workshop_product_quantity[$id],
                    "unit_price" => $subtotal/$req->workshop_product_quantity[$id]
                ]);
            }
        }

        if(!empty($req->deposit_product_price)){
            foreach ($req->deposit_product_price as $id => $subtotal) {
                DB::table('deposit_products')->where("id", $id)->update([
                    "unit_price" => $subtotal,
                    "net_unit_price" => $subtotal/$req->deposit_product_quantity[$id]
                ]);
                $pro = DB::table('deposit_products')->where("id", $id)->first();
                SoldProducts::where([
                        'sold_by' => "deposit",
                        'sold_by_id' => $pro->deposit_id,
                        'item_title' => $pro->item_title,
                    ])->update([
                    "quantity" => $req->deposit_product_quantity[$id],
                    "unit_price" => $subtotal/$req->deposit_product_quantity[$id]
                ]);
            }
        }


        $original = PosOrders::where('id', $req->order_id)->first();



        if(count($methods) > 1){
            if($original->amount_split != '1'){
                PosOrders::where('id', $req->order_id)->update(['amount_split' => '1', 'payment_method' => 'split', 'is_sale' => '1' ]);
                PosLog::SaveLog('Multiple Payment methods were created. Previously it was single. Order # '.$original->ref_no, $original->warehouse, $original->created_at );
            }
        }else{
            if($original->amount_split != '0'){
                PosOrders::where('id', $req->order_id)->update(['amount_split' => '0', 'payment_method' => $methods[0] , 'is_sale' => '1']);
                PosLog::SaveLog('Single Payment method was choosen. Previously it was multiple. Order # '.$original->ref_no, $original->warehouse, $original->created_at );
            }
            if($methods[0] == 'Workshop'){
                PosOrders::where('id', $req->order_id)->update(['is_sale' => '0', 'payment_method' => "Workshop"]);
            }elseif($methods[0] == 'Cash Withdraw'){
                PosOrders::where('id', $req->order_id)->update(['is_sale' => '0', 'payment_method' => "Cash Withdraw"]);
            }else{
                PosOrders::where('id', $req->order_id)->update(['is_sale' => '1', 'payment_method' => $methods[0]]);
            }

        }

        $q = PosOrderAccount::where('order_id', $req->order_id)->delete();
        // return $q;

        $total_paid = 0;
        foreach($methods AS $k => $m){
            $new_data[$k]['order_id'] = $original->id;
            $new_data[$k]['ref_no'] = $original->ref_no;
            $new_data[$k]['customer_id'] = $original->customer_id;
            $new_data[$k]['biller_id'] = $original->biller_id;
            $new_data[$k]['amount'] = $amount[$k];
            $total_paid += $amount[$k];
            $payment = explode(':',$m);
            $new_data[$k]['entry_type'] = $payment[0];
            $new_data[$k]['is_negative'] = 0;
            if(!empty($payment[1])){
                $new_data[$k]['card_type'] = $payment[1];
            }else{
                $new_data[$k]['card_type'] = '';
            }
            if($m === "Workshop"){
                $new_data[$k]['entry_type'] = 'Workshop';
                $new_data[$k]['is_negative'] = 0;
            }
            if($m === "Cash Withdraw"){
                $new_data[$k]['entry_type'] = 'Cash';
                $new_data[$k]['is_negative'] = 1;
            }
        }
        // return $new_data;
        PosOrders::where('id', $req->order_id)->update(['paid_amount' => $total_paid, 'change_amount' => '0', 'grand_total' => $req->total_amount, 'total_amount' => $req->total_amount]);
        $query = PosOrderAccount::insert($new_data);
        if($query){

            PosLog::SaveLog('Order # '.$original->ref_no.' payments were updated.', $original->warehouse, $original->created_at );
            return back()->with('success', 'Order updated');
        }else{
            return back()->with('error', 'Order cannot be updated');
        }

    }

    public function dailySalesPage()
    {
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['settings'] = Settings::web_settings();
        $data['sale_types'] = PosOrders::sale_types();
        $data['sale_date'] = date('Y-m-d', strtotime('today'));
        //$data['all_orders'] = PosOrders::day_wise_sales(0, $data['sale_date'], 0, true, true);
        $data['warehouses'] = Warehouse::getAllWarehouses();
        return view('admin.sales.daily_sales', $data);
    }

    public function dailySales(Request $req)
    {

        $req->validate([
            'warehouse'   => 'required|min:1',
            'sale_type'   => 'required|min:0',
            'sale_date'   => 'required|min:1',
        ]);
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['settings'] = Settings::web_settings();
        $data['sale_types'] = PosOrders::sale_types();

        $data['sale_date'] = date('Y-m-d', strtotime($req->sale_date));
        $data['warehouses'] = Warehouse::getAllWarehouses();
        //$data['all_orders'] = PosOrders::select(['u.*', 'w.*', 'os.*', 'pos_orders.*', 'pos_orders.id as order_id'])->join('users AS u', 'u.id', 'pos_orders.biller_id')->join('warehouse as w', 'w.id', 'pos_orders.warehouse')->join('order_status as os', 'os.id', 'order_status')->whereBetween('pos_orders.created_at', [$start, $end])->where('w.id', $req->warehouse)->get();
        if($req->sale_type == '0'){
            $data['all_orders'] = PosOrders::day_wise_sales($req->warehouse, $data['sale_date'], $req->sale_type, false, true);
        }else{
            $data['all_orders'] = PosOrders::day_wise_sales($req->warehouse, $data['sale_date'], $req->sale_type);
        }

        return view('admin.sales.daily_sales', $data);
    }


    public function PettyCashReportPage()
    {
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['settings'] = Settings::web_settings();
        $data['start_date'] = date('Y-m-d', strtotime('today'));
        $data['end_date'] = date('Y-m-d', strtotime('today'));
        $data['warehouse'] = ['id' => 0, 'warehouse_name' => "All Shops"];
        //$data['all_orders'] = PosOrders::day_wise_sales(0, $data['sale_date'], 0, true, true);
        $data['warehouses'] = Warehouse::getAllWarehouses();
        return view('admin.sales.petty_cash_report', $data);
    }

    public function PettyCashReport(Request $req)
    {

        $req->validate([
            'start_date'   => 'required|min:0',
            'end_date'   => 'required|min:1',
        ]);
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['settings'] = Settings::web_settings();
        $data['sale_types'] = PosOrders::sale_types();

        $data['start_date'] = date('Y-m-d', strtotime($req->start_date));
        $data['end_date'] = date('Y-m-d', strtotime($req->end_date));
        $data['warehouse'] = ['id' => 0, 'warehouse_name' => "All Shops"];
        $data['warehouses'] = Warehouse::getAllWarehouses();
        if(empty($req->warehouse) || $req->warehouse == 0){
            $data['all_orders'] = PosOrders::PettyCashList(null, $data['start_date'], $data['end_date']);
        }else{
            $data['warehouse'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['all_orders'] = PosOrders::PettyCashList($req->warehouse, $data['start_date'], $data['end_date']);
        }
        $data['grand_total'] = $data['all_orders']->sum('grand_total');
        return view('admin.sales.petty_cash_report', $data);
    }

    public function dailyDetailSales(Request $req)
    {
        $data['settings'] = Settings::web_settings();
        $data['warehouses'] = Warehouse::getAllWarehouses();

        if(!empty($req->input())){
            $req->validate([
                'warehouse'   => 'required|min:1',
                'sale_date'   => 'required|min:1',
            ]);
            $data['shop'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['is_admin'] = Session::get('roles')->is_admin;
            $data['sale_date'] = date('Y-m-d', strtotime($req->sale_date));
            $data['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $data['sale_date'], 'card' ,true);
            $data['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $data['sale_date'], 'cash' ,true);

            $data['all_orders'] = PosOrders::get_all_sales($req->warehouse, $data['sale_date']);

        }


        return view('admin.sales.daily_detail_sales', $data);
    }

    public function DetailOrdersList(Request $req)
    {
        $data['settings'] = Settings::web_settings();

        if(!empty($req->input())){
            $req->validate([
                'order_ids'   => 'required',
                'warehouse' => 'required'
            ]);
            $data['shop'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['is_admin'] = Session::get('roles')->is_admin;
            $data['card_sale'] = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                ->where('pos_order_account.entry_type', 'card')
                ->where('po.is_sale', '1')
                ->whereIn("po.id", explode(",", $req->order_ids))
                ->sum('amount');
            $data['cash_sale'] = PosOrderAccount::join('pos_orders AS po', 'po.id', 'pos_order_account.order_id')
                ->where('pos_order_account.entry_type', 'cash')
                ->where('po.is_sale', '1')
                ->whereIn("po.id", explode(",", $req->order_ids))
                ->sum('amount');

            $data['all_orders'] = PosOrders::select(['u.*', 'pos_orders.*', 'pos_orders.id AS order_id', 'w.*', DB::raw('
                EXISTS (
                    SELECT 1 FROM pos_order_products 
                    WHERE pos_order_products.order_id = pos_orders.id 
                    AND pos_order_products.product_type = "1"
                    AND pos_order_products.product_condition = "2"
                ) AS contains_old_bike
            ')])
            ->join('users AS u', 'u.id', 'pos_orders.biller_id')
            ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
            ->whereIn("pos_orders.id", explode(",", $req->order_ids))
            ->where('pos_orders.is_sale', '1')
            ->get();
        }


        return view('admin.sales.detail_orders_list', $data);
    }


    public function monthlyDetailSales(Request $req)
    {
        $data['settings'] = Settings::web_settings();
        $data['warehouses'] = Warehouse::getAllWarehouses();

        if(!empty($req->input())){
            $req->validate([
                'warehouse'   => 'required|min:1',
                'start_date'   => 'required',
                'end_date'   => 'required',
            ]);
            $data['shop'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['is_admin'] = Session::get('roles')->is_admin;
            $data['start'] = date('Y-m-d', strtotime($req->start_date));
            $data['end'] = date('Y-m-d', strtotime($req->end_date));
            $data['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$data['start'], $data['end']], 'card' ,true);
            $data['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$data['start'], $data['end']], 'cash' ,true);

            $data['all_orders'] = PosOrders::get_all_sales($req->warehouse, [$data['start'], $data['end']]);

        }


        return view('admin.sales.monthly_detail_sales', $data);
    }

    public function checkCustomerSales(Request $req)
    {
        $data['settings'] = Settings::web_settings();
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data["current_term"] = "";
        if(!empty($req->input())){
            $req->validate([
                'search_term'   => 'required',
            ]);

            $data["current_term"] = $req->search_term;
            $warehouse = Session::get('warehouse');
            if(isset($req->warehouse)){
                $warehouse = $req->warehouse;
            }
            $customer = PosCustomers::SearchCustomersByWarehouse($req->search_term, $warehouse, true);
            if($customer){
                $orders = PosOrders::select(['u.*', 'pos_orders.*', 'pos_orders.id AS order_id', 'w.*'])
                ->join('users AS u', 'u.id', 'pos_orders.biller_id')
                ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
                ->where('pos_orders.is_sale', '1')
                ->where('pos_orders.customer_id', $customer['id'])
                ->get()->toArray();
                foreach($orders as $n => $o){
                    $orders[$n]['products'] = PosOrderProducts::join('product AS p','p.id','pos_order_products.product_id')
                    ->join('product_variation AS v', 'v.variation_id', 'pos_order_products.variation_id')
                    ->where('pos_order_products.order_id', $o["id"])
                    ->where('pos_order_products.product_id', '<>' ,'0')
                    ->where('pos_order_products.service_id', '0')
                    ->where('pos_order_products.gen_product_id', '0')
                    ->get()->toArray();

                    $orders[$n]['services'] = PosOrderProducts::join('services AS s','s.id','pos_order_products.service_id')
                    ->where('pos_order_products.order_id', $o["id"])
                    ->where('pos_order_products.product_id', '0')
                    ->where('pos_order_products.service_id', '<>' ,'0')
                    ->where('pos_order_products.gen_product_id', '0')
                    ->get()->toArray();

                    $orders[$n]['gen_products'] = PosOrderProducts::join('pos_general_products AS pg','pg.pos_general_product_id','pos_order_products.gen_product_id')
                    ->where('pos_order_products.order_id', $o["id"])
                    ->where('pos_order_products.product_id', '0')
                    ->where('pos_order_products.service_id', '0')
                    ->where('pos_order_products.gen_product_id', '<>' ,'0')
                    ->get()->toArray();

                    $orders[$n]['general'] = PosOrderProducts::where('pos_order_products.order_id', $o["id"])
                    ->where('pos_order_products.is_general', '1')
                    ->get()->toArray();
                }
                $data["customer"] = $customer;
                $data["all_orders"] = $orders;
                return view('admin.customers.check_customer_sales', $data);
            }

            return back()->with("error", "No Customer Found");

        }


        return view('admin.customers.check_customer_sales', $data);
    }

    public function monthlySalesPage()
    {
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['warehouse_name'] = "";
        $data['type'] = "";
        return view('admin.sales.monthly_sales', $data);
    }


    public function monthlySales(Request $req)
    {
        $req->validate([
            'warehouse'   => 'required',
            'start_date'   => 'required',
            'end_date'   => 'required',
        ]);
        $data['type'] = "";
        $start = date('Y-m-d', strtotime($req->start_date)) . ' 00:00:00';
        $end = date('Y-m-d', (strtotime($req->end_date))).' 23:59:59';

        $data['start'] = $start;
        $data['end'] = $end;

        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['all_orders'] = PosOrders::select(['u.*', 'w.*', 'os.*', 'pos_orders.*', 'pos_orders.id as order_id'])
        ->join('users AS u', 'u.id', 'pos_orders.biller_id')
        ->join('warehouse as w', 'w.id', 'pos_orders.warehouse')
        ->join('order_status as os', 'os.id', 'order_status')
        ->whereBetween('pos_orders.created_at', [$start, $end])
        ->where('w.id', $req->warehouse);

        if(!empty($req->type)){
            $data['type'] = $req->type;
            if($req->type == "Card"){
                $data['all_orders'] = $data['all_orders']->where('pos_orders.payment_method', "LIKE", "%Card:%");
            }else{
                $data['all_orders'] = $data['all_orders']->where('pos_orders.payment_method', $req->type);
            }
        }
        $data['all_orders'] = $data['all_orders']->orderByRaw('pos_orders.id ASC')->get();
        $data["warehouse_name"] = "";
        $w = Warehouse::where('id', $req->warehouse)->first();
        if($w){
            $data["warehouse_name"] = $w["warehouse_name"];
        }

        return view('admin.sales.monthly_sales', $data);

    }

    public function typeWiseSales(Request $req)
    {
        $data['is_admin'] = Session::get('roles')->is_admin;
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['warehouse_name'] = "";
        if(!empty($req->input())){
            $req->validate([
                'warehouse'  => 'required|min:1',
                'start_date' => 'required',
                'end_date'   => 'required',
            ]);

            $data['start'] = date('Y-m-d 00:00:00', strtotime($req->start_date));

            if(strtotime($req->start_date) >= strtotime($req->end_date)){
                $data['end'] = date('Y-m-d 23:59:00', (strtotime($req->start_date)));
            }else{
                $data['end'] = date('Y-m-d 23:59:00', (strtotime($req->end_date)));
            }

            $data['warehouse_name'] = Warehouse::where('id', $req->warehouse)->first()->warehouse_name;
            $data['sold_products'] = SoldProducts::selectRaw('item_title AS name, sum(quantity) as quantity, sum(quantity * unit_price) as total, product_type, product_condition, item_type')
            ->where('sold_by', 'pos')
            ->where('warehouse', $req->warehouse)
            ->whereBetween('sold_date', [$data['start'], $data['end']])
            ->groupBy(['item_title', 'product_type', 'product_condition', 'item_type'])
            ->orderBy('product_type', 'ASC')
            ->get()
            ->toArray();

            $data['order_deposits'] = Deposits::join('pos_order_products AS a', 'a.item_type_id', 'deposits.deposit_id')
            ->where('deposits.warehouse', $req->warehouse)
            ->whereBetween('deposits.deposit_date', [$data['start'], $data['end']])
            ->where('deposits.deposit_status', '<>', 'Completed')
            ->where('a.item_type', 'Deposit')
            ->get()
            ->toArray();

            foreach($data['order_deposits'] as $k => $d){
                $data['order_deposits'][$k]['products'] = Deposits::get_deposit_products($d['deposit_id']);
            }

            $data['workshop'] = Workshop::join('pos_order_products AS a', 'a.item_type_id', 'pos_workshop_jobs.job_id')
            ->join('pos_orders AS po', 'po.id', 'a.order_id')
            ->where('pos_workshop_jobs.warehouse', $req->warehouse)
            ->whereBetween('po.created_at', [$data['start'], $data['end']])
            ->where('a.item_type', 'Workshop')
            ->get()
            ->toArray();

            foreach($data['workshop'] as $k => $w){
                $data['workshop'][$k]['products'] = WorkshopProducts::get_workshop_job_products($w['job_id']);
            }


            //dd($data['workshop']);
            //$data['new_bike'] = PosOrderProducts::select(['pos_order_products.variation_id', 'pos_order_products.quantity'])->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '1')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->groupBy(['pos_order_products.variation_id', 'sum(pos_order_products.quantity)'])->get()->toArray();

            /* $new_p_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pv.variation_name AS name, sum(pos_order_products.quantity) as quantity, sum(pos_order_products.sub_total) AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '1')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->groupBy(['pos_order_products.variation_id', 'variation_name', 'pos_order_products.product_sale_note'])->get()->toArray();

            $new_g_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, gp.general_product_name AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '1')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $new_p_bike_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pv.variation_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_workshop_products.variation_id')->join('product AS pr', 'pr.id', 'pv.product_id')->where('pr.product_type', '1')->where('pr.product_condition', '1')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->groupBy(['pos_workshop_products.variation_id', 'variation_name', 'pos_workshop_products.general_title'])->get()->toArray();
            $new_g_bike_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, gp.general_product_name AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_workshop_products.general_product_id')->where('gp.type', '1')->where('gp.product_condition', '1')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->get()->toArray();
            $data['new_bikes'] = array_merge($new_p_bike, $new_g_bike, $new_p_bike_service, $new_g_bike_service);

            $old_p_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pv.variation_name AS name, sum(pos_order_products.quantity) as quantity, sum(pos_order_products.sub_total) AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '2')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->groupBy(['pos_order_products.variation_id', 'variation_name', 'pos_order_products.product_sale_note'])->get()->toArray();
            $old_g_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, gp.general_product_name AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('pos_order_products.product_type', '1')->where('pos_order_products.product_condition', '2')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $cash_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pos_order_products.product_sale_note AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_cash_purchases AS pc', 'pc.cash_purchase_id', 'pos_order_products.cash_purchase_id')->where('pc.is_bike', '1')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $part_bike = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pos_order_products.product_sale_note AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_part_ex AS pc', 'pc.part_ex_id', 'pos_order_products.part_ex_id')->where('pc.is_bike', '1')->where('po.is_partially_paid', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $old_p_bike_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pv.variation_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_workshop_products.variation_id')->join('product AS pr', 'pr.id', 'pv.product_id')->where('pr.product_type', '1')->where('pr.product_condition', '2')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->groupBy(['pos_workshop_products.variation_id', 'variation_name', 'pos_workshop_products.general_title'])->get()->toArray();
            $old_g_bike_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, gp.general_product_name AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_workshop_products.general_product_id')->where('gp.type', '1')->where('gp.product_condition', '2')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->get()->toArray();
            $data['old_bikes'] = array_merge($old_p_bike, $old_g_bike, $cash_bike, $part_bike, $old_p_bike_service, $old_g_bike_service);

            $new_p_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pv.variation_name AS name, sum(pos_order_products.quantity) as quantity, sum(pos_order_products.sub_total) AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.product_type', '>', '1')->where('pos_order_products.product_condition', '1')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->groupBy(['pos_order_products.variation_id', 'variation_name', 'pos_order_products.product_sale_note'])->get()->toArray();
            $new_g_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, gp.general_product_name AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('pos_order_products.product_type', '>', '1')->where('pos_order_products.product_condition', '1')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $new_p_part_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pv.variation_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_workshop_products.variation_id')->join('product AS pr', 'pr.id', 'pv.product_id')->where('pr.product_type', '>' ,'1')->where('pr.product_condition', '1')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->groupBy(['pos_workshop_products.variation_id', 'variation_name', 'pos_workshop_products.general_title'])->get()->toArray();
            $new_g_part_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, gp.general_product_name AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_workshop_products.general_product_id')->where('gp.type', '>' ,'1')->where('gp.product_condition', '1')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->get()->toArray();
            $data['new_parts'] = array_merge($new_p_part, $new_g_part, $new_p_part_service, $new_g_part_service);

            $old_p_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pv.variation_name AS name, sum(pos_order_products.quantity) as quantity, sum(pos_order_products.sub_total) AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')->where('pos_order_products.product_type', '>', '1')->where('pos_order_products.product_condition', '2')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->groupBy(['pos_order_products.variation_id', 'variation_name', 'pos_order_products.product_sale_note'])->get()->toArray();
            $old_g_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, gp.general_product_name AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_order_products.gen_product_id')->where('pos_order_products.product_type', '>', '1')->where('pos_order_products.product_condition', '2')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $cash_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pos_order_products.product_sale_note AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_cash_purchases AS pc', 'pc.cash_purchase_id', 'pos_order_products.cash_purchase_id')->where('pc.is_bike', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $part_part = PosOrderProducts::selectRaw('pos_order_products.product_sale_note AS g_name, pos_order_products.product_sale_note AS name, pos_order_products.quantity, pos_order_products.sub_total AS total')->join('pos_orders AS po', 'po.id', 'pos_order_products.order_id')->join('pos_part_ex AS pc', 'pc.part_ex_id', 'pos_order_products.part_ex_id')->where('pc.is_bike', '0')->where('po.warehouse', $req->warehouse)->whereBetween('po.created_at', [$data['start'], $data['end']])->get()->toArray();
            $old_p_part_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pv.variation_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('product_variation AS pv', 'pv.variation_id', 'pos_workshop_products.variation_id')->join('product AS pr', 'pr.id', 'pv.product_id')->where('pr.product_type', '>' ,'1')->where('pr.product_condition', '2')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->groupBy(['pos_workshop_products.variation_id', 'variation_name', 'pos_workshop_products.general_title'])->get()->toArray();
            $old_g_part_service = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, gp.general_product_name AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')->join('pos_general_products AS gp', 'gp.pos_general_product_id', 'pos_workshop_products.general_product_id')->where('gp.type', '>' ,'1')->where('gp.product_condition', '2')->where('wj.is_completed', '1')->where('wj.warehouse', $req->warehouse)->whereBetween('wj.completed_date', [$data['start'], $data['end']])->get()->toArray();
            $data['old_parts'] = array_merge($old_p_part, $old_g_part, $cash_part, $part_part, $old_p_part_service, $old_g_part_service);

            $services = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, s.service_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')
            ->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')
            ->join('services AS s', 's.id', 'pos_workshop_products.service_id')
            ->join('pos_orders AS po', 'po.workshop_job_id', 'wj.job_id')
            ->where('po.is_sale', '1')
            ->where('wj.is_completed', '1')
            ->where('wj.warehouse', $req->warehouse)
            ->whereBetween('wj.completed_date', [$data['start'], $data['end']])
            ->whereBetween('po.created_at', [$data['start'], $data['end']])
            ->groupBy(['s.id', 's.service_name', 'pos_workshop_products.general_title'])
            ->get()
            ->toArray();
            $g_services = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pos_workshop_products.general_title AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')
            ->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')
            ->join('pos_orders AS po', 'po.workshop_job_id', 'wj.job_id')
            ->where('po.is_sale', '1')
            ->where('wj.is_completed', '1')
            ->where('pos_workshop_products.is_general_service', '1')
            ->where('wj.warehouse', $req->warehouse)
            ->whereBetween('wj.completed_date', [$data['start'], $data['end']])
            ->whereBetween('po.created_at', [$data['start'], $data['end']])
            ->get()
            ->toArray();

            $deposit_services = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, s.service_name AS name, sum(pos_workshop_products.quantity) as quantity, sum(pos_workshop_products.sub_total) AS total')
            ->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')
            ->join('pos_orders AS po', 'po.workshop_job_id', 'wj.job_id')
            ->join('services AS s', 's.id', 'pos_workshop_products.service_id')
            ->where('po.is_sale', '1')
            ->whereRaw('wj.deposit_taken < wj.total_bill')
            ->where('wj.warehouse', $req->warehouse)
            ->whereBetween('wj.created_at', [$data['start'], $data['end']])
            ->whereBetween('po.created_at', [$data['start'], $data['end']])
            ->groupBy(['s.id', 's.service_name', 'pos_workshop_products.general_title'])
            ->get()
            ->toArray();
            $deposit_g_services = WorkshopProducts::selectRaw('pos_workshop_products.general_title AS g_name, pos_workshop_products.general_title AS name, pos_workshop_products.quantity, pos_workshop_products.sub_total AS total')
            ->join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_workshop_products.job_id')
            ->join('pos_orders AS po', 'po.workshop_job_id', 'wj.job_id')
            ->where('po.is_sale', '1')
            ->whereRaw('wj.deposit_taken < wj.total_bill')
            ->where('pos_workshop_products.is_general_service', '1')
            ->where('wj.warehouse', $req->warehouse)
            ->whereBetween('wj.created_at', [$data['start'], $data['end']])
            ->whereBetween('po.created_at', [$data['start'], $data['end']])
            ->get()
            ->toArray();

            $data['services'] = array_merge($services, $g_services);
            $data['deposit_services'] = array_merge($deposit_services, $deposit_g_services);
            // $data['total_service_deposit'] = PosOrderProducts::join('pos_workshop_jobs AS wj', 'wj.job_id', 'pos_order_products.workshop_job_id')
            // ->join('pos_orders AS po', 'po.workshop_job_id', 'wj.job_id')
            // ->where('wj.warehouse', $req->warehouse)
            // ->whereBetween('wj.completed_date', [$data['start'], $data['end']])
            // ->where('po.is_sale', '1')
            // ->where('wj.is_completed', '<>', '1')
            // ->sum('pos_order_products.sub_total');

            $data['total_service_deposit'] = Workshop::join('pos_orders AS po', 'po.workshop_job_id', 'pos_workshop_jobs.job_id')
            ->where('pos_workshop_jobs.warehouse', $req->warehouse)
            ->whereBetween('pos_workshop_jobs.created_at', [$data['start'], $data['end']])
            ->where('po.is_sale', '1')
            ->whereRaw('pos_workshop_jobs.deposit_taken < pos_workshop_jobs.total_bill')
            ->sum('pos_workshop_jobs.deposit_taken');


            // $data['total_service_completed'] = Workshop::join('pos_orders AS po', 'po.workshop_job_id', 'pos_workshop_jobs.job_id')
            // ->where('pos_workshop_jobs.warehouse', $req->warehouse)
            // ->whereBetween('pos_workshop_jobs.completed_date', [$data['start'], $data['end']])
            // ->where('po.is_sale', '1')
            // ->sum('pos_workshop_jobs.completed_amount_taken');
            $data['total_service_completed'] = 0;
            $partial_orders = PosOrders::where('warehouse', $req->warehouse)->whereBetween('created_at', [$data['start'], $data['end']])->where('is_partially_paid', '1')->get()->toArray();

            $data['total_deposit'] = 0;
            $data['deposit_bikes'] = [];
            foreach ($partial_orders as $k => $par) {
                $nb = PosOrderProducts::selectRaw('product_sale_note AS g_name, product_sale_note AS name, quantity, sub_total AS total')->where('product_type', '1')->where('product_condition', '1')->where('order_id', $par['id'])->get()->toArray();
                $others = PosOrderProducts::where('product_type', '<>' ,'1')->where('order_id', $par['id'])->sum('sub_total');
                $ob = PosOrderProducts::selectRaw('product_sale_note AS g_name, product_sale_note AS name, quantity, sub_total AS total')->where('product_type', '1')->where('product_condition', '2')->where('order_id', $par['id'])->get()->toArray();
                if(!empty($nb) && empty($ob)){
                    $data['total_deposit'] += $par['paid_amount'] - $others;
                }elseif(empty($nb) && !empty($ob)){
                    $data['total_deposit'] = $par['paid_amount'] - $others;
                }elseif(!empty($nb) && !empty($ob)){
                    $data['total_deposit'] += $par['paid_amount'] - $others;
                }
                $data['deposit_bikes'][] = array_merge($ob, $nb);
            } */

            $data['load_report'] = 1;

            // echo "<pre>";
            // print_r($data['services']);
            // die();


        }

        return view('admin.sales.type_wise_sales', $data);

    }


    public function EditDaySheet($id, Request $req)
    {
        $data['daysheet'] = Daysheet::where('daysheet_id', $id)->first();
        if(empty($data['daysheet'])){
            abort(404);
        }
        //delete closing time

        RegisterTiming::where('warehouse_id', $data['daysheet']->warehouse_id)
        ->whereDate('opening_time', $data['daysheet']->daysheet_date)
        ->update([
            'closing_time' => null
        ]);

        return redirect(route('reports.day.sheet')."?w=".$data['daysheet']->warehouse_id."&date=".$data['daysheet']->daysheet_date);

        $data['register'] = RegisterTiming::where('warehouse_id', $data['daysheet']->warehouse_id)
            ->whereDate('opening_time', $data['daysheet']->daysheet_date)
            ->first();
        if(!empty($req->input())){

            //dd($req->input());
            $web_data['opening_amount'] = $req->opening_amount;
            $web_data['cash_total'] = $req->cash_total;
            $web_data['today_cash'] = $req->today_cash;
            $web_data['cash_in_envelope'] = $req->cash_in_envelope;
            $web_data['cash_in_hand'] = $req->cash_in_hand;
            $web_data['adjustment_amount'] = $req->adjustment_amount;
            $web_data['closing_amount'] = $req->closing_amount;

            $ti_web_data['opening_amount'] = $req->opening_amount;
            $ti_web_data['closing_amount'] = $req->closing_amount;
            Daysheet::where('daysheet_id', $id)->update($web_data);
            RegisterTiming::where('daysheet_id', $id)->update($ti_web_data);
            //dd($web_data);
            return back()->with('success','Daysheet updated');
        }


        return view('admin.sales.edit_daysheet', $data);

    }

    public function DeptWiseSales(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['categories'] = Category::all_categories();

        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:1',
                'category' => 'required|numeric|min:1',
                'start_date' => 'required',
                'end_date' => 'required',
            ]);

            $data['cat_details'] = Category::get_category_details($req->category);
            $data['shop_details'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['products'] = SoldProducts::select('sold_products.item_type_id',  'sold_products.item_title', 'p.category', DB::raw('sum(sold_products.quantity) as total_quantity'), DB::raw('avg(sold_products.unit_price) as avg_price'))
            ->join('product_variation as pv', 'pv.variation_id', 'sold_products.item_type_id')
            ->join('product as p', 'p.id', 'pv.product_id')
            ->where('sold_products.item_type', 'product')
            ->where('p.category', $req->category)
            ->where('sold_products.warehouse', $req->warehouse)
            ->whereBetween('sold_products.sold_date', [date('Y-m-d', strtotime($req->start_date)), date('Y-m-d', strtotime($req->end_date))])
            ->groupBy('sold_products.item_type_id')
            ->groupBy('sold_products.item_title')
            ->get();

            // echo '<pre>';
            // print_r($data['products']->toArray());
            // die();


        }

        return view('admin.sales.category_wise_sales', $data);

    }

    public function ProductWiseSales(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['start_date'] = date('Y-m-d');
        $data['end_date'] = date('Y-m-d');
        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:1',
                'start_date' => 'required',
                'end_date' => 'required',
            ]);

            $data['shop_details'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['start_date'] = $req->start_date;
            $data['end_date'] = $req->end_date;
            $data['products'] = SoldProducts::select('sold_products.item_type_id',  'sold_products.item_title', 'c.category_name', 'b.brand_name', DB::raw('sum(sold_products.quantity) as total_quantity'), DB::raw('avg(sold_products.unit_price) as avg_price'))
            ->join('product_variation as pv', 'pv.variation_id', 'sold_products.item_type_id')
            ->join('product as p', 'p.id', 'pv.product_id')
            ->join('product_categories as c', 'c.category_id', 'p.category')
            ->join('product_brands as b', 'b.id', 'p.brand')
            ->where('sold_products.item_type', 'product')
            ->where('sold_products.warehouse', $req->warehouse)
            ->whereBetween('sold_products.sold_date', [date('Y-m-d', strtotime($req->start_date)), date('Y-m-d', strtotime($req->end_date))])
            ->groupBy('sold_products.item_type_id')
            ->groupBy('sold_products.item_title')
            ->get();

            // echo '<pre>';
            // print_r($data['products']->toArray());
            // die();


        }

        return view('admin.sales.product_wise_sales', $data);

    }

}
