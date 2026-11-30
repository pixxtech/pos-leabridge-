<?php 
    use App\Models\Product;
    use App\Models\Brand;
    use App\Models\Category;
    use App\Models\StockDetails;
?>
@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Cart')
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
                <li class="active">Cart</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')

@php 
    // if($cart != false){
    //     echo "<pre>";
    //         foreach ($cart as $key => $value) {
    //             print_r($value['image']);
    //         }
        
    //     echo "</pre>";
    // }
    // die();
    $total_discount = 0;
    $subtotal = 0;
    $total_tax = 0;
    $grand_total = 0;
@endphp


<div class="Shopping-cart-area pt-60 pb-60">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if ($cart != false)
                    <form action="{{route('front.checkout')}}" method="POST">
                        @csrf

                        <div class="table-content table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="li-product-remove">remove</th>
                                        <th class="li-product-thumbnail">images</th>
                                        <th class="cart-product-name">Product</th>
                                        <th class="li-product-price">Unit Price</th>
                                        <th class="li-product-quantity">Quantity</th>
                                        <th class="li-product-subtotal">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $id => $pr )
                                        <tr id="product-{{$pr['variation_id']}}">
                                            <td class="li-product-remove"><a href="#" class="del" data_id='{{$pr['variation_id']}}'><i class="fa fa-trash"></i></a></td>
                                            <td class="li-product-thumbnail"><img style="max-width:100px;" src="/storage/{{$pr['image']}}" alt="{{$pr['name']}}"></td>
                                            <td class="li-product-name">
                                                <input type="hidden" name="products_id[]" value="{{$pr['product_id']}}">
                                                <input type="hidden" name="variations_id[]" value="{{$pr['variation_id']}}">
                                                {{$pr['name']}}
                                                <br>
                                                <small>{{$pr['variation_name']}}</small>
                                                <input type="hidden" name="products_name[]" value="{{$pr['name']}}">
                                                <input type="hidden" name="variations_name[]" value="{{$pr['variation_name']}}">
                                            </td>
                                            <td class="li-product-price">
                                                <span class="amount">
                                                    @if($pr['discount_per_unit'] != '0')
                                                        <del class='text-danger'>{{$settings->currency}}{{$pr['price']}}</del>
                                                        <span class="ml-3 discounted_price">{{$settings->currency}}{{$pr['price'] - $pr['discount_per_unit']}}</span>
                                                        <input type="hidden" name="price[]" value="{{$pr['price'] - $pr['discount_per_unit']}}">
                                                    @else
                                                        {{$settings->currency}}{{$pr['price']}}
                                                        <input type="hidden" name="price[]" value="{{$pr['price']}}">
                                                    @endif        
                                                </span>
                                            </td>
                                            <td class="quantity">
                                                <label>Quantity</label>
                                                <div class="cart-plus-minus">
                                                    <input class="cart-plus-minus-box" name="quantity[{{$pr['variation_id']}}]" value="{{$pr['quantity']}}" type="text">
                                                    <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>
                                                    <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal">
                                                <span class="amount">{{$settings->currency}}
                                                    @php
                                                        $total_discount +=  ($pr['discount_per_unit'] * $pr['quantity']);
                                                        //$subtotal += ($pr['price'] * $pr['quantity']) - ($pr['discount_per_unit'] * $pr['quantity']); 
                                                        $subtotal += ($pr['price'] * $pr['quantity']); 
                                                    @endphp
                                                    {{($pr['price'] * $pr['quantity']) - ($pr['discount_per_unit'] * $pr['quantity'])}}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- <div class="row">
                            <div class="col-12">
                                <div class="coupon-all">
                                    <div class="coupon">
                                        <input id="coupon_code" class="input-text" name="coupon_code" value="" placeholder="Coupon code" type="text">
                                        <input class="button" name="apply_coupon" value="Apply coupon" type="submit">
                                    </div>
                                    <div class="coupon2">
                                        <input class="button" name="update_cart" value="Update cart" type="submit">
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-md-5 ml-auto">
                                <div class="cart-page-total">
                                    <h2>Cart total</h2>
                                    <ul>
                                        @if ($tax != '0')
                                            @php
                                                foreach ($tax as $t) {
                                                    //$total_tax += ($subtotal * $t->tax_percent / 100);
                                                    $total_tax += $subtotal - $total_discount - ((($subtotal - $total_discount) / (100 + $t->tax_percent) * 100));
                                                    // echo '<li>VAT <span>'.$settings->currency.'<span class="total_tax">'.number_format(($subtotal * $t->tax_percent / 100), 2).'</span></span></li>';
                                                    //echo '<input type="hidden" name="total_tax" value="'.number_format(($subtotal * $t->tax_percent / 100), 2).'">';
                                                }
                                            @endphp
                                        @endif

                                        {{-- <li>Subtotal <span>{{$settings->currency}}<span class="subtotal">{{number_format(($subtotal - $total_tax), 2)}}</span> </span> --}}
                                        <li>Subtotal <span>{{$settings->currency}}<span class="subtotal">{{number_format(($subtotal), 2)}}</span> </span>
                                            
                                        </li>
                                        <li>Discount <span>{{$settings->currency}}<span class="total_discount">{{number_format($total_discount, 2)}}</span> </span>
                                            {{-- <input type="hidden" name="discount" value="{{number_format($total_discount, 2)}}"> --}}
                                        </li>
                                        <li>Ex Value <span>{{$settings->currency}}<span class="total_tax">{{number_format((($subtotal - $total_discount) / 120) * 100, 2)}}</span></span>
                                            {{-- <input type="hidden" name="total_tax" value="0"> --}}
                                        </li>
                                        @if ($tax != '0')
                                        @php
    //                                            foreach ($tax as $t) {
      //                                          $total_tax += ($subtotal * $t->tax_percent / 100);
                                                //echo '<li>VAT <span>'.$settings->currency.'<span class="total_tax">'.number_format(($subtotal * $t->tax_percent / 100), 2).'</span></span></li>';
                                                echo '<li>VAT <span>'.$settings->currency.'<span class="total_tax">'.$total_tax.'</span></span></li>';
                                                //echo '<input type="hidden" name="total_tax" value="'.number_format(($subtotal * $t->tax_percent / 100), 2).'">';
        //}
                                        @endphp    
                                        @else
                                        <li>VAT <span>{{$settings->currency}}<span class="total_tax">0.00</span></span>
                                            {{-- <input type="hidden" name="total_tax" value="0"> --}}
                                        </li>
                                        @endif
                                        
                                        
                                        {{-- <li>Total <span>{{$settings->currency}}<span class="total">{{number_format($subtotal + $total_tax, 2)}}</span></span></li> --}}
                                        <li>Total <span>{{$settings->currency}}<span class="total">{{number_format($subtotal - $total_discount, 2)}}</span></span></li>
                                    </ul>
                                    <button>Proceed to checkout</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning">No Product was selected</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}