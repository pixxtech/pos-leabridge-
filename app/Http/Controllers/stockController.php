<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\StockOrder;
use App\Models\StockDetails;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Roles;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Settings;
use App\Models\BikesInventory;
use App\Models\ProductType;
use App\Http\Controllers\Files;
use Session;

class stockController extends Controller
{

    public function viewStockPage(){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_view_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($priv || $data['is_admin']){
                $data = [
                    'stocks'=>StockOrder::get_stock_data(),
                    'role' => Roles::where('id', Session::get('role'))->first(),
                ];
                $data['warehouses'] = Warehouse::getAllWarehouses();
                return view('admin.stock.view_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function viewProductStock(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['types'] = ProductType::allProductTypes();
        $data['roles'] = Session::get('roles');
        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:1',
                'type' => 'required|numeric',
                'condition' => 'required',
            ]);
            $data['form_warehouse'] = $req->warehouse;
            $data['form_type'] = $req->type;
            $data['form_condition'] = $req->condition;

            $products = Product::select([
                'product.id AS p_id',
                'product.warehouse',
                'product.product_code',
                'product.brand',
                'product.product_slug',
                'c.condition_name',
                'c.condition_code',
                'v.*'])
            ->join('product_variation AS v', 'v.product_id', 'product.id')
            ->join('product_condition AS c', 'c.id', 'product.product_condition')
            ->get()->toArray();
            foreach($products as $n => $pr){
                $d = StockDetails::where('warehouse', $req->warehouse)
                ->where('variation_id', $pr['variation_id'])
                ->first();

                if($d){
                    $products[$n] = array_merge($products[$n], $d->toArray());
                }else{
                    $nd['available_stock'] = 0;
                    $nd['sold_stock'] = 0;
                    $products[$n] = array_merge($products[$n], $nd);
                }
            }
            $data['stocks'] = $products;

             //dd($products[0]);
            // $data['stocks'] = StockDetails::get_warehouse_product_stock_by_type($req->warehouse, $req->type, $req->condition);
        }
        return view('admin.stock.view_product_stock', $data);
    }

    public function addStockPage(){
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_stock',Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $data = [
                    //'products'=> Product::all(),
                    'ref_num' => StockOrder::next_ref_num(),
                    'suppliers' => Supplier::all(),
                ];
                $data['warehouses'] = Warehouse::getAllWarehouses();
                return view('admin.stock.add_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function addStock(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_stock', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){

                $req->validate([
                    'ref_num'           =>  'required|numeric|min:1|unique:stock_order,ref_num',
                    'supplier_id'       =>  'required|min:1',
                    'total_quantity'    =>  'required|numeric|min:1',
                    'total_discount'    =>  'required|numeric|min:0',
                    'total_tax'         =>  'required|numeric|min:0',
                    'grand_total'       =>  'required|numeric|min:0',
                    'products'          =>  'required|array',
                    'variations'        =>  'required|array',
                    'cost'              =>  'required|array',
                    'quantity'          =>  'required|array',
                    'discount'          =>  'required|array',
                    'tax'               =>  'required|array',
                    'sub_total'         =>  'required|array',
                    'warehouse'         =>  'required|numeric|min:1',
                ]);
                $data = array();
                $web_data['warehouse'] = $req->warehouse;

                foreach($req->products as $k => $pr){
                    $data[$k]['product_id'] = $pr;
                    $data[$k]['product_code'] = $req->product_sup_code[$k];
                    $data[$k]['variation_id'] = $req->variations[$k];
                    $data[$k]['quantity'] = $req->quantity[$k];
                    $data[$k]['product_condition'] = $req->product_condition[$k];
                    $data[$k]['product_type'] = $req->product_type[$k];
                    $data[$k]['unit_price'] = $req->cost[$k];
                    $data[$k]['tax_paid'] = $req->tax[$k];
                    $data[$k]['discount_offered'] = $req->discount[$k];
                    $data[$k]['total_bill'] = $req->sub_total[$k];
                    $data[$k]['ref_num'] = $req->ref_num;
                    $data[$k]['warehouse'] = $web_data['warehouse'];
                }
                if($req->hasFile('order_document')){
                    $web_data['order_document'] = Files::saveFile($req->file('order_document'), 'stock-document', $req->ref_num);
                }

                $web_data['ref_num'] = $req->ref_num;
                $web_data['order_date'] = $req->order_date;
                $web_data['stock_order_no'] = $req->stock_order_no;
                $web_data['stock_invoice_no'] = $req->stock_invoice_no;
                $web_data['supplier_id'] = $req->supplier_id;
                $web_data['total_items'] = $req->total_quantity;
                $web_data['sub_total'] = $req->total_sub_total;
                $web_data['total_tax'] = $req->total_tax;
                $web_data['total_discount'] = $req->total_discount;
                $web_data['grand_total'] = $req->grand_total;
                $query = StockOrder::create($web_data);
                if($query){
                    $qu = Stock::insert($data);
                    if($qu){
                        foreach($req->products as $k => $pr){
                            //Check for Bikes
                            if($req->product_type[$k] == '1'){
                                $bikes[$k]['product_id'] = $pr;
                                $bikes[$k]['quantity'] = $req->quantity[$k];
                                $bikes[$k]['total_cost'] = $req->sub_total[$k];
                                $bikes[$k]['bike_condition'] = $req->product_condition[$k];
                                $bikes[$k]['purchase_date'] = $req->order_date;
                                $bikes[$k]['stock_order_num'] = $query->id;
                            }else{
                                $stock_details['product_id'] = $pr;
                                $stock_details['variation_id'] = $req->variations[$k];
                                $stock_details['quantity'] = $req->quantity[$k];
                                $stock_details['warehouse'] = $web_data['warehouse'];
                                $stock_details['product_condition'] = $req->product_condition[$k];
                                $q = StockDetails::update_stock($stock_details);
                            }
                        }

                        //Bikes Storing in Inventory
                        if(!empty($bikes)){
                            BikesInventory::store_multiple_bikes_from_stock($web_data['warehouse'], $bikes);
                        }
                    }

                    return back()->with("success", "Stock Added Successfully.");
                }else{
                    return back()->with("error", "Stock cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editDiscountsPage($id){
        if(User::is_login()){
            $data = [
                'categories'=>Category::all(),
                'brands'=>Brand::all(),
                'stocks'=>Stock::all(),
                'currency'=>Settings::active_currency(),
                'discount' => Stock::find($id),
            ];
            $priv = Roles::is_allowed('is_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
            }
            if($priv || $data['is_admin']){
                return view('admin.stock.edit_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editStockPage($id){
        if(User::is_login()){
            $data = [
                'products'=> Product::all(),
                'suppliers' => Supplier::all(),
            ];
            $priv = Roles::is_allowed('is_edit_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            if($data['is_admin']){
                $data['warehouses'] = Warehouse::all();
            }
            if($priv || $data['is_admin']){
                $data['stock'] = StockOrder::get_stock_order_all_data($id);
                // echo '<pre>';
                // print_r($data['stock']);
                // die();
                if(empty($data['stock'])){
                    return redirect('/admin')->with("error", "Page not Found.");
                }
                return view('admin.stock.edit_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function editStock(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_edit_stock', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){

                $req->validate([
                    'supplier_id'       =>  'required|min:1',
                    'total_quantity'    =>  'required|numeric|min:1',
                    'total_discount'    =>  'required|numeric|min:0',
                    'total_tax'         =>  'required|numeric|min:0',
                    'grand_total'       =>  'required|numeric|min:0',
                    'products'          =>  'required|array',
                    'variations'        =>  'required|array',
                    'cost'              =>  'required|array',
                    'quantity'          =>  'required|array',
                    'discount'          =>  'required|array',
                    'tax'               =>  'required|array',
                    'sub_total'         =>  'required|array',
                    'warehouse'         =>  'required|numeric|min:1',
                ]);
                $data = array();
                if($req->has('warehouse')){
                    $web_data['warehouse'] = $req->warehouse;
                }else{
                    $web_data['warehouse'] = Session::get('warehouse');
                }

                foreach($req->products as $k => $pr){
                    if(!empty($req->product_stock_id[$k])){
                        $data[$k]['id'] = $req->product_stock_id[$k];
                    }

                    $data[$k]['product_id'] = $pr;
                    $data[$k]['ref_num'] = $req->ref_num;
                    $data[$k]['product_code'] = $req->product_sup_code[$k];
                    $data[$k]['variation_id'] = $req->variations[$k];
                    $data[$k]['quantity'] = $req->quantity[$k];
                    $data[$k]['unit_price'] = $req->cost[$k];
                    $data[$k]['tax_paid'] = $req->tax[$k];
                    $data[$k]['discount_offered'] = $req->discount[$k];
                    $data[$k]['total_bill'] = $req->sub_total[$k];
                    $data[$k]['warehouse'] = $web_data['warehouse'];
                }
                if($req->hasFile('order_document')){
                    $web_data['order_document'] = Files::saveFile($req->file('order_document'), 'stock-document', $req->ref_num);
                }

                $web_data['order_date'] = $req->order_date;
                $web_data['stock_order_no'] = $req->stock_order_no;
                $web_data['stock_invoice_no'] = $req->stock_invoice_no;
                $web_data['supplier_id'] = $req->supplier_id;
                $web_data['total_items'] = $req->total_quantity;
                $web_data['sub_total'] = $req->total_sub_total;
                $web_data['total_tax'] = $req->total_tax;
                $web_data['total_discount'] = $req->total_discount;
                $web_data['grand_total'] = $req->grand_total;
                $web_data['updated_at'] = date('Y-m-d H:i:s', strtotime('now'));

                $old_stock = Stock::where('ref_num',$req->ref_num)->get()->toArray();



                $query = StockOrder::where('id', $req->stock_id)->update($web_data);
                if($query){
                    // echo "<pre>";
                    foreach($data as $k => $st){
                        if(!empty($st['id']) && $st['id'] != '0'){
                            //print_r($st);
                            $qu = Stock::where('id', $st['id'])->update($st);
                        }else{
                            //print_r($st);
                            $qu = Stock::create($st);
                        }
                    }

                    // print_r($data);
                    // return $req->input();

                    foreach($old_stock as $old){
                        $stock = StockDetails::where('product_id','=',$old['product_id'])->where('variation_id','=',$old['variation_id'])->where('warehouse','=',$old['warehouse'])->first();
                        if(!empty($stock)){
                            $s['available_stock']   = $stock['available_stock'] - $old['quantity'];
                            if($s['available_stock'] < 0){
                                $s['available_stock'] = 0;
                            }
                            $q = StockDetails::where('product_id',$old['product_id'])->where('variation_id',$old['variation_id'])->where('warehouse',$old['warehouse'])->update($s);
                        }
                    }
                        //print_r($old_stock);
                    //die();
                    foreach($req->products as $k => $pr){
                        $stock_details['product_id'] = $pr;
                        $stock_details['variation_id'] = $req->variations[$k];
                        $stock_details['quantity'] = $req->quantity[$k];
                        $stock_details['warehouse'] = $web_data['warehouse'];
                        $q = StockDetails::update_stock($stock_details);
                    }

                    return back()->with("success", "Stock Added Successfully.");
                }else{
                    return back()->with("error", "Stock cannot be added.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function viewStockDetails($id){
        if(User::is_login()){
            $data = [
                'stock_order'=>StockOrder::get_stock_order_data($id),
                'role' => Roles::where('id', Session::get('role'))->first(),
                'settings' => Settings::web_settings(),
            ];
            $priv = Roles::is_allowed('is_view_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            // echo '<pre>';
            // print_r($data);
            // die();
            if($priv || $data['is_admin']){
                return view('admin.stock.view_stock_details', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function deleteStock($id, $ref_num)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_delete_stock', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));
            if($priv || $is_admin){
                $query = StockOrder::where("id", $id)->delete();
                if($query){
                    $qu = Stock::where("ref_num", $ref_num)->delete();
                    return back()->with("success", "Stock has been deleted.");
                }else{
                    return back()->with("error", "Stock not found.");
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    // public function addStockProduct(Request $req)
    // {
    //     if(User::is_login()){
    //         $priv = Roles::is_allowed('is_add_stock', Session::get('role'));
    //         $is_admin = Roles::is_admin(Session::get('role'));

    //         if($priv || $is_admin){
    //             $product = Product::find($req->product_id);
    //             $variations = Product::get_product_variations($req->product_id, true, $req->variation_id);
    //             if($product){
    //                 //Product::get_product_variations();
    //                 if(!empty($variations)){
    //                     $var_ids = [];
    //                     $vars = explode(',', $req->variation_id);

    //                     foreach ($variations as $k => $v) {
    //                         if(!in_array($v->variation_id, $vars)){
    //                             $var_ids[] = $v->variation_id;
    //                         }
    //                     }
    //                     $vars[] =  $var_ids[0];
    //                     if(!empty($var_ids)){
    //                         $data = "<tr class='product product_".$product->id ."' variation='".implode(',',$vars)."' product='".$product->id ."' var='".$var_ids[0]."' id='product_".$product->id."_".$var_ids[0]."'>";
    //                         $data .= "<td><input type='text' class='form-control' name='product_sup_code[]' value='".$product->prefered_code."'></td>";
    //                         $data .= "<td><input type='hidden' name='products[]' value='".$product->id."'>".$product->product_name ."</td>";
    //                         $data .= "<td>".$product->product_code ."</td>";
    //                         $data .= "<td><select class='form-control variation' name='variations[]' var='".$var_ids[0]."'  product='".$product->id ."' id='variation_".$product->id ."' >";
    //                         foreach ($variations as $k => $v) {
    //                             if(in_array($v->variation_id, $var_ids)){
    //                                 $data .= "<option value='".$v->variation_id."'>".$v->variation_name."</option>";
    //                             }

    //                         }
    //                         $data .= "</select></td>";
    //                         $data .= "<td><input type='number' class='form-control calculate quantity' id='quantity_".$product->id ."_".$var_ids[0]."' name='quantity[]' value='1'></td>";
    //                         $data .= "<td><input type='number' step='0.0001' class='form-control calculate cost' id='cost_".$product->id ."_".$var_ids[0]."' name='cost[]' value='".$variations[0]->cost_price ."'></td>";
    //                         $data .= "<td><span id='product_total_price_".$product->id ."_".$var_ids[0]."'></span></td>";
    //                         $data .= "<td><input type='number' step='0.0001' class='form-control calculate discount' id='discount_".$product->id ."_".$var_ids[0]."' name='discount[]' value='0'></td>";
    //                         $tax = 0.2 * $variations[0]->cost_price;

    //                         $data .= "<td><input type='number' step='0.0001' class='form-control calculate tax' id='tax_".$product->id ."_".$var_ids[0]."' name='tax[]' value='".$tax."'></td>";
    //                         $data .= "<td><input type='hidden' class='sub_total_".$product->id ."_".$var_ids[0]."' name='sub_total[]' value=''> <b><span id='sub_total_".$product->id ."_".$var_ids[0]."'></span></b></td>";
    //                         $data .= "<td><span class='fa fa-trash text-danger delete' product='".$product->id ."' variation='".$var_ids[0]."'></span></td>";
    //                         $data .= "</tr>";
    //                     }
    //                 }else{
    //                     $data = "<tr class='product' product='".$product->id ."' id='product_".$product->id ."_0'>";
    //                     $data .= "<td><span class='fa fa-trash text-danger delete' product='".$product->id ."' variation='0'></span></td>";
    //                     $data .= "<td colspan='7'>No Product variations Kindly Enter some.</td>";
    //                     $data .= "</tr>";
    //                     $data .= "<script src='/assets/js/stock_order.js'></script>";
    //                 }



    //                 return $data;
    //             }else{
    //                 return false;
    //             }
    //         }else{
    //             return back()->with("error", "You are not allowed to access the page.");
    //         }
    //     }else{
    //         return redirect('/admin/login');
    //     }
    // }


    public function addStockProduct(Request $req)
    {
        if(User::is_login()){
            $priv = Roles::is_allowed('is_add_stock', Session::get('role'));
            $is_admin = Roles::is_admin(Session::get('role'));

            if($priv || $is_admin){
                $product   = Product::join('product_variation AS v', 'v.product_id', 'product.id')->where('v.variation_id', $req->variation_id)->first();
                if($product){

                    $data = "<tr class='product product_".$product->id ."' product='".$product->id ."' variation='".$product->variation_id."' id='product_".$product->id."_".$product->variation_id."'>";
                    $data .= "<td><input type='text' class='form-control' name='product_sup_code[]' value='".$product->prefered_code."'></td>";
                    $data .= "<td><input type='hidden' name='products[]' value='".$product->id."'><input type='hidden' name='variations[]' value='".$product->variation_id."'>".$product->variation_name;
                    $data .= "<input type='hidden' name='product_type[]' value='".$product->product_type."'></td>";
                    $data .= "<td>".$product->pos_code ."</td>";
                    $data .= "<td><input type='number' class='form-control calculate quantity' id='quantity_".$product->id ."_".$product->variation_id."' name='quantity[]' value='1'></td>";

                    $data .= "<td>";
                    $data .= "<select class='form-control' id='condition_".$product->id ."_".$product->variation_id."' name='product_condition[]'>";
                    $data .= "<option value='1'>New</option>";
                    $data .= "<option value='2'>Old</option>";
                    $data .= "</select>";
                    $data .= "</td>";

                    $data .= "<td><input type='number' step='0.0001' class='form-control calculate cost' id='cost_".$product->id ."_".$product->variation_id."' name='cost[]' value='".$product->cost_price ."'></td>";
                    $data .= "<td><span id='product_total_price_".$product->id ."_".$product->variation_id."'></span></td>";
                    $data .= "<td><input type='number' step='0.0001' class='form-control calculate discount' id='discount_".$product->id ."_".$product->variation_id."' name='discount[]' value='0'></td>";
                    $tax = 0.2 * $product->cost_price;

                    $data .= "<td><input type='number' step='0.0001' class='form-control calculate tax' id='tax_".$product->id ."_".$product->variation_id."' name='tax[]' value='".$tax."'></td>";
                    $data .= "<td><input type='hidden' class='sub_total_".$product->id ."_".$product->variation_id."' name='sub_total[]' value=''> <b><span id='sub_total_".$product->id ."_".$product->variation_id."'></span></b></td>";
                    $data .= "<td><span class='fa fa-trash text-danger delete' product='".$product->id ."' variation='".$product->variation_id."'></span></td>";
                    $data .= "</tr>";

                    return $data;
                }else{
                    return false;
                }
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }


    public function ajaxDeleteStockFromInvoice(Request $req)
    {
        $old = Stock::where('id', $req->stock_id)->first();
        //dd($old);
        if($old){
            $old_remove = Stock::where('id', $req->stock_id)->delete();
            //if()
            return true;
        }else{
            return false;
        }

    }

    public function amendProductStock(){
        if(User::is_login()){
            $data = [
                'products'=> Product::all(),
                'ref_num' => StockOrder::next_ref_num(),
                'suppliers' => Supplier::all(),
            ];
            $priv = Roles::is_allowed('is_add_stock',Session::get('role'));
            $data['is_admin'] = Roles::is_admin(Session::get('role'));
            $data['warehouses'] = Warehouse::all();

            if($priv || $data['is_admin']){
                return view('admin.stock.amend_product_stock', $data);
            }else{
                return back()->with("error", "You are not allowed to access the page.");
            }
        }else{
            return redirect('/admin/login');
        }
    }

    public function getProductWarehouseStockDetails(Request $req){
        return StockDetails::get_product_warehouse_stock_data($req->variation, $req->warehouse);
    }

    public function amendProductWarehouseStockDetails(Request $req){
        //return $req->input();
        $req->validate([
            'product_id' => 'required',
            'variation_id' => 'required',
            'quantity' => 'required|numeric|min:0',
            'warehouse_id' => 'required|numeric|min:0',
            'variation_name' => 'required',
            'sale_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
        ]);
        $stock_details['product_id'] = $req->product_id;
        $stock_details['variation_id'] = $req->variation_id;
        $stock_details['quantity'] = $req->quantity;
        $stock_details['warehouse'] = $req->warehouse_id;
        $stock_query = StockDetails::update_stock($stock_details);

        $variation['variation_name'] = $req->variation_name;
        $variation['pos_code'] = $req->pos_code;
        $variation['cost_price'] = $req->cost_price;
        $variation['sale_price'] = $req->sale_price;
        $variation_query = Product::update_product_single_variation($req->variation_id, $variation);
        $data = [];
        if($stock_query && $variation_query){
            $data['status'] = 'success';
            $data['msg'] = 'Stock & Variation Updated';
        }elseif($stock_query && !$variation_query){
            $data['status'] = 'success';
            $data['msg'] = "Stock Updated";
        }elseif(!$stock_query && $variation_query){
            $data['status'] = 'warning';
            $data['msg'] = "Variation Updated & Stock couldn't";
        }else{
            $data['status'] = 'error';
            $data['msg'] = "Technical Error";
        }
        return $data;
    }

    public function categoryWiseTotalStock(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();


        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:1',
            ]);
            $data['categories'] = Category::all_categories();
            $data['shop_details'] = Warehouse::get_warehouse_details($req->warehouse);
            foreach($data['categories'] as $c){
                $c['stock_count'] = Stock::get_stock_count_by_category($c->category_id, $req->warehouse);
            }

        }

        return view('admin.inventory.category_wise.category_wise_total', $data);

    }

    public function categoryWiseStock(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['categories'] = Category::all_categories();

        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:0',
                'category' => 'required|numeric|min:1',
            ]);
            if($req->warehouse == '0'){
                $data['all_shops'] = true;
            }else{
                $data['all_shops'] = false;
            }
            $data['cat_details'] = Category::get_category_details($req->category);
            $data['shop_details'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['products'] = Stock::get_stock_products_by_category($req->category, $req->warehouse);

        }

        return view('admin.inventory.category_wise.category_wise_stock_details', $data);

    }

    public function categoryStock(Request $req){
        $data['warehouses'] = Warehouse::getAllWarehouses();
        $data['settings'] = Settings::web_settings();

        if(!empty($req->input())){
            $req->validate([
                'warehouse' => 'required|numeric|min:0',
            ]);
            if($req->warehouse == '0'){
                $data['all_shops'] = true;
            }else{
                $data['all_shops'] = false;
            }

            $data['shop_details'] = Warehouse::get_warehouse_details($req->warehouse);
            $data['products'] = Stock::get_stock_products($req->warehouse);

        }

        return view('admin.inventory.category_wise.category_stock', $data);

    }
}
