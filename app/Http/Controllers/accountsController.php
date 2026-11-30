<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\User;
use App\Models\Roles;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Attendance;
use App\Models\Accounts;
use App\Models\PosRegisterTiming;
use App\Models\AccountEntry;
use App\Models\Daysheet;
use Session;

class accountsController extends Controller
{
    public function accountsList(){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_accounts', Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data['settings'] = Settings::web_settings();
                $data['accounts'] = Accounts::get_all_accounts();
                if($data['is_admin']){
                    $data['warehouses'] = Warehouse::getAllWarehouses();
                }else{
                    $data['warehouse'] = Session::get('warehouse');
                }
                return view('admin.accounts.accounts_list', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }
    public function saveAccounts(Request $req){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_accounts', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $req->validate([
                    'account_name' => 'required',
                    'account_number' => 'required',
                    'initial_balance' => 'required|numeric|min:0',
                    'warehouse_id' => 'numeric|min:0',
                ]);
                $data['account_name'] = $req->account_name;
                $data['account_number'] = $req->account_number;
                $data['initial_balance'] = $req->initial_balance;
                $data['account_description'] = $req->account_description;

                if($req->warehouse_id > 0){
                    $data['for_warehouse'] = '1';
                    $data['warehouse_id'] = $req->warehouse_id;
                }else{
                    $data['for_warehouse'] = '0';
                    $data['warehouse_id'] = '0';
                }



