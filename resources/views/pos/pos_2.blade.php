@extends('pos.layout.app')
@section('title', 'Sales Panel')

@section('topbar')
    @include('pos.layout.topbar', ['active'=>'sales'])
@endsection

@section('content')
        <div class="pos-page">
            <div id="content" class="animate-bottom">
                <section class="forms pos-section">
                    <div class="container-fluid">
                        <audio id="mysoundclip1" preload="auto">
                            <source src="/assets/pos/beep/beep-timber.mp3"></source>
                        </audio>
                        <audio id="mysoundclip2" preload="auto">
                            <source src="/assets/pos/beep/beep-07.mp3"></source>
                        </audio>
                            <!-- Main Row Starts-->
                            <div class="row">
                                <!-- Left POS Area -->
                                <div class="col-sm-6 col-md-8">
                                    <form id="main-form" name="pos_main_form" method="POST" action="{{route('pos.save')}}" accept-charset="UTF-8" class="payment-form" enctype="multipart/form-data">
                                        @csrf
                                        <div class="card">
                                            <div class="card-body" style="padding-bottom: 0">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="row">
                                                        <input type="hidden" name="sale_person" value="{{$sale_person->id}}">
                                                                {{-- <div class="col-sm-4 col-md-3">
                                                                    <div class="form-group">

                                                                        <b>Biller:</b> <span>{{$sale_person->first_name}} {{$sale_person->last_name}}</span>
                                                                    </div>
                                                                </div> --}}
                                                            <div class="col-sm-6 col-md-3">
                                                                <div class="form-group">
                                                                    <div class="input-group pos pos-customer">
                                                                        <button class="btn btn-default btn-sm refresh-customer"><i class="dripicons-clockwise"></i></button>
                                                                        <select required name="customer_id" id="customer_id" class="selectpicker form-control" data-live-search="true" title="Select customer..." style="width: 100px">

                                                                            <option value="0" selected>--- Walk in Customer ---</option>

                                                                        </select>

                                                                        <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#addCustomer"><i class="dripicons-plus"></i></button>


                                                                    </div>

                                                                </div>

                                                            </div>
                                                            <div class="col-sm-6 col-md-3">
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <span class="btn btn-primary pt-2 pb-2 bt-0 btn-block btn-sm" id="registrationLink"><i class="fa fa-envelope"></i> Email Registration Link</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 col-md-2">
                                                                <div class="form-group">
                                                                    <div class="input-group">
                                                                        <span class="btn btn-primary pt-2 pb-2 bt-0 main-btn btn-sm pos-link form-control" data-url="{{route('customer.interface')}}?warehouse={{$warehouse}}" data-target="_blank" >Reg Form</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if ($roles->is_pos_multi_warehouse || $roles->is_admin)
                                                            <div class="col-sm-6 col-md-3">
                                                                <div class="form-group">
                                                                    <select required id="warehouse_id" name="warehouse_id" class="selectpicker form-control" data-live-search="true" title="Select {{__('lang.warehouse')}}...">
                                                                        @foreach ( $warehouses as $w )
                                                                        <option value="{{$w->id}}" @if($loop->index == '0') selected @endif>{{$w->warehouse_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            @else
                                                            <input type="hidden" id="warehouse_id" name="warehouse_id" value="{{$warehouse}}">
                                                            @endif
                                                            <input type="hidden" id="workshop_job" name="workshop_job" value="0">
                                                            <input type="hidden" id="workshop_job_id" name="workshop_job_id" value="0">
                                                            <input type="hidden" id="is_cash_purchase" name="is_cash_purchase" value="0">
                                                            <input type="hidden" id="cash_purchase_id" name="cash_purchase_id" value="0">
                                                            <input type="hidden" id="is_part_ex" name="is_part_ex" value="0">

                                                            <input type="hidden" id="refund_ref_no" name="refund_ref_no" value="">

                                                            <input type="hidden" id="complete_workshop_job" name="complete_workshop_job" value="">
                                                            <input type="hidden" id="cancel_workshop_job" name="cancel_workshop_job" value="">

                                                            <input type="hidden" id="change_amount" name="change_amount" value="0">

                                                            <div class="col-sm-4 col-md-3">
                                                               <span class="btn btn-primary pt-2 pb-2 bt-0 main-btn btn-sm closing-daysheet form-control" data-url="{{route('reports.day.sheet')}}" >Closing Day Sheet</span>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <div class="search-box form-group">
                                                                    <select id="product_search" name="product_code_name" class="selectpicker product_search_products form-control" data-live-search="true" title="Scan/Search product by name/code" >
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <div class="table-responsive transaction-list">
                                                                <table id="myTable" class="table table-hover table-striped order-list table-fixed">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="col-5">Product</th>
                                                                            <th class="col-1">Stock Available</th>
                                                                            {{-- <th class="col-1">DB #</th> --}}
                                                                            <th class="col-1">Price</th>
                                                                            <th class="col-2">Quantity</th>
                                                                            <th class="col-1">Discount</th>
                                                                            <th class="col-1">SubTotal</th>
                                                                            <th class="col-1"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        <div class="row" style="display: none">
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="total_qty" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="total_discount" value="0.00" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="total_tax" value="0.00" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="total_price" value="0.00" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="item" />
                                                                    <input type="hidden" name="order_tax" value="0" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="grand_total" />
                                                                    <input type="hidden" name="coupon_discount" />
                                                                    <input type="hidden" name="sale_status" value="1" />
                                                                    <input type="hidden" name="is_sale" value="1" />
                                                                    <input type="hidden" name="split_amount" value="0" />
                                                                    <input type="hidden" name="coupon_active">
                                                                    <input type="hidden" name="coupon_id">
                                                                    <input type="hidden" name="coupon_discount" />
                                                                    <input type="hidden" name="pos" value="1" />
                                                                    <input type="hidden" name="draft" value="0" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-12 totals" style="border-top: 2px solid #e4e6fc; padding-top: 10px;">
                                                                <div class="row">
                                                                    <div class="col-sm-4 col-md-3">
                                                                        <span class="totals-title">Items</span><span id="item">0</span>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-3">
                                                                        <span class="totals-title">Total</span><span id="subtotal">0.00</span>
                                                                    </div>
                                                                    <div class="col-sm-4 col-md-3">
                                                                        <span style="background-color: #213170" class="btn btn-sm btn-block btn-custom" data-toggle="modal" data-target="#order-discount"><i class="dripicons-document-edit"></i> Edit Discount <span id="discount">0.00</span></span>

                                                                    </div>
                                                                    <div class="col-sm-4 col-md-3">
                                                                        <span style="background-color: #740f0f" class="btn btn-sm btn-block btn-custom" data-toggle="modal" data-target="#shipping-cost-modal"><i class="dripicons-document-edit"></i> Shipping <span id="shipping-cost">0.00</span></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Card Body Ends -->
                                            <div class="payment-amount">
                                                <h2>Grand Total <span id="grand-total">0.00</span></h2>
                                            </div>
                                            <!-- Fixed Payment Options Start -->
                                            <div class="payment-optisons container-fluid pb-5">
                                                    <div class="row">
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#add-payment" id="cash-btn"><i class="fa fa-money"></i> Cash</button>
                                                        </div>
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#add-payment" id="card-btn"><i class="fa fa-credit-card"></i> Card</button>
                                                        </div>
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#add-payment" id="paypal-btn"><i class="fa fa-paypal"></i> Paypal</button>
                                                        </div>
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#split-payment" id="partex-btn"><i class="fa fa-mars-double"></i> Part Ex</button>
                                                        </div>
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#split-payment" id="split-btn"><i class="fa fa-money"></i> Split</button>
                                                        </div>

                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#add-payment" id="deposit-btn"><i class="fa fa-university"></i> Bank</button>
                                                        </div>
                                                        {{-- <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0 " data-toggle="modal" data-target="#recentTransaction"><i class="dripicons-clock"></i> Recent transaction</button>
                                                        </div>
                                                        <div class="col-sm-3 col-md-4">
                                                            <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0 " data-toggle="modal" data-target="#camBarcode"><i class="dripicons-clock"></i> Barcode Cam</button>
                                                        </div> --}}
                                                    </div>
                                            </div>
                                            <!-- Fixed Payment Options Ends -->
                                        </div>
                                        <!-- Card Ends -->

                                        <!-- payment modal Starts -->
                                       
                                        <!-- payment modal Ends -->

                                        <!-- Split payment modal Starts -->
                                        
                                        <!-- Split payment -->
                                        @include('pos.layout.payment_modals.payment')

                                        @include('pos.layout.payment_modals.split_payment')


                                        <!-- order_discount modal starts -->
                                        @include('pos.layout.modals.order_discount')

                                        <!-- coupon modal Starts -->
                                        @include('pos.layout.modals.coupon')

                                        <!-- shipping_cost modal Starts -->
                                        @include('pos.layout.modals.order_shipping')
                                        
                                    </form>
                                </div>
                                <!-- Left POS Area Ends -->
                                <!-- Right POS Area Starts -->
                                <div class="col-sm-6 col-md-4">
                                    {{-- <header class="header">
                                        <nav class="navbar">
                                            <div class="container-fluid">
                                                <div class="navbar-holder d-flex align-items-center justify-content-between">
                                                    <div class="navbar-header">
                                                        <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
                                                            <li class="nav-item mr-3"></li>
                                                            <li class="nav-item"><a id="btnFullscreen" title="Full Screen"><i class="dripicons-expand"></i></a></li>
                                                            <li class="nav-item"><a class="dropdown-item" href="/admin/"><i class="dripicons-gear"></i>  <span></span></a> </li>
                                                            &nbsp;
                                                            <li class="nav-item">
                                                                <a rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-item"><i class="dripicons-user"></i> <span></span> <i class="fa fa-angle-down"></i></a>
                                                                <ul class="dropdown-menu edit-options dropdown-menu-right dropdown-default" user="menu">
                                                                    <li>
                                                                        <a href="/admin/"><i class="dripicons-user"></i> Dashboard</a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="/admin/logout"><i class="dripicons-power"></i> Logout</a>
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </nav>
                                    </header> --}}
                                    <!-- Filter Windows Starts -->
                                    <div class="filter-window">
                                        @include('pos.layout.filter_windows.workshop')

                                        @include('pos.layout.filter_windows.cash_purchase')

                                        @include('pos.layout.filter_windows.previous_transactions')
                                    </div>
                                    <!-- Filter Windows Ends -->
                                    <div class="row">
                                        <div class="col-12 mt-3 mb-3">
                                            {{-- <label for="barcode-scanner">Scan Barcode</label> --}}
                                            <input type="text" id="barcode-scanner" class="form-control" placeholder="Scan Barcode">
                                        </div>

                                        @foreach ($general_products as $gp)
                                            <div class="col-6">
                                                <button class="pt-3 pb-3 main-btn btn btn-block btn-dark general-img" data-id='{{$gp['pos_general_product_id']}}' data-name='{{$gp['general_product_name']}}' data-withdraw='{{$gp['negative_sale']}}' data-type='{{$gp['type']}}' data-condition='{{$gp['product_condition']}}'>{{$gp['general_product_name']}}</button>
                                            </div>
                                        @endforeach

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-success" id="service-filter">Repair/Service</button>
                                        </div>
                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block cadetblue" data-toggle="modal" data-target="#pettyCash">Petty Cash / No Sale</button>
                                        </div>

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#refunds">Refunds</button>
                                        </div>
                                        <div class="col-6 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="cash-purchase-filter">Cash Purchase</button>
                                        </div>

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info employee-wages-btn" data-toggle="modal" data-target="#employee-wages">Wages</button>
                                        </div>
                                        <div class="col-6">
                                            <button type="button" class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#camBarcode"><i class="dripicons-camera"></i> Barcode Cam</button>
                                        </div>
                                        <div class="col-6">
                                            <button type="button" class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#recentTransaction"><i class="dripicons-clock"></i> Recent transaction</button>
                                        </div>
                                        <div class="col-6 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="previous-transaction-filter">Old Sales/Services</button>
                                        </div>


                                        <div class="col-12 mt-3">
                                            <button type="button" class="btn btn-block btn-custom bg-danger mt-1 mb-0 " id="cancel-btn" onclick="return confirmCancel()"><i class="fa fa-close"></i> Cancel</button>
                                        </div>
                                        <div class="col-12">
                                            <button style="" type="button" class="btn btn-block btn-custom bg-primary" id="draft-sale"><i class="dripicons-flag"></i> Draft/Hold Sale</button>
                                        </div>

                                        <div class="col-6">
                                            <span id="sale-popover-data" class="btn btn-block bg-light-grey" style="font-size: 18px;text-align: left;font-weight:bold;line-height: 33px;">
                                                Till: £<span class="till-amount">0.00</span><br>
                                                Cash: £<span class="till-cash-amount">0.00</span><br>
                                                Card: £<span class="till-card-amount">0.00</span><br>
                                                Total Sale: £<span class="till-total-amount">0.00</span>
                                            </span>
                                        </div>
                                        <div class="col-6 text-center">
                                            <a class="btn btn-warning mb-2 btn-block" href="/admin/"><i class="dripicons-user mt-2" style="font-size:30px"></i></a>
                                            <a class="btn btn-danger mb-2 btn-block" href="/admin/logout"><i class="dripicons-power mt-2" style="font-size:30px"></i></a>
                                        </div>

                                    </div>

                                    <!-- product edit modal starts-->
                                    
                                    <!-- product edit modal ends -->
                                    @include('pos.layout.modals.product_edit')

                                    @include('pos.layout.modals.petty_cash')

                                    @include('pos.layout.modals.refunds')

                                    
                                    @include('pos.layout.modals.employee_wages')

                                    <!-- add customer modal starts -->
                                    @include('pos.layout.modals.add_customer')
                                    
                                    <!-- recent transaction modal starts -->
                                    @include('pos.layout.modals.rec_trans_mod')
                                    

                                    <!-- Cam Barcode modal Starts -->
                                    @include('pos.layout.modals.barcode_cam')
                                    

                                </div>
                                <!-- Right POS Area Ends -->
                            </div>
                            <!-- Main Row Ends-->

                    </div>
                </section>
            </div>
        </div>
@endsection


@section('extra-scripts')
@if ($roles->is_pos_multi_warehouse || $roles->is_admin)
    <script type="text/javascript">
            get_customers({{$settings->warehouse}});
            get_services({{$settings->warehouse}});
            load_all_draft({{$settings->warehouse}});
            till_sale_data({{$settings->warehouse}})
            recent_sale({{$settings->warehouse}});
    </script>
@else
    <script type="text/javascript">
        get_customers({{$warehouse}});
        get_services({{$warehouse}});
        recent_sale({{$warehouse}});
        load_all_drafts({{$warehouse}});
        till_sale_data({{$warehouse}})
    </script>
@endif
@endsection