<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Discounts;
use App\Models\Tax;
use App\Models\Blog;
use App\Models\Service;
use App\Models\PaymentGateways;
use App\Models\OnlineOrders;
use App\Models\OnlineOrderProducts;
use App\Models\Pages;
use App\Models\WarehouseTimings;
use App\Http\Controllers\PayPalController;
use Illuminate\Support\Facades\DB;
use App\Models\States;
use Carbon\Carbon;
use Session;
use Storage;

class themeController extends Controller
{
    public function index(){
        return redirect(route('admin.login'));
        if(Customer::is_login()){
            $cache_data = cache()->remember("home_page_".session('customer_id'), Carbon::now()->addDays(1), function(){
                $data['is_customer_login'] = 1;
                $data['customer'] = Customer::find(session('customer_id'));
                $data['settings'] = Settings::web_settings();
                $data['slides'] = DB::table('front_slider')->where('warehouse_id', Settings::active_warehouse())->get()->toArray();
                $cache_data = view('frontend.themes.'.$data['settings']->active_theme.'.homepage', $data)->render();
                return $cache_data;
            });
            return $cache_data;
        }else{
            $cache_data = cache()->remember("home_page", Carbon::now()->addDays(1), function(){
                $data['settings'] = Settings::web_settings();
                $data['slides'] = DB::table('front_slider')->where('warehouse_id', Settings::active_warehouse())->get()->toArray();
                $cache_data = view('frontend.themes.'.$data['settings']->active_theme.'.homepage', $data)->render();
                return $cache_data;
            });
            return $cache_data;
        }
        
    }

    public function loginPage(){
        //die(Session::get('is_customer_login'));
        if(Customer::is_login()){
            return redirect('/');
        }else{
            $data['settings'] = Settings::web_settings();
            return view('frontend.themes.'.$data['settings']->active_theme.'.login', $data);
        }    
    }

    public function registerPage(){
        if(!Customer::is_login()){
            $data['settings'] = Settings::web_settings();
            return view('frontend.themes.'.$data['settings']->active_theme.'.register', $data);
        }else{
            return redirect('/');
        }
    }

    public function category($slug){
        $data['settings'] = Settings::web_settings();
        $data['products'] = Product::get_products_from_category_slug($slug);
        $data['archive'] = Product::get_archive_details_from_slug($slug, 'category');
        $data['archive_type'] = 'category';
        return view('frontend.themes.'.$data['settings']->active_theme.'.archive', $data);
    }
    
    public function brand($slug){
        $data['settings'] = Settings::web_settings();
        $data['products'] = Product::get_products_from_brand_slug($slug);
        $data['archive'] = Product::get_archive_details_from_slug($slug, 'brand');
        $data['archive_type'] = 'brand';

        // echo "<pre>";
        // print_r($data['products'][0]['variations']); 
        // die();
        return view('frontend.themes.'.$data['settings']->active_theme.'.archive', $data);
    }

    public function search(Request $req){
        $data['settings'] = Settings::web_settings();
        $data['products'] = Product::web_all_products_by_search($req->term);
        // echo "<pre>";
        // print_r($data['products']);
        // die();
        $data['term'] = $req->term;
        return view('frontend.themes.'.$data['settings']->active_theme.'.search', $data);
    }

    public function aboutusPage(){
        $data['settings'] = Settings::web_settings();
        return view('frontend.themes.'.$data['settings']->active_theme.'.aboutus', $data);
    }

    public function contactusPage(){
        $data['settings'] = Settings::web_settings();
        $data['timings'] = WarehouseTimings::where('warehouse_id', Settings::active_warehouse())->first();
        return view('frontend.themes.'.$data['settings']->active_theme.'.contactus', $data);
    }

    public function shopPage(){
        
        $data['settings'] = Settings::web_settings();
        $data['products'] = Product::web_all_products(20);
        return view('frontend.themes.'.$data['settings']->active_theme.'.shop', $data);
    }

