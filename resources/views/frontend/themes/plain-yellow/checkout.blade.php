<?php 
    use App\Models\Product;
    use App\Models\Brand;
    use App\Models\Category;
    use App\Models\StockDetails;
?>
@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Checkout')
@section('page-description', $settings->meta_description)
@section('page-keywords', $settings->meta_keywords)
@section('page-author', $settings->web_name)
{{-- Meta Details --}}
@section('header-class', 'mb-0')


@section('breadcrumbs')
<div class="breadcrumb-area">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <ul>
                <li class="archive_type"><a href="#">Home</a></li>
                <li class="active">Checkout</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')

<div class="checkout-area pt-60 pb-30">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <form action="#">
                    <div class="checkbox-form">
                        <h3>Billing Details</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Name: </strong>&ensp;<span>{{$customer->customer_name}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Email: </strong>&ensp;<span>{{$customer->customer_email}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Address: </strong>&ensp;<span>{{$customer->customer_address}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Postal Address: </strong>&ensp;<span>{{$customer->customer_postal_address}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Postal Code: </strong>&ensp;<span>{{$customer->customer_postcode}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>Country: </strong>&ensp;<span>{{$customer->country}}</span></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label><strong>State/Province: </strong>&ensp;<span>{{$customer->state}}</span></label>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="different-address">
                            <div class="ship-different-title">
                                <h3>
                                    <label>Ship to a different address?</label>
                                    <input id="ship-box" type="checkbox">
                                </h3>
                            </div>
                            <div id="ship-box-info" class="row">
                                <div class="col-md-12">
                                    <div class="country-select clearfix">
                                        <label>Country <span class="required">*</span></label>
                                        <select class="nice-select wide">
                                          <option data-display="Bangladesh">Bangladesh</option>
                                          <option value="uk">London</option>
                                          <option value="rou">Romania</option>
                                          <option value="fr">French</option>
                                          <option value="de">Germany</option>
                                          <option value="aus">Australia</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>First Name <span class="required">*</span></label>
                                        <input placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Last Name <span class="required">*</span></label>
                                        <input placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Company Name</label>
                                        <input placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Address <span class="required">*</span></label>
                                        <input placeholder="Street address" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <input placeholder="Apartment, suite, unit etc. (optional)" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Town / City <span class="required">*</span></label>
                                        <input type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>State / County <span class="required">*</span></label>
                                        <input placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Postcode / Zip <span class="required">*</span></label>
                                        <input placeholder="" type="text">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Email Address <span class="required">*</span></label>
                                        <input placeholder="" type="email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkout-form-list">
                                        <label>Phone  <span class="required">*</span></label>
                                        <input type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="order-notes">
                                <div class="checkout-form-list">
                                    <label>Order Notes</label>
                                    <textarea id="checkout-mess" cols="30" rows="10" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </form>
            </div>
            <div class="col-lg-6 col-12">
                @if (!empty($items))
                <form action="{{route('front.checkout.pay')}}" method="post">
                    @csrf
                <div class="your-order">
                    <h3>Your order</h3>
                    <div class="your-order-table table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="cart-product-name">Product</th>
                                    <th class="cart-product-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $cart_total = 0;
                                    $total_tax = 0;
                                    //$discount = 0;
                                @endphp
                                
                                @foreach ($items as $p)
                                @php
                                    $cart_total += $p['actual_total'];
                                @endphp
                                    <tr class="cart_item">
                                        <td class="cart-product-name">
                                            <input type="hidden" name="product_id[]" value="{{$p['product_id']}}">    
                                            <input type="hidden" name="variation_id[]" value="{{$p['variation_id']}}">    
                                            <input type="hidden" name="quantity[{{$p['variation_id']}}]" value="{{$p['qty']}}">
                                            {{$p['name']}}<strong class="product-quantity"> × {{$p['qty']}}</strong>
                                        
                                        </td>
                                        <td class="cart-product-total"><span class="amount">{{$settings->currency.$p['actual_total']}}</span></td>    
                                    </tr>  
                                @endforeach    
                            </tbody>
                            <tfoot>
                                <tr class="cart-subtotal">
                                    <th>Discount</th>
                                    <td><span class="amount">{{$settings->currency.$total_discount}}</span></td>
                                </tr>
                                {{-- <tr class="cart-subtotal">
                                    <th>Cart Subtotal</th>
                                    <td><span class="amount">{{$settings->currency.($cart_total - $total_discount)}}</span></td>
                                </tr> --}}
                                @if ($tax != '0')
                                    
                                    @foreach ($tax as $t)
                                        @php
                                            //$total_tax += ($cart_total * $t->tax_percent / 100);    
                                            $total_tax += $cart_total - $total_discount - ((($cart_total - $total_discount) / (100 + $t->tax_percent) * 100));
                                        @endphp     
                                    @endforeach
                                    <tr class="cart-subtotal">
                                        <th>VAT (inc.)</th>
                                        <td>
                                            <span class="amount">{{$settings->currency}}{{number_format($total_tax, 2)}}</span>
                                        </td>
                                    </tr>
                                    
                                @endif
                                <tr class="order-total">
                                    <th>Order Total</th>
                                    <td><strong><span class="amount">{{$settings->currency}}{{number_format($cart_total - $total_discount, 2)}}</span></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="payment-method">
                        <div class="country-select clearfix">
                            <label>Select Payement Method <span class="required">*</span></label>
                            <select class="nice-select wide" name="payment_method" id="payment_method">                          
                                <option value="0">Select</option>
                                @foreach ($payment_methods as $pm)
                                    @if ($pm->status)
                                        <option value="{{$pm->id}}">{{$pm->method_title}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        @foreach ($payment_methods as $pm)
                            @if ($pm->status)
                                <div class="method-description mb-2 method-{{$pm->id}}" style="display:none;">
                                    <h4>{{$pm->method_title}}</h4>
                                    {{$pm->method_description}}
                                </div>
                            @endif
                        @endforeach
                        
                                <div>
                                    <button class="btn btn-proceed form-control">Proceed</button>
                                </div>
                        
                        {{-- <div class="payment-accordion">
                            <div id="accordion">
                              <div class="card">
                                <div class="card-header" id="#payment-1">
                                  <h5 class="panel-title">
                                    <a class="" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Direct Bank Transfer.
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseOne" class="collapse show" data-parent="#accordion">
                                  <div class="card-body">
                                    <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                  </div>
                                </div>
                              </div>
                              <div class="card">
                                <div class="card-header" id="#payment-2">
                                  <h5 class="panel-title">
                                    <a class="collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      Cheque Payment
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" data-parent="#accordion">
                                  <div class="card-body">
                                    <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                  </div>
                                </div>
                              </div>
                              <div class="card">
                                <div class="card-header" id="#payment-3">
                                  <h5 class="panel-title">
                                    <a class="collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      PayPal
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseThree" class="collapse" data-parent="#accordion">
                                  <div class="card-body">
                                    <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="order-button-payment">
                                <input value="Place order" type="submit">
                            </div>
                        </div> --}}
                    </div>
                </div>
            </form>
                @endif
            </div>
        </div>
    </div>
</div>
<style>
    .hidden{
        display:none;
    }
</style>
@endsection
{{-- Main Content --}}


@section('extra-scripts')
    

    <script>
        $('#payment_method').change(function(){
            var id = $('#payment_method').val();
            $('.method-description').hide();
            $('.method-'+id).show();
        })
    </script>
@endsection