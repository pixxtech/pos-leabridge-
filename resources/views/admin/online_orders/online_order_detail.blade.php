@extends('admin.app')
@section('title', 'Order Detail')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Order Detail</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Order Detail</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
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

                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body" id="printable">
                                <div class="invoice-title">
                                    <h4 class="float-end font-size-16">Invoice #{{$order['invoice_no']}}
                                        @if ($order['order_status'] == 'Pending')
                                        <span class="badge bg-danger font-size-12 ms-2">{{$order['order_status']}}</span>
                                        @elseif ($order['order_status'] == 'Completed')
                                        <span class="badge bg-success font-size-12 ms-2">{{$order['order_status']}}</span>
                                        @elseif ($order['order_status'] == 'Draft')
                                        <span class="badge bg-dark font-size-12 ms-2">{{$order['order_status']}}</span>
                                        @else
                                        <span class="badge bg-light font-size-12 ms-2">{{$order['order_status']}}</span>
                                        @endif
                                    </h4>
                                    <div class="mb-4">
                                        @if (!empty($settings->frontend_logo))
                                            <img loading="lazy" src="/storage/{{$settings->frontend_logo}}" alt="logo"  height="70">    
                                        @else
                                            <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/menu/logo/1.jpg')}}" alt="logo"  height="70">
                                        @endif

                                        {{-- <img src="assets/images/logo-dark.png"  height="20"/> --}}
                                    </div>
                                    <div class="text-muted">
                                        <p class="mb-1"><i class="fa fa-address-card me-1"></i> {{$settings->web_address}}</p>
                                        <p class="mb-1"><i class="fa fa-envelope me-1"></i> {{$settings->admin_mail}}</p>
                                        <p><i class="fa fa-phone me-1"></i> {{$settings->admin_phone}}</p>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="row customer-details">
                                    <div class="col-sm-6">
                                        <div class="text-muted">
                                            <h5 class="font-size-16 mb-3">Billed To:</h5>
                                            <h5 class="font-size-15 mb-2">{{$order['customer_name']}}</h5>
                                            <p class="mb-1">{{$order['customer_name']}}</p>
                                            <p class="mb-1">{{$order['customer_address']}}</p>
                                            <p>{{$order['customer_phone']}}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-muted text-sm-end">
                                            <div>
                                                <h5 class="font-size-16 mb-1">Invoice No:</h5>
                                                <p>#{{$order['invoice_no']}}</p>
                                            </div>
                                            <div class="mt-4">
                                                <h5 class="font-size-16 mb-1">Invoice Date:</h5>
                                                <p>{{date('d M, Y', strtotime($order['created_at']))}}</p>
                                            </div>
                                            <div class="mt-4">
                                                <h5 class="font-size-16 mb-1">Order No:</h5>
                                                <p>#{{$order['order_id']}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="py-2">
                                    <h5 class="font-size-15">Order summary</h5>

                                    <div class="table-responsive">
                                        <table class="table table-nowrap table-centered mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 70px;">No.</th>
                                                    <th>Item</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th class="text-end" style="width: 120px;">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sub_total = 0;
                                                    $total_discount = 0;
                                                    $total_tax = 0;
                                                    //$grand_total = 0;
                                                @endphp
                                                @foreach ($order['order_products'] as $op)
                                                <tr>
                                                    <th scope="row">{{$loop->index + 1}}</th>
                                                    <td>
                                                        <h5 class="font-size-15 mb-1">{{$op['product_name']}} - ({{$op['variation_name']}})</h5>
                                                        <ul class="list-inline mb-0">
                                                            <li class="list-inline-item"><strong>Weight :</strong> <span class="fw-medium">{{$op['product_weight']}}</span></li>
                                                            <li class="list-inline-item"><strong>Color :</strong> <span class="fw-medium">{{$op['colour']}}</span></li>
                                                        </ul>
                                                        <ul class="list-inline mb-0">
                                                            <li class="list-inline-item"><strong>Wheel Size :</strong> <span class="fw-medium">{{$op['wheel_size']}}</span></li>
                                                            <li class="list-inline-item"><strong>Frame Size :</strong> <span class="fw-medium">{{$op['frame_size']}}</span></li>
                                                        </ul>
                                                    </td>
                                                    @php
                                                        $sub_total += $op['product_price'] * $op['product_quantity'];
                                                        $total_discount += $op['product_discount'] * $op['product_quantity'];
                                                        $total_tax += $op['product_tax'];
                                                    @endphp
                                                    <td>{{$settings->currency}}{{$op['product_price']}}</td>
                                                    <td>{{$op['product_quantity']}}</td>
                                                    <td class="text-end">{{$settings->currency}}{{$op['product_price'] * $op['product_quantity']}}</td>
                                                </tr>
                                                @endforeach
                                               


                                                <tr>
                                                    <th scope="row" colspan="4" class="text-end">Sub Total</th>
                                                    <td class="text-end">{{$settings->currency}}{{$sub_total}}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" colspan="4" class="border-0 text-end">
                                                        Discount :</th>
                                                    <td class="border-0 text-end">- {{$settings->currency}}{{$total_discount}}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" colspan="4" class="border-0 text-end">
                                                        VAT</th>
                                                    <td class="border-0 text-end">{{$settings->currency}}{{$total_tax}}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" colspan="4" class="border-0 text-end">Total</th>
                                                    <td class="border-0 text-end"><h4 class="m-0">{{$settings->currency}}{{$sub_total - $total_discount}}</h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-print-none mt-4">
                                        <div class="float-end">
                                            <button class="btn btn-success waves-effect waves-light me-1 print"><i class="fa fa-print"></i></button>
                                            <a href="#" class="btn btn-primary w-md waves-effect waves-light">Send</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                

                


            </div>
            <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')
<script>
$('.print').click(function(){
    window.print();
})
</script>

<style>
    @media print{
        .card{
            box-shadow: none;
            margin-bottom:0;
            
        }
        body{
            border: 1px solid #000;
            padding: 20px;
            margin: 20px;
        }
    }
</style>
@endsection
