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
use App\Models\PosOrders;
use App\Models\PosOrderProducts;
use App\Models\PosOrderAccount;
use Maatwebsite\Excel\Facades\Excel;

use App\Imports\CashPurchaseImport;

class cashPurchaseController extends Controller
{
    public function viewCashPurchases(Request $req)
    {
        if (User::is_login()) {
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            $data['selected_warehouses'] = [];
            if ($priv || $data['is_admin']) {
                $data['settings'] = Settings::web_settings();
                $data['current_month'] = date('M', strtotime('this month'));
                $data['sale_date'] = date('Y-m-d', strtotime('today'));

                $data['warehouses'] = Warehouse::getAllWarehouses();
                if (!empty($req->input())) {
                    $req->validate([
                        'warehouse' => 'required',
                        'start_date' => 'required',
                        'end_date' => 'required',
                    ]);

                    $data['selected_warehouses'] = $req->warehouse;
                    $data['start_date'] = $req->start_date;
                    $data['end_date'] = $req->end_date;

                    $start = date('Y-m-d 00:00:00', strtotime($req->start_date));
                    $end = date('Y-m-d 23:59:00', strtotime($req->end_date));

                    $data['cash_purchases'] = CashPurchases::join('pos_customers AS pc', 'pc.id', 'pos_cash_purchases.customer_id')
                    ->whereIn('pc.warehouse', $req->warehouse)
                    ->whereBetween('pos_cash_purchases.cash_purchase_time', [$start, $end])
                    ->orderBy('pos_cash_purchases.cash_purchase_time', "ASC")
                    ->get();


                    foreach ($data['cash_purchases'] as $k => $p) {
                        $data['cash_purchases'][$k]['basic'] = CashPurchases::cash_purchase_basic_details($p->cash_purchase_id);
                    }
                }
                return view('admin.cash_purchases.view_cash_purchases', $data);
            } else {
                return back()->with("error", "You are not allowed to access the page.");
            }
        } else {
            return redirect('/admin/login');
        }
    }

    public function viewSingleCashPurchase(Request $req)
    {
        if (User::is_login()) {
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $priv = Roles::is_allowed('is_reports', Session::get('role'));
            if ($priv || $data['is_admin']) {
                if (empty($req->id) || $req->id <= 0) {
                    abort(404);
                }
                $data['settings'] = Settings::web_settings();
                $data['purchase'] = CashPurchases::join('pos_customers AS pc', 'pc.id', 'pos_cash_purchases.customer_id')->where('pos_cash_purchases.cash_purchase_id', $req->id)->first();
                if (!empty($data['purchase'])) {
                    $data['warehouse'] = Warehouse::warehouse_details($data['purchase']->warehouse_id);
                    $data['purchase']['details'] = CustomerCustomFields::get_cash_purchase_answers_from_cash_id($data['purchase']->cash_purchase_id);
                    return view('admin.cash_purchases.view_single_cash_purchase', $data);
                } else {
                    abort(404);
                }
            } else {
                return back()->with("error", "You are not allowed to access the page.");
            }
        } else {
            return redirect('/admin/login');
        }
    }

