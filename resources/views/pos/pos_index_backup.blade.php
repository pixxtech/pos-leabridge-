
<?php
use App\Models\States;
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="googlebot" content="noindex">
        <title>Sales Panel | {{$settings->web_name}}</title>
        <link href="/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link href="/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link href="/assets/css/style.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="/assets/pos/vendor/bootstrap/css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="/assets/pos/vendor/bootstrap/css/bootstrap-select.min.css" type="text/css">

        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script type="text/javascript" src="/assets/pos/vendor/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/popper.js/umd/popper.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/bootstrap/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/bootstrap/js/bootstrap-select.min.js"></script>
        <script type="text/javascript" src="/assets/pos/vendor/jquery.cookie/jquery.cookie.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" src="/assets/pos/js/quagga.js"></script>
        <script type="text/javascript" src="/assets/pos/js/front.js"></script>
        <link rel="stylesheet" href="/assets/pos/style.css">
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    </head>
    <body>
        <div id="loader-area">
            <div id="loader">
                <div class="divider" aria-hidden="true"></div>
                <p class="loading-text" aria-label="Loading">
                    <span class="letter" aria-hidden="true">L</span>
                    <span class="letter" aria-hidden="true">o</span>
                    <span class="letter" aria-hidden="true">a</span>
                    <span class="letter" aria-hidden="true">d</span>
                    <span class="letter" aria-hidden="true">i</span>
                    <span class="letter" aria-hidden="true">n</span>
                    <span class="letter" aria-hidden="true">g</span>
                </p>
            </div>
        </div>
        <style>
            @media (min-width: 576px){
                .modal-dialog {
                    max-width: 90vw;
                }
            }
            .dataTables_filter{
                width:100%;
            }
            .dataTables_filter label{
                width:100%;
            }
            .dataTables_filter label input{
                max-width:200px;
                display:inline;
            }
            table td{
                overflow: hidden;
            }
            #camera-area video, #camera-area canvas{
                width:100%;
            }
            #printable{
                display:none;
            }
            @media print{
                #printable{
                    display:block;
                }
            }
        </style>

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
                                            <div class="payment-optisons row">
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
                                                        <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0 " id="draft-btn"><i class="dripicons-flag"></i> Draft</button>
                                                    </div>
                                                    <div class="col-sm-3 col-md-4">
                                                        <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#split-payment" id="split-btn"><i class="fa fa-money"></i> Split</button>
                                                    </div>

                                                    <div class="col-sm-3 col-md-4">
                                                        <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0  payment-btn" data-toggle="modal" data-target="#add-payment" id="deposit-btn"><i class="fa fa-university"></i> Bank</button>
                                                    </div>
                                                    <div class="col-sm-3 col-md-4">
                                                        <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0 " data-toggle="modal" data-target="#recentTransaction"><i class="dripicons-clock"></i> Recent transaction</button>
                                                    </div>
                                                    <div class="col-sm-3 col-md-4">
                                                        <button style="" type="button" class="btn btn-block btn-custom bg-info mt-1 mb-0 " data-toggle="modal" data-target="#camBarcode"><i class="dripicons-clock"></i> Barcode Cam</button>
                                                    </div>
                                            </div>
                                            <!-- Fixed Payment Options Ends -->
                                        </div>
                                        <!-- Card Ends -->

                                        <!-- payment modal Starts -->
                                        <div id="add-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 id="exampleModalLabel" class="modal-title">Finalize Sale</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-10 pc">
                                                                <div class="row">
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Received Amount *</label>
                                                                        <input type="text" name="paying_amount" class="form-control numkey" required step="any">
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Bill Amount *</label>
                                                                        <br>
                                                                        <span class="paid_amount"></span>
                                                                        <input type="hidden" name="paid_amount" class="form-control numkey" step="any">
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Change : </label>
                                                                        <p id="change" class="ml-2">0.00</p>
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <input type="hidden" name="paid_by_id">
                                                                        <label>Paid By</label>
                                                                        <select name="paid_by_id_select" class="form-control selectpicker">
                                                                            <option value="Cash">Cash</option>
                                                                            <option value="Card">Card</option>
                                                                            <option value="Paypal">Paypal</option>
                                                                            <option value="Deposit">Bank</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 form-group">
                                                                        <label>Sale Note</label>
                                                                        <textarea rows="3" class="form-control" name="sale_note[]"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-3">
                                                                    <button id="submit-btn" type="submit" class="btn btn-primary">Submit</button>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2 qc" data-initial="1">
                                                                <h4><strong>Quick Cash</strong></h4>
                                                                <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="5" type="button">5</button>
                                                                <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="10" type="button">10</button>
                                                                <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="20" type="button">20</button>
                                                                <button class="btn btn-block btn-primary qc-btn sound-btn" data-amount="50" type="button">50</button>
                                                                <button class="btn btn-block btn-danger qc-btn sound-btn" data-amount="0" type="button">Clear</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- payment modal Ends -->

                                        <!-- Split payment modal Starts -->
                                        <div id="split-payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 id="exampleModalLabel" class="modal-title">Finalize Sale</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="row">
                                                                    <div class="col-12 mt-1">
                                                                        <label>Grand Total: <span class="grand-total"></span></label>
                                                                    </div>
                                                                    <div class="part-ex-input col-12 mt-1 mb-2">
                                                                        <label>Part Ex id:</label>
                                                                        <input type="text" class="form-control" id="part_ex_id" name="part_ex_id" value="0">
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <input type="hidden" id="total-splits" value="2">
                                                                        <table class="table table-bordered split-table" style="width:100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Received Amount *</th>
                                                                                    <th>Paid By *</th>
                                                                                    <th>Comments</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr class='part-ex-input'>
                                                                                    <td><input type="text" name="split_paying_amount[]" class="form-control split_paying_amount numkey" required step="any"  value="0" min="0"></td>
                                                                                    <td>
                                                                                        <input type="hidden"  value="Cash" id='split_1'>
                                                                                        <select class="form-control selectpicker split_by_id" data-id='1' name='split_paid_by[]'>
                                                                                            <option value="Part-ex" selected>Part Ex</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control" name="split_comments[]" >
                                                                                    </td>
                                                                                </tr>

                                                                                <tr class='split-payments'>
                                                                                    <td><input type="text" name="split_paying_amount[]" class="form-control split_paying_amount numkey" required step="any"  value="0" min="0"></td>
                                                                                    <td>
                                                                                        <input type="hidden"  value="Cash" id='split_1'>
                                                                                        <select class="form-control selectpicker split_by_id" data-id='1' name='split_paid_by[]'>
                                                                                            <option value="Cash" selected>Cash</option>
                                                                                            <option value="Card">Card</option>
                                                                                            <option value="Paypal">Paypal</option>
                                                                                            <option value="Deposit">Bank</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control" name="split_comments[]" >
                                                                                    </td>
                                                                                </tr>
                                                                                <tr class='split-copy split-payments'>
                                                                                    <td><input type="text" name="split_paying_amount[]" class="form-control  split_paying_amount numkey" required step="any" value="0" min="0"></td>
                                                                                    <td>
                                                                                        <input type="hidden"  value="Cash" id='split_2'>
                                                                                        <select class="form-control selectpicker split_by_id" data-id='2' name='split_paid_by[]'>
                                                                                            <option value="Cash">Cash</option>
                                                                                            <option value="Card" selected>Card</option>
                                                                                            <option value="Paypal">Paypal</option>
                                                                                            <option value="Deposit">Bank</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control" name="split_comments[]" >
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <button class="btn btn-info add-splits">Add Payment Method</button>
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Receiving Amount *</label>
                                                                        <input type="text" name="paying_amount" class="form-control numkey" step="any">
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Bill Amount *</label>
                                                                        <br>
                                                                        <span class="paid_amount"></span>
                                                                        <input type="hidden" name="paid_amount" class="form-control numkey" step="any">
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Change : </label>
                                                                        <p class="split-change" class="ml-2">0.00</p>
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <label>Paid By</label>

                                                                    </div>
                                                                    <div class="form-group col-md-12 mt-3">
                                                                        <div class="card-element form-control">
                                                                        </div>
                                                                        <div class="card-errors" role="alert"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12 form-group">
                                                                        <label>Sale Note</label>
                                                                        <textarea rows="3" class="form-control" name="sale_note[]"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-3">
                                                                    <button id="submit-btns" type="submit" class="btn btn-primary">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Split payment modal Ends -->

                                        <!-- order_discount modal starts -->
                                        <div id="order-discount" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Order Discount</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <input type="text" name="order_discount" class="form-control numkey">
                                                        </div>
                                                        <button type="button" name="order_discount_btn" class="btn btn-primary" data-dismiss="modal">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- order_discount modal ends -->

                                        <!-- coupon modal Starts -->
                                        <div id="coupon-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Coupon Code</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <input type="text" id="coupon-code" class="form-control" placeholder="Type Coupon Code...">
                                                        </div>
                                                        <button type="button" class="btn btn-primary coupon-check" data-dismiss="modal">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- coupon modal Ends -->
                                        <!-- shipping_cost modal Starts -->
                                        <div id="shipping-cost-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                            <div role="document" class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Shipping Cost</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <input type="text" name="shipping_cost" class="form-control numkey" step="any">
                                                        </div>
                                                        <button type="button" name="shipping_cost_btn" class="btn btn-primary" data-dismiss="modal">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- shipping_cost modal Ends -->
                                    </form>
                                </div>
                                <!-- Left POS Area Ends -->
                                <!-- Right POS Area Starts -->
                                <div class="col-sm-6 col-md-4">
                                    <header class="header">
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
                                    </header>
                                    <!-- Filter Windows Starts -->
                                    <div class="filter-window">
                                        <div class="services mt-3">
                                            <form id="workshop_job_form" name="workshop_job_form" action="" method="POST">
                                                @csrf
                                                <div class="row ml-2 mr-2 px-2">
                                                    <div class="col-7">Workshop Details</div>
                                                    <div class="col-5 text-right">
                                                        <span class="btn btn-default btn-sm close-filter">
                                                        <i class="dripicons-cross"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="row ml-2 mr-2 mt-3">
                                                    <input type="hidden" id="services_bill" name="services_bill" value="0">
                                                    <div class="col-12 mb-2">
                                                        <div class="form-group">
                                                            <div class="input-group pos pos-customer">
                                                                <select required name="customer_id" id="service_customer_id" class="selectpicker form-control" data-live-search="true" title="Select customer..." style="width: 100px">
                                                                    <option value="0" selected>--- Walk in Customer ---</option>
                                                                </select>
                                                                <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#addCustomer"><i class="dripicons-plus"></i></button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-sm-6 col-md-4 mb-2">
                                                        <label for="bike_make">Bike Make</label>
                                                        <input type="text" id="bike_make" name="bike_make" class="form-control">
                                                    </div>
                                                    <div class="col-sm-6 col-md-4 mb-2">
                                                        <label for="bike_model">Bike Model</label>
                                                        <input type="text" id="bike_model" name="bike_model" class="form-control">
                                                    </div>
                                                    <div class="col-sm-6 col-md-4 mb-2">
                                                        <label for="bike_colour">Bike Colour</label>
                                                        <input type="text" id="bike_colour" name="bike_colour" class="form-control">
                                                    </div>
                                                    <div class="col-12 mb-2">
                                                        <div class="row">
                                                            <div class="col-sm-7 col-md-8">
                                                                <div class="col-12 mb-2">
                                                                    <h5 class="mb-2 mt-2">Services</h5>
                                                                    <div class="pos-services">
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 mb-2">
                                                                            <label for="other_services">Other Service (Each Line for Multiple)</label>
                                                                            <textarea id="other_services" class="form-control" rows="3"></textarea>
                                                                        </div>
                                                                        <div class="col-6 mb-2">
                                                                            <label for="other_services_price">Other Service Price (Each Line for Multiple)</label>
                                                                            <textarea id="other_services_price" class="form-control" rows="3"></textarea>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-12 mb-2">
                                                                    <h5 class="mb-2 mt-2">Products</h5>
                                                                    <div class="search-box form-group">

                                                                        <select id="services_product_search" class="selectpicker product_search_products form-control" data-live-search="true" title="Scan/Search product by name/code" >

                                                                        </select>

                                                                    </div>
                                                                    <div class="mt-2 row">
                                                                        {{-- @foreach ($general_products as $gp)
                                                                            <div class="button-group-pills col-sm-6 col-md-4" data-toggle="buttons">
                                                                                <label class="btn btn-default form-control">
                                                                                    <input type="checkbox" class="job-general-list" value="{{$gp['pos_general_product_id']}}" name="general_products[]" id="general_{{$gp['pos_general_product_id']}}" data-title="{{$gp['general_product_name']}}">
                                                                                    <div>{{$gp['general_product_name']}}</div>
                                                                                </label>
                                                                            </div>
                                                                        @endforeach --}}
                                                                         @foreach ($general_products as $gp)
                                                                            <div class="col-sm-6 col-md-4 mb-1">
                                                                                <span class="job-general-list btn btn-block btn-info" data-value="{{$gp['pos_general_product_id']}}" id="general_{{$gp['pos_general_product_id']}}" data-title="{{$gp['general_product_name']}}">
                                                                                 {{$gp['general_product_name']}}
                                                                                </span>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="col-sm-5 col-md-4">
                                                                <div class="services-list">
                                                                    <h6 class="mb-2 mt-2">Services</h5>
                                                                    <ul>

                                                                    </ul>
                                                                </div>
                                                                <div class="other-list">
                                                                    <h6 class="mb-2 mt-2">Other Services</h5>
                                                                    <ul>

                                                                    </ul>
                                                                </div>
                                                                <div class="products-list">
                                                                    <h6 class="mb-2 mt-2">Parts / Accessories</h5>
                                                                    <ul>

                                                                    </ul>
                                                                </div>
                                                                <div class="general-list">
                                                                    <ul>

                                                                    </ul>
                                                                </div>
                                                                <div class="total">
                                                                    <b>Total Bill: </b> {{$settings->currency}}<span class="services_bill">0.00</span>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6 col-md-4 mb-2">
                                                        <label for="job_due_date">Select Collection Date and Time</label>
                                                        <input type="datetime-local" id="job_due_date" name="job_due_date" class="form-control">
                                                    </div>

                                                    <div class="col-12 mb-2">
                                                        <label for="deposit_taken">Deposit Taken</label>
                                                        <input type="float" id="deposit_taken" name="deposit_taken" class="form-control" min='0' value="0">
                                                    </div>
                                                    <div class="col-12 mb-2">
                                                        <label for="job_description">Any Instructions</label>
                                                        <textarea id="job_description" name="job_description" class="form-control" rows="5" placeholder="Description"></textarea>
                                                    </div>
                                                    <div class="col-12 mb-2">
                                                        <label for="job_status">Job Status</label>
                                                        <select id="job_status" name="job_status" class="form-control">
                                                            <option value="None">None</option>
                                                            <option value="Awaiting Parts">Awaiting Parts</option>
                                                            <option value="On Hold">On Hold</option>
                                                            <option value="Fraud Check">Fraud Check</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-2">
                                                        <button class="btn btn-block btn-dark" type="submit">Save Job</button>
                                                    </div>


                                                </div>
                                            </form>
                                        </div>


                                        <div id="cash_purchase_form" class="cash-puchases mt-3">
                                            <div class="row ml-2 mr-2 px-2">
                                                <div class="col-7">Cash Purchase</div>
                                                <div class="col-5 text-right">
                                                    <span class="btn btn-default btn-sm close-filter">
                                                    <i class="dripicons-cross"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row ml-2 mr-2 mt-3">
                                                <input type="hidden" class="cash_id" value="">
                                                <input type="hidden" class="customer_id" value="">
                                                <input type="hidden" class="warehouse_id" value="">

                                                <div class="col-sm-6 col-md-4 mb-2">
                                                    <label for="cash_id">Cash Purchase ID</label>
                                                    <input type="text" class="cash_purchase_id form-control" placeholder="Write Cash Purchase ID and press Enter" value="">
                                                </div>

                                                <div class="col-sm-6 col-md-4 mb-2">
                                                    <label for="cash_id">Cash Purchase Amount</label>
                                                    <input type="text" class="cash_purchase_amount form-control" placeholder="Write Cash Purchase Amount" value="0" disabled>
                                                </div>

                                                <div class="col-12 mb-4 mt-4">
                                                    <span id="save_cash_purchase" class="btn btn-block btn-dark save-cash-purchase">Save</span>
                                                </div>
                                                <div class="col-12 mb-2 mt-3">
                                                    <h4>Cash Purchase Details</h4>
                                                    <table class="table table-bordered cash-purchase-details">
                                                        <thead>
                                                            <tr>
                                                                <td><strong>Customer Name</strong></td>
                                                                <td class="customer_name"></td>
                                                                <td><strong>Phone #</strong></td>
                                                                <td class="customer_phone"></td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Cash Purchase Desc</strong></td>
                                                                <td colspan="3" class="cash_purchase_description"></td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>


                                                </div>



                                            </div>
                                        </div>

                                        <div id="previous_transactions" class="previous-transactions mt-3">
                                            <div class="row ml-2 mr-2 px-2">
                                                <div class="col-7">All Transactions</div>
                                                <div class="col-5 text-right">
                                                    <span class="btn btn-default btn-sm close-filter">
                                                    <i class="dripicons-cross"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row ml-2 mr-2 mt-3">
                                                <div class="col-sm-6 col-md-3 mb-2">
                                                    <label for="cash_id">Date</label>
                                                    <input type="date" class="prevoius_date form-control" placeholder="Enter Date for searching" value="{{date('Y-m-d', strtotime('-30 days'))}}">
                                                </div>

                                                <div class="col-sm-6 col-md-3 mb-2">
                                                    <label for="cash_id">Date</label>
                                                    <input type="date" class="prevoius_date_end form-control" placeholder="Enter Date for searching" value="{{date('Y-m-d', strtotime('today'))}}">
                                                </div>

                                                <div class="col-sm-6 col-md-3 mb-2">
                                                    <label for="cash_id">Sale/Service</label>
                                                    <select class="previous_type form-control">
                                                        <option value="all">All</option>
                                                        <option value="sales">Sales</option>
                                                        <option value="Services">Services</option>
                                                    </select>
                                                </div>

                                                <div class="col-sm-6 col-md-3 mb-2">
                                                    <label for="cash_id">Status</label>
                                                    <select class="previous_status form-control">
                                                        <option value="all">All</option>
                                                        <option value="pending">Pending</option>
                                                        <option value="completed">Completed</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 mb-4 mt-4">
                                                    <span class="btn btn-block btn-dark load-previous">Load Transactions</span>
                                                </div>
                                            </div>
                                            <div class="row ml-2 mr-2">
                                                <div class="col-12 mb-2 mt-3">
                                                    <h4>Transactions</h4>
                                                    <table class="table table-bordered previous-transaction-table">
                                                        <thead>
                                                            <tr>
                                                                <th style="max-width:10px;">#</th>
                                                                <th style="min-width:200px;max-width:250px;">Date</th>
                                                                <th>Ref #</th>
                                                                <th style="max-width:250px;">Customer Name</th>
                                                                <th>Type</th>
                                                                <th>Status</th>
                                                                <th>Amount</th>
                                                                <th>Services Details</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>


                                                </div>



                                            </div>
                                        </div>
                                    </div>
                                    <!-- Filter Windows Ends -->
                                    <div class="row">
                                        <div class="col-12 mt-3 mb-3">
                                            <label for="barcode-scanner">Scan Barcode</label>
                                            <input type="text" id="barcode-scanner" class="form-control" placeholder="Scan Barcode">
                                        </div>

                                        @foreach ($general_products as $gp)
                                            <div class="col-6">
                                                <button class="pt-3 pb-3 main-btn btn btn-block btn-dark general-img" data-id='{{$gp['pos_general_product_id']}}' data-name='{{$gp['general_product_name']}}' data-withdraw='{{$gp['negative_sale']}}' data-type='{{$gp['type']}}' data-condition='{{$gp['product_condition']}}'>{{$gp['general_product_name']}}</button>
                                            </div>
                                        @endforeach

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="service-filter">Repair/Service</button>
                                        </div>
                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#pettyCash">Petty Cash / No Sale</button>
                                        </div>

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#refunds">Refunds</button>
                                        </div>
                                        {{-- <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" data-toggle="modal" data-target="#cashPurchases">Cash Purchases</button>
                                        </div> --}}
                                         <div class="col-6 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="cash-purchase-filter">Cash Purchase</button>
                                        </div>

                                        <div class="col-6 mt-0">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info" id="previous-transaction-filter">Old Sales/Services</button>
                                        </div>

                                        <div class="col-6">
                                            <button class="pt-3 pb-3 main-btn btn btn-block btn-info employee-wages-btn" data-toggle="modal" data-target="#employee-wages">Wages</button>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <button type="button" class="btn btn-block btn-custom bg-danger mt-1 mb-0 " id="cancel-btn" onclick="return confirmCancel()"><i class="fa fa-close"></i> Cancel</button>
                                        </div>

                                    </div>

                                    <!-- product edit modal starts-->
                                    <div id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="modal_header" class="modal-title"></h5>
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form>
                                                        <div class="form-group">
                                                            <label>Quantity</label>
                                                            <input type="text" name="edit_qty" class="form-control numkey">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Unit Price</label>
                                                            <input type="text" name="edit_unit_price" class="form-control numkey" step="any">
                                                            <input type="hidden" name="row_no">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Unit Discount</label>
                                                            <input type="text" name="edit_discount" class="form-control numkey">
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Product Name</label>
                                                            <textarea name="edit_poduct_sale_note" class="form-control"></textarea>
                                                        </div>

                                                        {{-- <div class="form-group">
                                                            <label>Tax Rate</label>
                                                            <select name="edit_tax_rate" class="form-control selectpicker">
                                                                <option value="0">No Tax</option>
                                                            </select>
                                                        </div> --}}
                                                        <button type="button" name="update_btn" class="btn btn-primary">Update</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- product edit modal ends -->
                                    <!-- product edit modal starts-->
                                    <div id="pettyCash" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="modal_header" class="modal-title">Petty Cash / No Sale</h5>
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Description</label>
                                                        <textarea type="text" id="petty_cash_description" class="form-control"></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Amount</label>
                                                        <input type="text" id="petty_cash_amount" class="form-control" value="0">
                                                    </div>
                                                    <span id="save_petty_cash" class="btn btn-primary">Save</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- product edit modal ends -->

                                    <div id="refunds" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="modal_header" class="modal-title">Refunds</h5>
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>(Scan or enter) Inovice # / Reference # </label>
                                                        <input type="text" id="refund_reference" class="form-control" value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Amount</label>
                                                        <input type="text" id="refund_amount" class="form-control" value="0">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Refund Type</label>
                                                        <select id="refund_status" class="form-control">
                                                            <option value="Cash Refund">Cash Refund</option>
                                                            <option value="Card Refund">Card Refund</option>
                                                        </select>
                                                    </div>
                                                    <span id="save_refund" class="btn btn-primary">Save</span>

                                                    <ul id="refund_order_details"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div id="employee-wages" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="modal_header" class="modal-title">Today's Wages/Subs/Salary/Advance</h5>
                                                    <input type='hidden' id='is_already_paid_wages' value="0">
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">

                                                        <form id="employee_wages_form" method="post">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <table class="table table-bordered employee-wages-table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>#</th>
                                                                                <th>Employee Name</th>
                                                                                <th>Amount Paid</th>
                                                                                <th>Bonus</th>
                                                                                <th>Attendance</th>
                                                                                <th>Time In</th>
                                                                                <th>Time Out</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>

                                                                        </tbody>
                                                                    </table>

                                                                </div>
                                                                <div class="col-sm-4 col-md-2">
                                                                    <div class="form-group">
                                                                        <button type="submit" class="btn btn-success">Save all above</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- add customer modal starts -->
                                    <div id="addCustomer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <form class='add-instant-customer-form' name="instant_customer_form" method="POST" action="" accept-charset="UTF-8" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 id="exampleModalLabel" class="modal-title">Add Customer</h5>
                                                        <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="italic"><small>The field labels marked with * are required input fields.</small></p>

                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="customer_name">Name <span class="text-danger">*</span></label>
                                                                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required autofocus>
                                                                    <div class="invalid-feedback">
                                                                        Provide a Correct Name
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label>Gender</label>
                                                                    <select class="form-control" id='customer_gender' name="customer_gender">
                                                                        <option selected>Select Gender</option>
                                                                        <option value="M">Male</option>
                                                                        <option value="F">Female</option>
                                                                        <option value="O">Other</option>
                                                                    </select>
                                                                </div>
                                                            </div> --}}

                                                            <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="customer_phone">Phone Number</label>
                                                                    <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone Number">
                                                                    <div class="invalid-feedback">
                                                                        Provide a Correct Phone Number
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label" for="customer_email">Email  <span class="text-danger">*</span></label>
                                                                    <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email Address" required>
                                                                    <div class="invalid-feedback">
                                                                        Provide a Correct Email Address
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label>Address <span class="text-danger">*</span></label>
                                                                    <input type="text" name="customer_address" id="customer_address" placeholder="Your Address" class="form-control">
                                                                    <div id="suggesstion-box"></div>
                                                                    <div class="invalid-feedback">
                                                                        Provide a Correct Address
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="mb-3">
                                                                    <label for="customer_postcode">Post Code</label>
                                                                    <input value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code" class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if (!empty($custom_fields))
                                                            <div class="row">
                                                                @foreach ($custom_fields as $key => $cf)
                                                                    @if (!empty($cf))
                                                                        <div class="col-12 mb-3 mt-3">
                                                                            <h5>{{ $key }}</h5>
                                                                        </div>
                                                                        @foreach ($cf as $field)
                                                                            <div class="col-sm-6 col-md-3 mb-3">
                                                                                <span class="">
                                                                                    <label class="mb-1" for="custom_field_{{ $field['field_id'] }}">{{ $field['field_name'] }}</label><br>
                                                                                    @if ($field['is_text'])
                                                                                        <input type="text" class="form-control" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                                                    @else
                                                                                        <input type="checkbox" switch="success" value="1" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                                                        <label class="mb-0" for="custom_field_{{ $field['field_id'] }}" data-on-label="Yes" data-off-label="No"></label>
                                                                                    @endif

                                                                                </span>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                        <div class="row mt-1 mb-3">
                                                            <div class="col-12">
                                                                <input type="checkbox" class="" id="hear_from_us" name="hear_from_us" value="1">
                                                                <label class="" for="hear_from_us">Please select the box if you want to hear from us.</label>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <input type="hidden" name="pos" value="1">
                                                                    <input id="add-instant-customer" value="Add Customer" class="btn btn-primary">
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- add customer modal ends -->
                                    <!-- recent transaction modal starts -->
                                    <div id="recentTransaction" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="exampleModalLabel" class="modal-title">Recent Transaction
                                                        <div class="badge badge-primary">Latest 10</div>
                                                    </h5>
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <ul class="nav nav-tabs" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" href="#sale-latest" role="tab" data-toggle="tab">Sale</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" href="#recent-workshop" role="tab" data-toggle="tab">Workshop</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" href="#draft-latest" role="tab" data-toggle="tab">Draft</a>
                                                        </li>
                                                    </ul>
                                                    <div class="tab-content">
                                                        <div role="tabpanel" class="tab-pane show active" id="sale-latest">
                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date</th>
                                                                            <th>Reference</th>
                                                                            <th>Workshop Job</th>
                                                                            <th>Customer</th>
                                                                            <th>Grand Total</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div role="tabpanel" class="tab-pane show" id="recent-workshop">
                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date</th>
                                                                            <th>Reference</th>
                                                                            <th>Workshop Job</th>
                                                                            <th>Customer</th>
                                                                            <th>Grand Total</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div role="tabpanel" class="tab-pane fade" id="draft-latest">
                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date</th>
                                                                            <th>Reference</th>
                                                                            <th>Workshop Job</th>
                                                                            <th>Customer</th>
                                                                            <th>Grand Total</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- recent transaction modal Ends -->
                                    <!-- Cam Barcode modal Starts -->
                                    <div id="camBarcode" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
                                        <div role="document" class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 id="exampleModalLabel" class="modal-title">Cam Barcode Scanner </h5>
                                                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div id="camera-area"></div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Cam Barcode modal Ends -->
                                </div>
                                <!-- Right POS Area Ends -->
                            </div>
                            <!-- Main Row Ends-->

                    </div>
                </section>
            </div>
        </div>
        <script src="/assets/pos/js/pos.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>


        @if ($roles->is_pos_multi_warehouse || $roles->is_admin)
            <script type="text/javascript">
                    get_customers({{$settings->warehouse}});
                    get_services({{$settings->warehouse}});
                    recent_draft({{$settings->warehouse}});
                    recent_sale({{$settings->warehouse}});
            </script>
        @else
            <script type="text/javascript">
                get_customers({{$warehouse}});
                get_services({{$warehouse}});
                recent_draft({{$warehouse}});
                recent_sale({{$warehouse}});
            </script>
        @endif

        <script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    </body>
    <div id="printable">
    </div>
</html>