    public function productPage($brand_slug, $product_slug){        
        $data['settings'] = Settings::web_settings();
        $data['data'] = Product::get_product_details_by_slug($product_slug);
        if(empty($data['data']['product'])){
            return redirect(route('homepage'))->with('error', 'Product Not Found');
        }
        // echo "<pre>";
        // print_r($data['data']);
        // return ;
        return view('frontend.themes.'.$data['settings']->active_theme.'.product', $data);
    }

    public function servicePage(){
        $data['settings'] = Settings::web_settings();
        $data['services'] = Service::all_services(10);
        return view('frontend.themes.'.$data['settings']->active_theme.'.services', $data);
    }
    
    public function serviceDetailsPage($slug){
        $data['settings'] = Settings::web_settings();
        $data['service'] = Service::get_service_details_by_slug($slug);
        if(!empty($data['service'])){
            return view('frontend.themes.'.$data['settings']->active_theme.'.service-details', $data);
        }else{
            return redirect('/');
        }
        
    }

    public function BookService(){
        if(Customer::is_login()){
            $data['settings'] = Settings::web_settings();
            $data['services'] = Service::all_services(10,true);
            
            return view('frontend.themes.'.$data['settings']->active_theme.'.book-a-service', $data);
            
        }else{
            return redirect(route('front.login'))->with('error', 'You need to login before booking a service.');
        }
        
    }
    
    public function blogPage(){
        $data['settings'] = Settings::web_settings();
        $data['posts'] = Blog::all_posts(10);
        return view('frontend.themes.'.$data['settings']->active_theme.'.blog', $data);
    }

    public function postPage($slug){
        $data['settings'] = Settings::web_settings();
        $data['post'] = Blog::where('slug',$slug)->first();
        if(!empty($data['post'])){
            return view('frontend.themes.'.$data['settings']->active_theme.'.post', $data);
        }else{
            return redirect('/');
        }
    }

    public function pagePage($slug){
        $data['settings'] = Settings::web_settings();
        $data['page'] = Pages::where('slug',$slug)->first();
        if(!empty($data['page'])){

            if($data['page']->is_custom){
                $exist = Storage::disk('local')->has('page/'.$data['page']->id);
                if(!$exist){
                    return redirect('/');
                }

                $data['custom_content'] = Storage::disk('local')->get('page/'.$data['page']->id);
            }

            return view('frontend.themes.'.$data['settings']->active_theme.'.page', $data);
        }else{
            return redirect('/');
        }
    }

    public function cartPage(){
        $data['settings'] = Settings::web_settings();
        if(!empty(Session::get('product_cart')) && Session::get('product_cart') != ''){
            $product_quantity  = array_count_values(explode(',', Session::get('product_cart')));
            $p = Product::get_cart_product_details(explode(',', Session::get('product_cart')));

            

            if($p != false){
                foreach($p as $pr){
                    $data['cart'][$pr->variation_id]['product_id'] = $pr->p_id;
                    $data['cart'][$pr->variation_id]['variation_id'] = $pr->variation_id;
                    $data['cart'][$pr->variation_id]['name'] = $pr->product_name;
                    $data['cart'][$pr->variation_id]['variation_name'] = $pr->variation_name;
                    $data['cart'][$pr->variation_id]['image'] = $pr->product_image;
                    $data['cart'][$pr->variation_id]['price'] = $pr->sale_price;
                    $data['cart'][$pr->variation_id]['quantity'] = $product_quantity[$pr->variation_id];
                    $discounts = Discounts::get_cart_discounts($pr->p_id);
                    
                    if($discounts != false){
                        $data['cart'][$pr->variation_id]['discount'] = $discounts;
                        $discount = 0;
                        foreach ($discounts as $k => $d ){
                            if($d->product_id == $pr->p_id){
                                if($d->discount_type == 'Percentage'){
                                    $discount = $discount + ($pr->sale_price * $d->discount_amount / 100);
                                }elseif($d->discount_type == 'Fix'){
                                    $discount = $discount + $d->discount_amount;
                                }
                            }
                        }
                        $data['cart'][$pr->variation_id]['discount_per_unit'] = $discount;
                    }else{
                        $data['cart'][$pr->variation_id]['discount_per_unit'] = 0;
                    }
                    

                    $tax = Tax::get_product_tax();
                    if($tax != false){
                        $data['tax'] = $tax;
                    }else{
                        $data['tax'] = 0;
                    }

                }
                     
            }else{
                $data['cart']  = false;
            }
        }else{
            $data['cart']  = false;
        }
        // echo "<pre>";
        // print_r($data['cart']); 
        // die();
        return view('frontend.themes.'.$data['settings']->active_theme.'.cart', $data);
    }