    public function ImportCashPurchases(Request $req)
    {
        if (User::is_login()) {
            if (!empty($req->input())) {
                // return $req->input();
                // return $req->file('excel_file');
                $req->validate([
                    // 'excel_file' => 'required|mimes:csv',
                ]);

                // Convert Excel rows to an array
                $rowsData = Excel::toArray([], $req->file('excel_file'))[0];
                $columns = $rowsData[0];
                foreach ($columns as $k => $c) {
                    $columns[$k] = strtolower($c);
                }
                // return $columns;
                $rows = [];
                foreach ($rowsData as $n => $r) {
                    if ($n != 0) {
                        $row = array_combine($columns, $r);
                        if (!empty($row["date"]) && !empty($row["amount"])) {
                            $warehouse = Warehouse::where("warehouse_name", "LIKE", "%" . $row["shop"] . "%")->first();
                            if ($warehouse) {
                                $customer = PosCustomers::updateOrCreate([
                                    'customer_name' => "Walk-in",
                                    'warehouse' => $warehouse->id,
                                    'is_cash_purchase' => 1,
                                ], [
                                    'customer_name' => "Walk-in",
                                    'warehouse' => $warehouse->id,
                                    'is_cash_purchase' => 1,
                                ]);
                                $randomHour = rand(10, 17);
                                $randomMinute = rand(0, 59);
                                $randomSeconds = rand(0, 59);
                                $randomTime = sprintf('%02d:%02d:%02d', $randomHour, $randomMinute, $randomSeconds);
                                $date = date("Y-m-d", strtotime($row["date"])) . " " . $randomTime;
                                $cp = CashPurchases::create([
                                    'is_bike' => "1",
                                    'customer_id' => $customer->id,
                                    'warehouse_id' => $warehouse->id,
                                    'legal_owner' => 1,
                                    'is_paid' => 1,
                                    'cash_purchase_amount' => $row["amount"],
                                    'cash_purchase_time' => $date,
                                ]);
                                if ($cp) {
                                    $cash_purchase_questions = [];
                                    $cash_purchase_questions[] = [
                                        'cash_purchase_id' => $cp->id,
                                        'question_id' => 1, // Bike Make
                                        'customer_id' => $customer->id,
                                        'question_answer' => $row["bike make"]  ? $row["bike make"] : "",
                                    ];
                                    $cash_purchase_questions[] = [
                                        'cash_purchase_id' => $cp->id,
                                        'question_id' => 2, // Bike Model
                                        'customer_id' => $customer->id,
                                        'question_answer' => $row["bike size"]  ? $row["bike size"] : "",
                                    ];
                                    $cash_purchase_questions[] = [
                                        'cash_purchase_id' => $cp->id,
                                        'question_id' => 1, // Bike Colour
                                        'customer_id' => $customer->id,
                                        'question_answer' => $row["bike colour"]  ? $row["bike colour"] : "",
                                    ];
                                    $cash_purchase_questions[] = [
                                        'cash_purchase_id' => $cp->id,
                                        'question_id' => 1, // Bike Frame
                                        'customer_id' => $customer->id,
                                        'question_answer' => $row["frame number"] ? $row["frame number"] : "",
                                    ];
                                    CustomerCustomFields::cash_purchase_answers_save($cash_purchase_questions);
                                    $pos_order = [
                                        'warehouse' => $warehouse->id,
                                        'biller_id' => Session::get('user_id'),
                                        'customer_id' => $customer->id,
                                        'total_items' => 1,
                                        'total_quantity' => 1,
                                        'total_discount' => 0,
                                        'total_tax' => 0,
                                        'total_amount' => (float) $row['amount'],
                                        'order_discount' => 0,
                                        'order_tax_rate' => 0,
                                        'order_tax' => 0,
                                        'order_shipping' => 0,
                                        'grand_total' => (float) $row['amount'],
                                        'received_amount' => (float) $row['amount'],
                                        'change_amount' => 0,
                                        'is_sale' => 0,
                                        'sale_note' => "",
                                        'payment_method' => 'Cash Purchase',
                                        'is_cash_purchase' => 1,
                                        'cash_purchase_id' => $cp->id,
                                        'order_status' => '3',
                                        'paid_amount' => (float) $row['amount'],
                                        'order_completed_date' => $date,
                                        'id_order_completed' => 1,
                                        'created_at' => $date,
                                    ];

                                    // Generating reference and invoice number
                                    $ref = PosOrders::get_pos_ref_invoice($warehouse->id, 'Cash Purchase');
                                    $pos_order['ref_no'] = $ref['ref_no'];
                                    $pos_order['invoice_no'] = $ref['invoice_no'];

                                    // Inserting the order data
                                    $query = PosOrders::create($pos_order);

                                    if ($query) {
                                        $order_id = $query->id;
                                        $pos_items = [
                                            'item_type' => "Withdraw",
                                            'is_general_title' => "Cash Purchase # ".$cp->id,
                                            'order_id' => $order_id,
                                            'is_general' => 1,
                                            'quantity' => 1,
                                            'net_unit_price' => $row["amount"],
                                            'discount' => 0,
                                            'tax_rate' => 0,
                                            'sub_total' => $row["amount"],
                                            'product_type' => 0,
                                            'product_condition' => 0,
                                            'product_sale_note' => "Cash Purchase # ".$cp->id,
                                        ];
                                        $pos_query = PosOrderProducts::create($pos_items);

                                        $acc['order_id'] = $order_id;
                                        $acc['ref_no'] = $query->ref_no;
                                        $acc['customer_id'] = $query->customer_id;
                                        $acc['biller_id'] = $query->biller_id;
                                        $acc['amount'] = $query->paid_amount;
                                        $acc['entry_type'] = 'Cash';

                                        $acc['is_negative'] = 1;
                                        $acc['entry_comments'] = "Cash Purchase # ".$cp->id;
                                        PosOrderAccount::create($acc);
                                    }
                                }
                            }
                        }
                    }
                }

                $warehouses = Warehouse::all();
                foreach ($warehouses as $n => $w) {
                    $no = 1;
                    $orders = PosOrders::where([
                        'payment_method' => 'Cash Purchase',
                        'warehouse' => $w->id
                    ])
                    ->orderBy("order_completed_date", "ASC")
                    ->get();
                    foreach ($orders as $order) {
                        $order->invoice_no = 'INV-CP-' . $no;
                        $order->save();
                        $no++;
                    }
                }

                // echo "<pre>";
                // print_r($rows);
                // echo "</pre>";
                // return;

                return back()->with("success", "Cash Purchases Imported");
            } else {


                $data['is_admin'] = Roles::is_admin(Session::get('role'));

                if ($data['is_admin']) {
                    return view('admin.cash_purchases.import_cash_purchase', $data);
                } else {
                    return back()->with("error", "You are not allowed to access the page.");
                }
            }
        } else {
            return redirect('/admin/login');
        }
    }
}
