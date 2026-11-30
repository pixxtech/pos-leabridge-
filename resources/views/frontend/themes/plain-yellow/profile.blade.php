<?php
    use App\Models\Country;
?>
@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'My Account')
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
                <li><a href="{{route('homepage')}}">Home</a></li>
                <li class="active">My Account</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')
<div class="page-section mb-60 mt-60">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if($errors->any())   
                    <div class="alert alert-danger">
                        @foreach ( $errors->all() as $i )
                            <li> {{$i}}</li>
                        @endforeach    
                    </div>
                @endif
                @if(session()->has('error'))   
                    <div class="alert alert-danger">
                        {{session('error')}}
                    </div>
                @endif
                @if(session()->has('success'))   
                    <div class="alert alert-success">
                        {{session('success')}}
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Personal Profile | <small><a href="#">Edit</a></small>
                        </h5>
                        <div class="card-text">
                            <p><strong>Name: </strong> {{$customer->customer_name}}</p>
                            <p><strong>Phone: </strong> 
                                @php
                                    $str_length = strlen($customer->customer_phone);
                                    echo substr($customer->customer_phone, 0, 0).str_repeat('*', $str_length - 2).substr($customer->customer_phone, $str_length - 4, );
                                @endphp
                            </p>
                            <p><strong>Email: </strong> 
                            @php
                                $mail_part = explode("@", $customer->customer_email);
                                $mail_part[0] = $mail_part[0][0].str_repeat("*", strlen($mail_part[0]) - 1);
                                echo implode("@", $mail_part);
                            @endphp
                            <p><strong>Address: </strong>{{$customer->customer_address}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Recent Orders
                        </h5>
                        <div class="card-text">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Date</th>
                                        <th>Total Amount</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $o)
                                        <tr>
                                            <td>{{$o['invoice_no']}}</td>
                                            <td>{{date('d-m-Y', strtotime($o['invoice_no']))}}</td>
                                            <td>{{$settings->currency}}{{$o['total_amount']}}</td>
                                            <td>{{$o['method_title']}}</td>
                                            <td>{{$o['order_status']}}</td>
                                        </tr>    
                                    @endforeach
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
{{-- Main Content --}}

@section('extra-scripts')

{{-- ?<script defer src="https://cdn.getaddress.io/scripts/jquery.getAddress-4.0.0.min.js"></script> --}}
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&libraries=places"></script>

<script>
$("#customer_postal_address").keyup(function(){
    
    let address1Field = document.querySelector("#customer_postal_address");

    let autocomplete = new google.maps.places.Autocomplete(address1Field, {
        componentRestrictions: { country: ["uk"] },
        fields: ["address_components", "geometry"],
        types: ["address"],
    });
})
</script>




@endsection 