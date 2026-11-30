<?php
    use App\Models\PosOrders;
    use App\Models\PosOrderAccount;
?>
@extends('admin.app')
@if(!empty($shop))
    @section('title', $shop->warehouse_name.' Sales - '. date('d-m-Y', strtotime($sale_date)))
@else
    @section('title', 'Daily Detail Sales')
@endif


@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row no-print">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Daily Detail Sales</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Daily Detail Sales</li>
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


                <div class="row no-print">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5>Search Sales</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('view.daily.detail.sales')}}" method="POST">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Warehouse</label>
                                                            <select class="form-control select2" name="warehouse" id="warehouse" {{old('warehouse')}}>
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}} >{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Date</label>
                                                            <input type="date" class="form-control" name="sale_date" value="{{ old('sale_date') ? old('sale_date') : date('Y-m-d', strtotime('today')) }}" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-primary form-control mt-4" type="submit">Search Sales</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                            </div>
                        </div>
                    </div>
                </div>


                @if (!empty($all_orders))
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title text-center mb-4">{{$shop->warehouse_name}} Sales - {{date('d-m-Y', strtotime($sale_date))}}</h2>
                                <div>
                                    <strong>Cash:</strong> {{$settings->currency.number_format((float)$cash_sale, 2, '.', '')}}<br>
                                    <strong>Card:</strong> {{$settings->currency.number_format((float)$card_sale, 2, '.', '')}}<br>
                                </div>
                            </div>
                            <div class="card-body">
                                
                                @foreach ($all_orders as $or)
                                <table class="table table-bordered dt-responsive nowrap table-sm" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr class="bg-dark text-white">
                                        <th>Reference/Invoice #</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Customer</th>
                                        <th>Shop</th>
                                        <th>Employee</th>
                                        <th>Payment Method</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{$or['ref_no']}}/{{$or['invoice_no']}}</td>
                                            <td>{{date('d-m-Y', strtotime($or['created_at']))}}</td>
                                            <td>{{date('h:i A', strtotime($or['created_at']))}}</td>
                                            <td>
                                                @if ($or['customer_id'] == '0' || $or['customer_id'] < 0)
                                                    Walking Customer
                                                @else
                                                    Regular Customer
                                                @endif
                                            </td>
                                            <td>{{$or['warehouse_name']}}</td>
                                            <td>{{$or['first_name'].' '.$or['last_name']}}</td>
                                            <td>{{$or['payment_method']}}</td>
                                        </tr>
                                        <tr class="bg-info">
                                            <th colspan="2">Item Name</th>
                                            <th>Quantity</th>
                                            <th>Unit Price</th>
                                            <th>Discount</th>
                                            <th>Tax</th>
                                            <th>Total</th>
                                        </tr>
                                        @php
                                            $products = PosOrders::get_invoice_details($or['order_id']);
                                            $payment_methods = PosOrderAccount::where('order_id',$or['order_id'])->get();
                                            $sub_total = 0;
                                            $total_tax = 0;
                                            //dd($products['order']['products']);
                                        @endphp

                                        @if(!empty($products['order']['products']))
                                        @foreach($products['order']['products'] as $p)
                                        @php
                                            if($p->is_taxable){
                                                $price = ($p->net_unit_price/1.2);
                                                $tax = $p->net_unit_price - $price;
                                            }else{
                                                $price = $p->net_unit_price;
                                                $tax = 0;
                                            }
                                            $total_tax += $tax * $p->quantity;
                                            $sub_total += $price * $p->quantity;
                                        @endphp
                                        <tr>
                                            <th colspan="2">{{$p->variation_name}}</th>
                                            <td>{{$p->quantity}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->net_unit_price, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->discount, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$tax, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->sub_total, 2, '.', '')}}</td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        @if(!empty($products['order']['services']))
                                        @foreach($products['order']['services'] as $p)
                                        @php
                                            $price = ($p->net_unit_price/1.2);
                                            $tax = $p->net_unit_price - $price;
                                        
                                            $total_tax += $tax * $p->quantity;
                                            $sub_total += $price * $p->quantity;
                                        @endphp
                                        <tr>
                                            <th colspan="2">{{$p->service_name}}</th>
                                            <td>{{$p->quantity}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->net_unit_price, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->discount, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$tax, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->sub_total, 2, '.', '')}}</td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        @if(!empty($products['order']['gen_products']))
                                        @foreach($products['order']['gen_products'] as $p)
                                        @php
                                            $price = ($p->net_unit_price/1.2);
                                            $tax = $p->net_unit_price - $price;
                                        
                                            $total_tax += $tax * $p->quantity;
                                            $sub_total += $price * $p->quantity;
                                        @endphp
                                        <tr>
                                            <th colspan="2">{{(!empty($p->product_sale_note)) ? $p->product_sale_note : $p->general_product_name}}</th>
                                            <td>{{$p->quantity}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->net_unit_price, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->discount, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$tax, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->sub_total, 2, '.', '')}}</td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        @if(!empty($products['order']['general']))
                                        @foreach($products['order']['general'] as $p)
                                        @php
                                            $price = ($p->net_unit_price/1.2);
                                            $tax = $p->net_unit_price - $price;
                                        
                                            $total_tax += $tax * $p->quantity;
                                            $sub_total += $price * $p->quantity;
                                        @endphp
                                        <tr>
                                            <th colspan="2">{{$p->is_general_title}}</th>
                                            <td>{{$p->quantity}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->net_unit_price, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->discount, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$tax, 2, '.', '')}}</td>
                                            <td>{{$settings->currency.number_format((float)$p->sub_total, 2, '.', '')}}</td>
                                        </tr>
                                        @endforeach
                                        @endif
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <th class="bg-warning">Sub Total</th>
                                            <td class="bg-warning">{{$settings->currency.number_format((float)$sub_total, 2, '.', '')}}</td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <th class="bg-warning">Tax</th>
                                            <td class="bg-warning">{{$settings->currency.number_format((float)$total_tax, 2, '.', '')}}</td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <th class="bg-warning">Total Amount</th>
                                            <td class="bg-warning">{{$settings->currency.number_format((float)$or['grand_total'], 2, '.', '')}}</td>
                                        </tr>
                                        @foreach($payment_methods as $pm)
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <th class="bg-warning">{{$pm->entry_type}}</th>
                                                <td class="bg-warning">{{$settings->currency.number_format((float)$pm->amount, 2, '.', '')}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @endforeach
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                @else
                <div class="alert alert-warning">
                    No Orders were found. Search to find!
                </div>
                @endif


            </div>
            <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')

<script>

</script>
@endsection