    public function checkoutPage(){
        if(Customer::is_login()){
            $data['settings'] = Settings::web_settings();
            if(!empty(Session::get('product_cart')) && Session::get('product_cart') != ''){
                $product_quantity  = array_count_values(explode(',', Session::get('product_cart')));
                $p = Product::get_cart_product_details(explode(',', Session::get('product_cart')));
                
               


                if($p != false){
                    foreach($p as $pr){
                        $data['items'][$pr->variation_id] = [
                            'product_id'    => $pr->p_id,
                            'variation_id'    => $pr->variation_id,
                            'name'  => $pr->product_name,
                            'variation_name'  => $pr->variation_name,
                            'desc'  => '',
                            'qty'   => $product_quantity[$pr->variation_id],
                          ];

                        $discounts = Discounts::get_cart_discounts($pr->p_id);
                        $discount = 0;
                        if($discounts != false){
                            foreach ($discounts as $k => $d ){
                                if($d->product_id == $pr->p_id){
                                    if($d->discount_type == 'Percentage'){
                                        $discount = $discount + ($pr->sale_price * $d->discount_amount / 100) * $product_quantity[$pr->variation_id];
                                    }elseif($d->discount_type == 'Fix'){
                                        $discount = $discount + $d->discount_amount * $product_quantity[$pr->variation_id];
                                    }
                                }
                            }
                            $data['items'][$pr->variation_id]['price'] = ($pr->sale_price - $discount);
                            $data['items'][$pr->variation_id]['total'] = $product_quantity[$pr->variation_id] * ($pr->sale_price - $discount);

                        }else{
                            $data['items'][$pr->variation_id]['price'] = ($pr->sale_price);
                            $data['items'][$pr->variation_id]['total'] = $product_quantity[$pr->variation_id] * ($pr->sale_price);
                        }
                        $data['items'][$pr->variation_id]['sale_price'] = $pr->sale_price;
                        $data['items'][$pr->variation_id]['actual_total'] = $pr->sale_price * $product_quantity[$pr->variation_id];

                        $tax = Tax::get_product_tax();
                        if($tax != false){
                            $data['tax'] = $tax;
                        }else{
                            $data['tax'] = 0;
                        }
                    }
                    $data['total_discount'] = $discount;
                }else{
                    $data['items']  = false;
                }
            }else{
                $data['items']  = false;
            }
            $data['customer'] = Customer::customer_details_by_id(Session::get('customer_id'));
            $data['payment_methods'] = PaymentGateways::all();
            return view('frontend.themes.'.$data['settings']->active_theme.'.checkout', $data);
        }else{
            return redirect(route('front.login'))->with('error', 'You need to login before checking out.');
        }
    }


