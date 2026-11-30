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
use App\Models\Workshop;
use App\Models\WorkshopProducts;
use App\Models\CashPurchases;
use App\Models\SalaryAccount;
use App\Models\StockDetails;
use App\Models\BikesInventory;
use App\Models\SoldProducts;
use App\Models\POSGeneralProducts;
use Illuminate\Support\Facades\Http;
use App\Models\ProductType;

class ApiController extends Controller
{
    public function SalesReport(Request $req){
        if(!empty($req->date) && $req->date != null){
            $result['date'] = date('d M, Y', strtotime($req->date));
            $warehouses = Warehouse::getAllWarehouses();
            $result['status'] = 'success';
            $result['msg'] = 'Report Loaded Successfully!!!';
            foreach($warehouses as $k => $w){
                $result['res'][$k]['warehouse'] = $w->warehouse_name;
                $result['res'][$k]['cash'] = PosOrderAccount::get_all_sales_by_payment_type($w->id, $result['date'], 'cash' ,true);
                $result['res'][$k]['card'] = PosOrderAccount::get_all_sales_by_payment_type($w->id, $result['date'], 'card' ,true);
                $result['res'][$k]['cash_purchases'] = PosOrderAccount::get_all_cash_purchase($w->id, $result['date'], 'all' ,true);
                $result['res'][$k]['part_ex'] = PosOrderAccount::get_all_sales_by_payment_type($w->id, $result['date'], 'part-ex' ,true);
                $result['res'][$k]['services'] = PosOrders::get_all_sales($w->id, $result['date'], 'workshop', true);
                $result['res'][$k]['cash_refund'] = PosOrderAccount::get_all_refunds($w->id, $result['date'], 'cash', true);
                $result['res'][$k]['card_refund'] = PosOrderAccount::get_all_refunds($w->id, $result['date'], 'card', true);
                $result['res'][$k]['other_expenses'] = PosOrderAccount::get_cash_withdraws($w->id, $result['date'], true);
                $result['res'][$k]['total_sale'] = PosOrders::get_all_sales($w->id, $result['date'], 'all' ,true);

            }
            //$data['res']

        }else{
            $result['status'] = 'error';
            $result['msg'] = 'Select a valid date';
        }
        return $result;
    }

