@extends('admin.app')
@section('title', $stock_order['supplier_name'] .' - Stock Invoice - Dated: ' . date('d-M-Y', strtotime($stock_order['order_date'])) .', Invoice: '. $stock_order['stock_invoice_no']. ', Warehouse: '. $stock_order['warehouse_name']. ' --- ' )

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
                            <h4 class="mb-0">Stock Order Details</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Stock Order Details</li>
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
                        <div class="card supplier-order-voucher print-page supplier">
                            <div class="card-body">
                                <div class="print-supplier-header">
                                    <div class="top-head-logo">
                                        <div class="logo">
                                            @if($stock_order['warehouse_image'])
                                                <img src="/storage/{{$stock_order['warehouse_image']}}" style="max-width:130px;">
                                            @endif
                                        </div>
                                        <div class="data">
                                            <span class="heading-text">
                                                <strong>{{$stock_order['supplier_name']}}</strong>
                                                <br>
                                                <strong>Invoice #:</strong> {{$stock_order['stock_invoice_no']}}
                                                <br>
                                                <strong>Date:</strong> {{date('d-M-Y', strtotime($stock_order['order_date']))}}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="no-print">
                                        @if (!empty($stock_order['order_document']))
                                        Find the attatched document for your order information: <a href='/storage/{{$stock_order['order_document']}}' target="_blank" > Attached Document </a>
                                        @else
                                        No Document Attached
                                        @endif
                                    </span>                                    
                                <hr>
                                <div class="order-details">
                                    <div class="bdr-1">
                                        <span class="subheading-text">Order Details</span>
                                        <br>
                                        <strong>Order #: </strong> {{$stock_order['stock_order_no']}}
                                        <br>
                                        <strong>Invoice #: </strong> {{$stock_order['stock_invoice_no']}}
                                        <br>
                                        <strong>Invoice Date #: </strong> {{date('d-M-Y', strtotime($stock_order['order_date']))}}
                                        <br>
                                    </div>
                                    <div>
                                        <span class="subheading-text">Supplier Details</span>
                                        <br>
                                        <strong>Name: </strong> {{$stock_order['supplier_name']}} ({{$stock_order['supplier_code']}})
                                        <br>
                                        <strong>Company: </strong> {{$stock_order['supplier_company']}}
                                        <br>
                                        <strong>Contact: </strong> {{$stock_order['supplier_mobile']}}
                                        <br>
                                        <strong>Email: </strong> {{$stock_order['supplier_email']}}
                                        <br>
                                    </div>
                                </div>
                                <hr>
                                <span class="subheading-text">Products Details</span>
                                </div>
                                    <div class="order-product-data">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <td colspan="9">
                                                        <div class="page-header-space"></div>
                                                    </td>
                                                    
                                                </tr>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Product Code</th>
                                                    <th>Product Name</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Net Amount</th>
                                                    <th>Discount</th>
                                                    <th>VAT</th>
                                                    <th>Gross Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                                @foreach ($stock_order['stock_data'] as $sd)
                                                    <tr>
                                                        <td>{{$loop->index + 1}}</td>
                                                        <td>{{$sd['product_code']}}</td>
                                                        <td>
                                                            {{$sd['product_name']}}
                                                            {{-- <br>
                                                            <small>{{$sd['variation_name']}}</small> --}}
                                                        </td>
                                                        <td>{{$sd['quantity']}}</td>
                                                        <td>{{$settings->currency . $sd['unit_price']}}</td>
                                                        <td>{{$settings->currency . ($sd['unit_price']) * $sd['quantity']}}</td>
                                                        <td>{{$settings->currency . $sd['discount_offered']}}</td>
                                                        <td>{{$settings->currency . $sd['tax_paid']}}</td>
                                                        <td>{{$settings->currency . $sd['total_bill']}}</td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <th class="text-right" colspan="7">Subtotal:</th>
                                                    <td colspan="2">{{$settings->currency . $stock_order['sub_total']}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-right" colspan="7">Total Discount:</th>
                                                    <td colspan="2">- {{$settings->currency . $stock_order['total_discount']}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-right" colspan="7">VAT:</th>
                                                    <td colspan="2">{{$settings->currency . $stock_order['total_tax']}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-right" colspan="7">Grand Total:</th>
                                                    <td colspan="2">{{$settings->currency . $stock_order['grand_total']}}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="9">
                                                        <div class="page-footer-space"></div>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div class="print-supplier-footer">
                                        <div class="order-footer text-center">
                                            <hr>
                                            {{$stock_order['warehouse_address']}}
                                            <br>
                                            {{$stock_order['warehouse_phone']}}, {{$stock_order['warehouse_email']}}
                                        </div>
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