                if(!empty($req->acc_id) && $req->acc_id > 0){
                    //$q = Attendance::updateOrCreate( ['account_number'=>$req->account_name, 'id'=>$req->acc_id] , $data);
                    $q = Accounts::where('id',$req->acc_id)->update($data);
                    if($q){
                        return redirect(route('accounts.list'))->with("success", "Successfully updated the Account");
                    }else{
                        return redirect(route('accounts.list'))->with("error", "Account cannot be updated");
                    }
                }elseif($req->add_acc == '1'){
                //     echo "<pre>";
                // print_r($req->input());
                // die();
                    //$q = Accounts::updateOrCreate( ['account_number'=>$req->account_name, 'id'=>$req->acc_id] , $data);
                    $q = Accounts::create($data);
                    if($q){
                        return redirect(route('accounts.list'))->with("success", "Successfully Created an Account");
                    }else{
                        return redirect(route('accounts.list'))->with("error", "Account cannot be created");
                    }
                }else{
                    return back()->with("error", "System cannot be accessed at the moment");
                }

            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect(route('admin.login'));
        }
    }

    public function deleteRegister($id)
    {
        if(User::is_login()){
            $is_admin = Roles::is_admin(Session::get('role'));
            if($is_admin){
                $query=PosRegisterTiming::where("register_id", $id)->delete();
                if($query){
                    return back()->with("success", "Regsiter Entry has been deleted.");
                }else{
                    return back()->with("error", "Regsiter Entry not found.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function CashBookDetailsPage(Request $req)
    {
        // $data['warehouse_name'] = "";
        // $data['warehouses'] = Warehouse::getAllWarehouses();
        return view('admin.accounts.cash_book_details');
    }

    public function CashBookDetails(Request $req)
    {
        $req->validate([
            'start_date' => 'required',
            'end_date' => 'required',
        ]);

        $data['start'] = $req->start_date;
        $data['end'] = $req->end_date;

        $start = date("Y-m-d 00:00:00", strtotime($req->start_date));
        $end = date("Y-m-d 23:59:59", strtotime($req->end_date));

        // $data['warehouse_name'] = "";
        // $w = Warehouse::get_warehouse_details($req->warehouse);
        // $data['warehouse_name'] = $w["warehouse_name"];
        // $data['warehouses'] = Warehouse::getAllWarehouses();
        
        

        $entries = [];
        $prevDayCash = Daysheet::whereDate("daysheet_date", "<=", $start)
        ->join("warehouse as w", "daysheet.warehouse_id", "w.id")
        ->join("pos_register_timing as pt", 'pt.daysheet_id', "daysheet.daysheet_id")
        ->where("pt.closing_time", "<>", null)
        ->sum("daysheet.today_cash");

        $prevCbCash = AccountEntry::whereDate("entry_date", "<=", $start)
        // ->join("warehouse as w", "account_entries.warehouse", "w.id")
        ->where("is_negative", "0")
        ->sum("entry_amount");

        $prevCbDeduction = AccountEntry::whereDate("entry_date", "<=", $start)
        // ->join("warehouse as w", "account_entries.warehouse", "w.id")
        ->where("is_negative", "1")
        ->sum("entry_amount");

        $balance = $prevCbCash + $prevDayCash - $prevCbDeduction;

        $daysheets = Daysheet::join("pos_register_timing as pt", 'pt.daysheet_id', "daysheet.daysheet_id")
        ->join("warehouse as w", "daysheet.warehouse_id", "w.id")
        ->whereDate("daysheet.daysheet_date", ">=", $start)
        ->whereDate("daysheet.daysheet_date", "<=", $end)
        ->where("pt.closing_time", "<>", null)
        // ->whereDate("daysheet.daysheet_date", "2024-10-03")
        ->get()->toArray();
        
        // echo "<pre>";
        // print_r($daysheets);
        // return;
        
        $to_del = [];
        $done = [];

        foreach ($daysheets as $n => $d) {
            if(!empty($done[$d['warehouse_id']][$d['daysheet_date']])){
                $to_del[] = $d["register_id"];        
            }else{
                $done[$d['warehouse_id']][$d['daysheet_date']] = $d["register_id"];
            }
            $date = $d["daysheet_date"];
            $time = date("H:i:s", strtotime($d["closing_time"]));
            $entries[] = [
                'entry_amount' => $d['today_cash'],
                'description' => $d['warehouse_name'].": Net Cash in Hand",
                'entry_date' => $date ." ". $time,
                'balance' => 0,
                'is_negative' => 0,
                'entry_id' => '',
            ];
        }


        // return $to_del;
        if(!empty($to_del)){
            PosRegisterTiming::whereIn("register_id", $to_del)->delete();    
            return;
        }
        
        $cashBook = AccountEntry::whereDate("entry_date", ">=", $start)
        // ->join("warehouse as w", "account_entries.warehouse", "w.id")
        ->whereDate("entry_date", "<=", $end)
        ->get()->toArray();

        
        $entries = array_merge($entries, $cashBook);
        usort($entries, function($a, $b) {
            return strtotime($a['entry_date']) - strtotime($b['entry_date']);
        });

        $newEntries = [];
        $newEntries[] = [
            'entry_date' => "",
            'description' => "",
            'debit' => "",
            'credit' => "",
            'balance' => number_format($balance, 2),
            'entry_id' => ""
        ];



        foreach ($entries as $n => $e) {
            // if( $e['entry_amount'] <= 0) continue;
            $newEntries[$n+1]['entry_id'] = $e['entry_id'];
            $newEntries[$n+1]['entry_date'] = $e['entry_date'];
            $newEntries[$n+1]['description'] = $e['description'];

            if($e["is_negative"]){
                $balance = $balance - $e['entry_amount'];
                $newEntries[$n+1]['debit'] = $e['entry_amount'];
            } else {
                $balance = $balance + $e['entry_amount'];
                $newEntries[$n+1]['credit'] = $e['entry_amount'];
            }
            $newEntries[$n+1]['balance'] = number_format($balance, 2);
        }


        $data['entries'] = $newEntries;

        return view('admin.accounts.cash_book_details', $data);
    }

    public function CashBookEntriesPage(Request $req)
    {
        // $data['warehouses'] = Warehouse::getAllWarehouses();
        return view('admin.accounts.cash_book_entries');
    }

    public function CashBookEntries(Request $req)
    {
        $req->validate([
            'entries' => "required|array",
            // 'warehouse' => "required",
        ]);
        // $data['warehouses'] = Warehouse::getAllWarehouses();
        $entries = [];
        // return $req->entries;
        foreach ($req->entries as $n => $e) {
            if(empty($e['amount']) || empty($e['description'])) continue;
            $entries[$n]['is_negative'] = 0;
            if(!empty($e['is_negative'])){
                $entries[$n]['is_negative'] = 1;
            }
            // $w = Warehouse::get_warehouse_details($req->warehouse);

            // $entries[$n]['warehouse'] = $req->warehouse;
            $entries[$n]['account'] = "Cash Book";
            $entries[$n]['entry_amount'] = $e['amount'];
            $entries[$n]['description'] = $e['description'];
            $entries[$n]['entry_date'] = date("Y-m-d H:i:s");

            if(!empty($e["entry_date"])){
                $entries[$n]['entry_date'] = date("Y-m-d H:i:s", strtotime($e["entry_date"]));
            }
        }
        // return $entries;
        AccountEntry::insert($entries);
        return back()->with("success", "Cash Book Entries Updated");
    }

    public function DeleteCashBookEntries($id){
        if(!empty($id)){
            AccountEntry::where("entry_id", $id)->delete();
            return back()->with("success", "Cash Book Entry deleted");
        }
    }

}