    public function DetailSalesReport(Request $req){
        $result['status'] = 'success';
        $result['msg'] = 'Report Loaded Successfully!!!';
        $result['date'] = date('d M, Y', strtotime($req->date));
        $w = Warehouse::warehouse_details($req->warehouse);
        $result['warehouse'] = $w['warehouse_name'];
        $result['res']['Total Sale'] = PosOrders::get_all_sales($req->warehouse, $result['date'], 'all', true);
        $result['res']['Cash Sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $result['date'], 'cash', true);
        $result['res']['PartEx'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $result['date'], 'part-ex', true);
        $result['res']['Total Cash'] = $result['res']['Cash Sale'] + $result['res']['PartEx'];
        $result['res']['Bank Deposit'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $result['date'], 'Deposit', true);

        //$result['res']['repair_voucher'] = $d->repair_voucher;

        $result['res']['Paypal'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $result['date'], 'paypal', true);
        $result['res']['Workshop'] = PosOrderAccount::get_workshop_method_sales($req->warehouse, $result['date'], true);

        //$result['res']['cycle_scheme'] = $d->cycle_scheme;

        $result['res']['Card Sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, $result['date'], 'card', true);
        $result['res']['Total Card'] = $result['res']['Card Sale'];
        $result['res']['Bank Refund'] = 0;
        $result['res']['Cash Refund'] = PosOrderAccount::get_all_refunds($req->warehouse, $result['date'], 'cash', true);
        $result['res']['Card Refund'] = PosOrderAccount::get_all_refunds($req->warehouse, $result['date'], 'card', true);
        $result['res']['Net Sale'] = $result['res']['Total Sale'] - $result['res']['Cash Refund'] - $result['res']['Card Refund'] - $result['res']['PartEx'] - $result['res']['Paypal'] - $result['res']['Bank Refund'];

        $result['res']['Services'] = PosOrders::get_all_sales($req->warehouse, $result['date'], 'workshop', true);
        $result['res']['New Parts'] = PosOrderProducts::get_sales_by_product_type($req->warehouse, $result['date'], 'parts', 'new', true);
        $result['res']['Old Parts'] = PosOrderProducts::get_sales_by_product_type($req->warehouse, $result['date'], 'parts', 'old', true);
        $result['res']['New Accessories'] = PosOrderProducts::get_sales_by_product_type($req->warehouse, $result['date'], 'accessories', 'new', true);
        $result['res']['Old Accessories'] = PosOrderProducts::get_sales_by_product_type($req->warehouse, $result['date'], 'accessories', 'old', true);
        $result['res']['Cash Purchases'] = PosOrderAccount::get_all_cash_purchase($req->warehouse, $result['date'], 'all', true);
        $result['res']['Card Purchases'] = PosOrderAccount::get_all_cash_purchase($req->warehouse, $result['date'], 'card', true);

        $bike_deposits = PosOrderAccount::get_bikes_total_deposits($req->warehouse, $result['date']);
        $result['res']['New Bikes'] = PosOrderAccount::get_bike_sales_amount($req->warehouse, $result['date'], 'new') + $bike_deposits['new_bikes'] + $bike_deposits['combine_bikes'];
        $result['res']['Old Bikes'] = PosOrderAccount::get_bike_sales_amount($req->warehouse, $result['date'], 'old') + $bike_deposits['old_bikes'];
        $result['res']['No. New Bikes'] = PosOrderProducts::get_total_new_bikes_sold($req->warehouse, $result['date'], true);
        $result['res']['No. Old Bikes'] = PosOrderProducts::get_total_old_bikes_sold($req->warehouse, $result['date'], true);
        $result['res']['Wages'] = SalaryAccount::get_all_employee_wages($req->warehouse, $result['date'], 'all', true);

        $result['res']['Difference'] = $result['res']['Total Sale'] - $result['res']['Services'] - $result['res']['New Parts'] - $result['res']['Old Parts'] - $result['res']['New Accessories'] - $result['res']['Old Accessories'] - $result['res']['New Bikes'] - $result['res']['Old Bikes'];
        $result['res']['Other Expenses'] = PosOrderAccount::get_cash_withdraws($req->warehouse, $result['date'], true);
        // echo "<pre>";
        // print_r($result['res']);
        // die();
        $result['res']['Envelope'] = ($result['res']['Total Cash'] - $result['res']['Cash Purchases'] - $result['res']['Other Expenses'] - $result['res']['Wages'] - $result['res']['PartEx'] - $result['res']['Cash Refund']);
        //$data['res']
        return $result;
    }

    public function ComparisonReportByType(Request $req){
        $warehouses = Warehouse::getAllWarehouses();
        foreach($warehouses as $k => $w){
            if($req->report_type == 'Cash Sale'){
                $result['res'][$w->warehouse_name] = number_format(PosOrderAccount::get_all_sales_by_payment_type($w->id, [$req->start_date, $req->end_date], 'cash' ,true), 2, '.', '');
            }elseif($req->report_type == 'Card Sale'){
                $result['res'][$w->warehouse_name] = number_format(PosOrderAccount::get_all_sales_by_payment_type($w->id, [$req->start_date, $req->end_date], 'card' ,true), 2, '.', '');
            }elseif($req->report_type == 'Cash Outflow'){
                $result['res'][$w->warehouse_name] = number_format(PosOrderAccount::get_cash_withdraws($w->id, [$req->start_date, $req->end_date], true), 2, '.', '');
            }elseif($req->report_type == 'Total Sale'){
                $result['res'][$w->warehouse_name] = number_format(PosOrders::get_all_sales($w->id, [$req->start_date, $req->end_date], 'all', true), 2, '.', '');
            }elseif($req->report_type == 'Services'){
                $result['res'][$w->warehouse_name] = number_format(PosOrders::get_all_sales($w->id, [$req->start_date, $req->end_date], 'workshop', true), 2, '.', '');
            }
        }


        if(!empty($result['res'])){
            $result['status'] = 'success';
            $result['msg'] = 'Report Loaded Successfully!!!';
            $result['report_type'] = $req->report_type;
        }else{
            $result['status'] = 'error';
            $result['msg'] = 'Cannot load the report. Contact IT Department.';
        }
        return $result;
    }

    public function TransactionReport(Request $req){
        //return $req->input();
        if(!empty($req->input())){
            $result['res']['start_date'] = date('Y-m-d', strtotime($req->start_date));
            if(empty($req->end_date)){
                $result['res']['end_date'] = date('Y-m-d', strtotime($req->start_date));
            }else{
                $result['res']['end_date'] = date('Y-m-d', strtotime($req->end_date));
            }
            $result['res']['shop'] = Warehouse::get_warehouse_details($req->warehouse);
            $result['res']['card_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$result['res']['start_date'], $result['res']['start_date']], 'card' ,true);
            $result['res']['cash_sale'] = PosOrderAccount::get_all_sales_by_payment_type($req->warehouse, [$result['res']['start_date'], $result['res']['start_date']], 'cash' ,true);
            $result['res']['all_orders'] = PosOrders::get_all_sales($req->warehouse, [$result['res']['start_date'], $result['res']['start_date']]);

            foreach($result['res']['all_orders'] as $k => $or){
                $products = PosOrders::get_invoice_details($or['order_id']);
                $result['res']['all_orders'][$k]['all_products'] = $products['order']['all_products'];
                $result['res']['all_orders'][$k]['payment_methods'] = PosOrderAccount::where('order_id',$or['order_id'])->get();
                $sub_total = 0;
                $total_tax = 0;

                foreach($result['res']['all_orders'][$k]['all_products'] as $n => $p){
                    if($p->is_taxable){
                        $price = ($p->net_unit_price/1.2);
                        $tax = $p->net_unit_price - $price;
                    }else{
                        $price = $p->net_unit_price;
                        $tax = 0;
                    }
                    $total_tax += $tax * $p->quantity;
                    $sub_total += $price * $p->quantity;
                    $result['res']['all_orders'][$k]['all_products'][$n]['tax'] = number_format((float)$tax, 2, '.', '');
                }

                $result['res']['all_orders'][$k]['sub_total'] = number_format((float)$sub_total, 2, '.', '');
                $result['res']['all_orders'][$k]['total_tax'] = number_format((float)$total_tax, 2, '.', '');
            }
        }



        if(!empty($result['res'])){
            $result['status'] = 'success';
            $result['msg'] = 'Report Loaded Successfully!!!';
            $result['report_type'] = $req->report_type;
        }else{
            $result['status'] = 'error';
            $result['msg'] = 'Cannot load the report. Contact IT Department.';
        }
        return $result;
    }


    public function SampleCheck(Request $req){
        $wproducts = WorkshopProducts::select(['pos_workshop_products.*', 'pos_workshop_products.id as p_id', 'pv.general_product_name AS name'])
        ->join('pos_general_products AS pv', 'pv.pos_general_product_id', 'pos_workshop_products.general_product_id')
        //->whereRaw('general_title IS NULL')
        ->where('general_title', '')
        ->get()->toArray();

        $wproducts2 = WorkshopProducts::select(['pos_workshop_products.*', 'pos_workshop_products.id as p_id', 'pv.variation_name AS name'])
        ->join('product_variation AS pv', 'pv.variation_id', 'pos_workshop_products.variation_id')
        //->whereRaw('general_title IS NULL')
        ->where('general_title', '')
        ->get()->toArray();

        $wproducts3 = WorkshopProducts::select(['pos_workshop_products.*', 'pos_workshop_products.id as p_id', 'pv.service_name AS name'])
        ->join('services AS pv', 'pv.id', 'pos_workshop_products.service_id')
        //->whereRaw('general_title IS NULL')
        ->where('general_title', '')
        ->get()->toArray();


        $wproducts4 = PosOrderProducts::select(['pos_order_products.*', 'pos_order_products.id as p_id', 'pv.general_product_name AS name'])
        ->join('pos_general_products AS pv', 'pv.pos_general_product_id', 'pos_order_products.gen_product_id')
        ->where('pos_order_products.gen_product_id', '<>', '0')
        ->whereRaw('pos_order_products.product_sale_note IS NULL')
        ->get()->toArray();

        $wproducts5 = PosOrderProducts::select(['pos_order_products.*', 'pos_order_products.id as p_id'])
        ->where('pos_order_products.workshop_job_id', '<>', '0')
        ->whereRaw('pos_order_products.product_sale_note IS NULL')
        ->get()->toArray();

        $wproducts6 = PosOrderProducts::select(['pos_order_products.*', 'pos_order_products.id as p_id', 'pv.variation_name AS name'])
        ->join('product_variation AS pv', 'pv.variation_id', 'pos_order_products.variation_id')
        ->where('pos_order_products.variation_id', '<>', '0')
        ->whereRaw('pos_order_products.product_sale_note IS NULL')
        ->get()->toArray();

        //dd($wproducts6);

        foreach ($wproducts as $k => $p) {
            $new = [];
            $new['general_title'] = $p['name'];
            //$new['item_type_id'] = $p['general_product_id'];
            WorkshopProducts::where('id',$p['p_id'])->update($new);
        }

        foreach ($wproducts2 as $k => $p) {
            $new = [];
            $new['general_title'] = $p['name'];
            //$new['item_type_id'] = $p['general_product_id'];
            WorkshopProducts::where('id',$p['p_id'])->update($new);
        }

        foreach ($wproducts3 as $k => $p) {
            $new = [];
            $new['general_title'] = $p['name'];
            //$new['item_type_id'] = $p['general_product_id'];
            WorkshopProducts::where('id',$p['p_id'])->update($new);
        }



        foreach ($wproducts4 as $k => $p) {
            $new = [];
            $new['is_general_title'] = $p['name'];
            $new['product_sale_note'] = $p['name'];
            $new['item_type'] = 'General Product';
            $new['item_type_id'] = $p['gen_product_id'];
            PosOrderProducts::where('id',$p['p_id'])->update($new);
        }

        foreach ($wproducts5 as $k => $p) {
            $new = [];
            $new['product_sale_note'] = $p['is_general_title'];
            $new['item_type'] = 'Workshop';
            $new['item_type_id'] = $p['workshop_job_id'];
            PosOrderProducts::where('id',$p['p_id'])->update($new);
        }

        foreach ($wproducts6 as $k => $p) {
            $new = [];
            $new['is_general_title'] = $p['name'];
            $new['product_sale_note'] = $p['name'];
            $new['item_type'] = 'Product';
            $new['item_type_id'] = $p['variation_id'];
            PosOrderProducts::where('id',$p['p_id'])->update($new);
        }

        $wproducts7 = PosOrderProducts::select(['pos_order_products.*', 'pos_order_products.id as p_id', 'pos_order_products.is_general_title AS name'])
        ->whereRaw('pos_order_products.product_sale_note IS NULL')
        ->get()->toArray();


        //dd($wproducts7);
        foreach ($wproducts7 as $k => $p) {
            $new = [];
            $new['product_sale_note'] = $p['name'];
            $new['item_type'] = 'Withdraw';
            PosOrderProducts::where('id',$p['p_id'])->update($new);
        }

        $wproducts8 = SoldProducts::all();
        foreach ($wproducts8 as $k => $p) {
            if($p->item_type == "general product"){
                $new_p = POSGeneralProducts::where('pos_general_product_id', $p->item_type_id)->first();
                if($new_p){
                    $newp['product_type'] = $new_p->type;
                    $newp['product_condition'] = $new_p->product_condition;
                    SoldProducts::where('id',$p->id)->update($newp);
                }
            }else{
                $new_p = Product::where('id', $p->item_type_id)->first();
                if($new_p){
                    $newp['product_type'] = $new_p->product_type;
                    $newp['product_condition'] = $new_p->product_condition;
                    SoldProducts::where('id',$p->id)->update($newp);
                }
            }
        }
    }

    public function pendingJobs(Request $req){
        if($req->warehouse < 0){
            return false;
        }
        $query = Workshop::pending_jobs($req->warehouse);
        return $query->toJson();
    }


    public function GetAllEmployeeAttendance(Request $req){
        $users = User::where("warehouse", "<>", 6)->get()->toArray();
        $all_users = [];
        foreach ($users as $n => $u) {
            $at = Attendance::join('attendance_type AS at', 'at.id', 'employee_attendance.attendance_type_id')
            ->where("employee_attendance.employee_id", $u["id"])
            ->where("employee_attendance.warehouse", "<>", 6)
            ->orderBy("employee_attendance.date", "ASC")
            ->get()->toArray();

            if(count($at) > 0){
                $user = [];
                $user = $u;
                $user["attendance"] = $at;
                $all_users[] = $user;
            }
        }
        return json_encode($all_users);
    }


    public function ProductsUpdateDatabase(Request $req){
        return response()->json(['status' => 'disabled', 'message' => 'Sync from external server is disabled for security.']);
        // $url = 'https://posv2.pixxtech.com/api/get-products-for-v1';
    $params = [
        "exclude_products_names" => $done,
        "test" => "test",
    ];

    $response = Http::post($url, $params);
    // echo "<pre>";
    // //print_r($response['products']);
    // //print_r($response['result']);
    // print_r($response["result"]);

    // return ;
    $results = [];

    $warehouses = Warehouse::getAllWarehouses();

   $cats = array_column($response["products"], "category_name");

    // Product::delete();
    // DB::table('product_variation')->delete();
    foreach($response["products"] as $p){
    //    $p = $response["products"][0];
        if(in_array($p["product_name"], $done)){
            continue;
        }
        $web_data = [
            'product_name'   => $p["product_name"],
            'prefered_code'   => $p["barcode"],
            'product_code'   => $p["barcode"],
            'brand'          => '35',
            'product_condition'   => '1',
            'product_type'   => '2',
            'category'   => '1',
            'prefered_supplier'   => '6',
            'new_product_id'   => $p["product_id"],
        ];

        $cat = Category::updateOrCreate([
            'category_name'   => $p["category_name"],
        ], [
            'category_name'   => $p["category_name"],
        ]);
        if($cat){
            $web_data["category"] = $cat["id"];
        }

        $pt = ProductType::where([
            'type_name'   => $p["product_type"],
        ])->first();
        if($pt){
            $web_data["product_type"] = $pt["id"];
        }

        $check = Product::where([
            "product_name" => $p["product_name"]
        ])->first();
        if($check){
            $pr = Product::where([
                "product_name" => $p["product_name"]
            ])->update($web_data);

            $variation = [
                'pos_code' => $p["barcode"],
                'variation_name'   => $p["product_name"],
                'sale_price'   => $p["unit_price"],
                'cost_price'   => $p["cost_price"],
                "product_id"    => $check->id
            ];
            $query = DB::table('product_variation')->where([
                "product_id" => $check->id
            ])->update($variation);

            $var = DB::table('product_variation')->where('product_id', $check->id)->where('variation_name', $p["product_name"])->first();

            foreach($warehouses as $w){
                $stock_details['product_id'] = $check->id;
                $stock_details['available_stock'] = 10;
                $stock_details['variation_id'] = $var->variation_id;
                $stock_details['warehouse'] = $w->id;
                $stock_details['product_condition'] = 1;

                $results[] = StockDetails::updateOrCreate([
                    'product_id' => $stock_details['product_id'],
                    'variation_id' => $stock_details['variation_id'],
                    'warehouse' => $stock_details['warehouse'],
                ], $stock_details);
            }
            $done[] = $p['product_name'];
        }else{
            $pr = Product::create($web_data);

            $variation = [
                'pos_code' => $p["barcode"],
                'variation_name'   => $p["product_name"],
                'sale_price'   => $p["unit_price"],
                'cost_price'   => $p["cost_price"],
                "product_id"    => $pr->id
            ];
            $query = DB::table('product_variation')->insert($variation);

            $var = DB::table('product_variation')->where('product_id', $pr->id)->where('variation_name', $p["product_name"])->first();

            foreach($warehouses as $w){
                $stock_details['product_id'] = $pr->id;
                $stock_details['available_stock'] = 10;
                $stock_details['variation_id'] = $var->variation_id;
                $stock_details['warehouse'] = $w->id;
                $stock_details['product_condition'] = 1;

                $results[] = StockDetails::updateOrCreate([
                    'product_id' => $stock_details['product_id'],
                    'variation_id' => $stock_details['variation_id'],
                    'warehouse' => $stock_details['warehouse'],
                ], $stock_details);
            }
            $done[] = $p['product_name'];
        }

        Storage::disk("local")->put('new-to-old/done_products', json_encode($done));
    }

    return $results;

    }

}