    public function checkout(Request $req){
        // echo "<pre>";
        // print_r($req->input());
        // die();
        if(Customer::is_login()){
            $data = [];
            if(!empty($req->variations_id)){
                $product_quantity  = $req->quantity;
                $p = Product::get_cart_product_details($req->variations_id);

                foreach($p as $k => $pr){
                    $data['items'][$pr->variation_id] = [
                        'product_id'    => $pr->p_id,
                        'variation_id'    => $pr->variation_id, 
                        'name'  => $pr->product_name,
                        'variation_name'  => $pr->variation_name,
                        'desc'  => '',
                        'qty'   => $product_quantity[$pr->variation_id],
                      ];

                    $discounts = Discounts::get_cart_discounts($pr->p_id);
                    $discount = 0;
                    if($discounts != false){
                        foreach ($discounts as $k => $d ){
                            if($d->product_id == $pr->p_id){
                                if($d->discount_type == 'Percentage'){
                                    $discount = $discount + ($pr->sale_price * $d->discount_amount / 100) * $product_quantity[$pr->variation_id];
                                }elseif($d->discount_type == 'Fix'){
                                    $discount = $discount + $d->discount_amount * $product_quantity[$pr->variation_id];
                                }
                            }
                        }
                        $data['items'][$pr->variation_id]['price'] = ($pr->sale_price - $discount);
                        $data['items'][$pr->variation_id]['total'] = $product_quantity[$pr->variation_id] * ($pr->sale_price - $discount);

                    }else{
                        $data['items'][$pr->variation_id]['price'] = ($pr->sale_price);
                        $data['items'][$pr->variation_id]['total'] = $product_quantity[$pr->variation_id] * ($pr->sale_price);
                    }
                    $data['items'][$pr->variation_id]['sale_price'] = $pr->sale_price;
                    $data['items'][$pr->variation_id]['actual_total'] = $pr->sale_price * $product_quantity[$pr->variation_id];




                    $tax = Tax::get_product_tax();
                    if($tax != false){
                        $data['tax'] = $tax;
                    }else{
                        $data['tax'] = 0;
                    }
                }
                $data['total_discount'] = $discount;
            }
            $data['settings'] = Settings::web_settings();
            $data['customer'] = Customer::customer_details_by_id(Session::get('customer_id'));
            $data['payment_methods'] = PaymentGateways::all();
            return view('frontend.themes.'.$data['settings']->active_theme.'.checkout', $data);

        }else{
            return redirect(route('front.login'))->with('error', 'You need to login before checking out.');
        }
    }

    public function checkoutPay(Request $req){
        if(Customer::is_login()){ 
            $req->validate([
                'payment_method'   => 'required|min:1',
            ]);
            $product_quantity  = $req->quantity;
            $order['invoice_no']     = OnlineOrders::get_invoice_no();
            $order['customer_id']    = Session::get('customer_id');
            $order['warehouse']      = Settings::active_warehouse();
            $order['total_amount']   = 0;
            $order['total_discount'] = 0;
            $order['total_tax']      = 0;
            $order['payment_method'] = $req->payment_method;
            $p = Product::get_cart_product_details($req->variation_id);
            $tax = Tax::get_product_tax();
            if($p != false){
                foreach($p as $n => $pr){
                    $discounts = Discounts::get_cart_discounts($pr->p_id);
                    if($discounts != false){
                        $discount = 0;
                        foreach ($discounts as $k => $d ){
                            if($d->product_id == $pr->p_id){
                                if($d->discount_type == 'Percentage'){
                                    $discount = $discount + ($pr->sale_price * $d->discount_amount / 100);
                                }elseif($d->discount_type == 'Fix'){
                                    $discount = $discount + $d->discount_amount;
                                }
                            }
                        }
                        $order_data[$n]['product_discount'] = $discount;
                        $order['total_discount'] += $discount * $product_quantity[$pr->variation_id];
                        $order_data[$n]['product_total'] = ($product_quantity[$pr->variation_id] * $pr->sale_price)-($discount * $product_quantity[$pr->variation_id]);
                    }else{
                        $order_data[$n]['product_discount'] = 0;
                        $order_data[$n]['product_total'] = ($product_quantity[$pr->variation_id] * $pr->sale_price);
                    }
                    $order_data[$n]['product_id'] = $pr->p_id;
                    $order_data[$n]['variation_id'] = $pr->variation_id;
                    $order_data[$n]['product_price'] = $pr->sale_price;
                    $order_data[$n]['product_quantity'] = $product_quantity[$pr->variation_id];
                    $order_data[$n]['product_tax'] = 0;
                    if($tax != false){
                        foreach ($tax as $t) {
                            //$order_data[$n]['product_tax'] += ($order_data[$n]['product_total'] * $t->tax_percent / 100);
                            $order_data[$n]['product_tax'] += $order_data[$n]['product_total'] - ((($order_data[$n]['product_total']) / (100 + $t->tax_percent) * 100));
                        }   
                    }
                    
                    $order['total_amount'] += $order_data[$n]['product_total'];
                    $order['total_tax'] += $order_data[$n]['product_tax'];
                    
                    
                    //Paypal Details
                    if($req->payment_method == "2"){
                        $paypal['items'][$pr->variation_id] = [
                                'name' => $pr->product_name . ' - ' . $pr->variation_name,
                                'price' => ($pr->sale_price - $order_data[$n]['product_discount']),
                                'desc'  => '',
                                'qty' => $product_quantity[$pr->variation_id],
                        ];
                    }
                }

                // echo "<pre>Paypal";
                // print_r($paypal);
                // print_r($order_data);
                // die(); 


                $order_query = OnlineOrders::create($order);
                if($order_query){
                    $latest_id = OnlineOrders::get_order_no();
                    foreach($order_data as $k => $prs){
                        $order_data[$k]['order_id'] = $latest_id;
                    }
                    
                    $order_data_query = OnlineOrderProducts::insert($order_data);
                    if($order_data_query){
                        if($req->payment_method == "2"){
                            $paypal['invoice_id'] = $order['invoice_no'];
                            $paypal['invoice_description'] = "This order is placed via PayPal. Invoice # ".$order['invoice_no'];
                            $paypal['total'] = $order['total_amount'];
                            PayPalController::payment($paypal);
                        }
                        Session::pull('product_cart');
                        return redirect(route('homepage'))->with("success", "Order placed Successfully");
                    }else{
                        OnlineOrders::where('id', $latest_id)->delete();
                        return redirect(route('front.cart'))->with("error", "Order cannot be placed please try again.");
                    }
                }
                
                // if($order_query){
                //     $order_data_query;
                // }

                
                // echo "<pre>";
                // print_r($paypal);
                // die();
                
            }else{
                //$data  = false;
            }

            return view('frontend.themes.'.$data['settings']->active_theme.'.cart', $data);
        }
    }

