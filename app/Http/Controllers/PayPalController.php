<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\ExpressCheckout;
use Srmklive\PayPal\Services\AdaptivePayments;
use App\Models\Settings;
use PayPal;

class PayPalController extends Controller
{
    public static function payment($data)
    {
        return true;
        $provider = PayPal::setProvider('express_checkout');
        $data['return_url'] = route('paypal.payment.success');
        $data['cancel_url'] = route('paypal.payment.cancel');
  
        
        $provider = new ExpressCheckout;
               
        $response = $provider->setExpressCheckout($data);
  
        $response = $provider->setExpressCheckout($data, true);
        // echo "<pre>Paypal";
        // print_r($data);
        // die(); 
        if($response['paypal_link'] == null || empty($response['paypal_link'])){
            return false;
        }else{
            return redirect($response['paypal_link']);
        }
    }
   
    public function cancel()
    {
        dd('Sorry you payment is canceled');
    }
  
    public function success(Request $request)
    {
        $response = $provider->getExpressCheckoutDetails($request->token);
  
        if (in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) {
            //dd('Your payment was successful. You can create success page here.');
            return redirect(route('homepage'))->with("success", "Order placed Successfully");
        }
  
        dd('Something is wrong.');
    }
}