    public function profilePage(){
        if(Customer::is_login()){
            $data['settings'] = Settings::web_settings();
            $data['customer'] = Customer::where('id', Session::get('customer_id'))->first();
            $data['orders'] = OnlineOrders::select(['online_orders.*','online_orders.id AS order_id','pm.*' ])->where('customer_id', Session::get('customer_id'))->join('payment_methods AS pm', 'pm.id', 'online_orders.payment_method' )->get()->toArray();

            // echo "<pre>";
            // print_r($data['customer']);
            // die();

            return view('frontend.themes.'.$data['settings']->active_theme.'.profile', $data);
        }else{
            return redirect('/');
        }
    }

    public function addToCart($id){
        //return $id;
        $product = Product::get_product_details_by_variation_id($id);
        
        if($product != false){
            if(!empty(Session::get('product_cart')) && Session::get('product_cart') != ''){
                $cart_items = Session::get('product_cart').",".$id;
                Session::put('product_cart' , $cart_items);
            }else{
                Session::put([
                    'product_cart' => $id,
                ]);
            }
            return $product;
        }else{
            return false;
        }
        
    }

    public function singleToCart($id, $quan){
        $product = Product::get_product_details_by_variation_id($id);        
        if($product != false){
            if(!empty(Session::get('product_cart')) && Session::get('product_cart') != ''){
                $cart_items = Session::get('product_cart');
                for ($i=0; $i < $quan; $i++) { 
                    $cart_items .= ",".$id;
                }
                Session::put('product_cart' , $cart_items);
            }else{
                for ($i=0; $i < $quan; $i++) { 
                    $cart_items[] = $id;
                }
                Session::put([
                    'product_cart' => implode(',',$cart_items),
                ]);
            }
            return $product;
        }else{
            return false;
        }
        
    }
    public function removeFromCart($id){
        //$product = Product::get_product_details_by_variation_id($id);
        if(!empty(Session::get('product_cart')) && Session::get('product_cart') != ''){
            $cart_items = explode(',',Session::get('product_cart'));
            $new_array = array_values(array_diff($cart_items,[$id]));
            var_dump($cart_items);
            Session::put('product_cart' , implode(',',$new_array));
            return true;
        }else{
            return false;
        }
    }

    public function getStateId(Request $req){
        $state = States::where('name', 'like', $req->state)->first();
        if(empty($state)){
            $state = States::where('name', 'like', $req->state2)->first();
        }
        return $state->id; 
        
    }

}
