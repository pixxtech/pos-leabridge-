<?php
    use App\Models\PosOrders;
    use App\Models\PosOrderAccount;
    use App\Models\PosOrderProducts;
    use App\Models\SalaryAccount;
    use Illuminate\Support\Facades\DB;
?>
@extends('admin.app')
@if(isset($warehouse_name) && isset($start))
    @section('title', $warehouse_name.' Summary '.date('d-m-Y', strtotime($start)).' - '.date('d-m-Y', strtotime($end)))
@else
    @section('title', 'Monthly Summary')
@endif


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
                            <h4 class="mb-0">Monthly Summary</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Monthly Summary</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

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
                        <div class="card pb-5">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Summary</h4>
                                <form class="needs-validation" novalidate action="{{route('reports.monthly.daysheet.summary')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if($warehouse_name == $warehouse['warehouse_name']) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date</label>
                                                            <div class="input-group" id="datepicker4">
                                                                <input type="date" class="form-control" name="start_date" value="{{ isset($start) ? date('Y-m-d', strtotime($start)) : date('Y-m-d', strtotime('today -1 month')) }}" required>


                                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <div class="input-group" id="datepicker4">
                                                                <input type="date" class="form-control" name="end_date" value="{{ isset($end) ? date('Y-m-d', strtotime($end)) : date('Y-m-d', strtotime('today')) }}" required>


                                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                    </div>                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Load Daysheets</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!empty($dates))
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                                <div class="card-header">
                                    <h4 class="card-title">Monthly Summary</h4>
                                </div>

                                <div class="card-body">
                                    <table id="datatable-buttons" class="table table-bordered table-striped dt-responsive stripe row-border order-column" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th style="min-width:150px;">Date</th>
                                            <th>Cash Sale</th>
                                            <th>Part X</th>
                                            <th>Total Cash</th>
                                            <th>Bank Transfer</th>
                                            <th>Repair Voucher</th>
                                            <th>Paypal</th>
                                            <th>Workshop</th>
                                            <th>Cycle Scheme</th>
                                            <th>C3</th>
                                            <th>Total Card Sale</th>
                                            <th>Total Sale</th>
                                            <th>Bank Refund</th>
                                            <th>Cash Refund</th>
                                            <th>Card Refund</th>
                                            <th>Net Sales</th>
                                            <th>Difference</th>
                                            <th>Services</th>
                                            <th>New Parts</th>
                                            <th>New Accessories</th>
                                            <th>Secondhand Parts</th>
                                            <th>Secondhand Accessories</th>
                                            <th>Cash Purchase</th>
                                            <th>Cash Purchase By Card</th>
                                            <th>New Cycles</th>
                                            <th>Secondhand Cycles</th>
                                            <th>No. of New Cycles</th>
                                            <th>No. of Secondhand Cycles</th>
                                            <th>Wages</th>
                                            <th>Non Production Expenses</th>
                                            <th>Less/Excess</th>
                                            <th>Envelope Amount</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($dates as $date)
                                                <tr>
                                                    @php
                                                            $report_date = $date->format('Y-m-d');
                                                        //$d = DB::table('pos_register_timing AS pt')->join('daysheet AS d', 'd.daysheet_id', 'pt.daysheet_id')->where('pt.warehouse_id', $warehouse_id)->whereDate('pt.opening_time', $report_date)->first();
                                                        //if($d){
                                                            $cash_sale = PosOrderAccount::get_all_sales_by_payment_type($warehouse_id, $report_date, 'cash', true);
                                                            $partex = PosOrderAccount::get_all_sales_by_payment_type($warehouse_id, $report_date, 'part-ex', true);
                                                            $total_cash = $cash_sale + $partex;
                                                            $bank_deposit = PosOrderAccount::get_all_sales_by_payment_type($warehouse_id, $report_date, 'Deposit', true);

                                                            $repair_voucher = 0;

                                                            $paypal = PosOrderAccount::get_all_sales_by_payment_type($warehouse_id, $report_date, 'paypal', true);
                                                            $workshop = PosOrderAccount::get_workshop_method_sales($warehouse_id, $report_date, true);

                                                            $cycle_scheme = 0;

                                                            $card_sale = PosOrderAccount::get_all_sales_by_payment_type($warehouse_id, $report_date, 'card', true);
                                                            $total_card = $card_sale + $cycle_scheme;
                                                            $total_sale = PosOrders::get_all_sales($warehouse_id, $report_date, 'all', true);
                                                            $bank_refund = 0;
                                                            $cash_refund = PosOrderAccount::get_all_refunds($warehouse_id, $report_date, 'cash', true);
                                                            $card_refund = PosOrderAccount::get_all_refunds($warehouse_id, $report_date, 'card', true);

                                                            $net_sale = $total_sale - $cash_refund - $card_refund - $partex - $paypal - $bank_refund;

                                                            $services = PosOrders::get_all_sales($warehouse_id, $report_date, 'workshop', true);
                                                            $new_parts = PosOrderProducts::get_sales_by_product_type($warehouse_id, $report_date, 'parts', 'new', true);
                                                            $old_parts = PosOrderProducts::get_sales_by_product_type($warehouse_id, $report_date, 'parts', 'old', true);
                                                            $new_accessories = PosOrderProducts::get_sales_by_product_type($warehouse_id, $report_date, 'accessories', 'new', true);
                                                            $old_accessories = PosOrderProducts::get_sales_by_product_type($warehouse_id, $report_date, 'accessories', 'old', true);
                                                            $cash_purchase = PosOrderAccount::get_all_cash_purchase($warehouse_id, $report_date, 'cash', true);
                                                            $card_cash_purchase = PosOrderAccount::get_all_cash_purchase($warehouse_id, $report_date, 'card', true);

                                                            $bike_deposits = PosOrderAccount::get_bikes_total_deposits($warehouse_id, $report_date);
                                                            $new_bikes = PosOrderAccount::get_bike_sales_amount($warehouse_id, $report_date, 'new') + $bike_deposits['new_bikes'] + $bike_deposits['combine_bikes'];
                                                            $old_bikes = PosOrderAccount::get_bike_sales_amount($warehouse_id, $report_date, 'old') + $bike_deposits['old_bikes'];
                                                            $total_new_bikes = PosOrderProducts::get_total_new_bikes_sold($warehouse_id, $report_date, true);
                                                            $total_old_bikes = PosOrderProducts::get_total_old_bikes_sold($warehouse_id, $report_date, true);
                                                            $wages = SalaryAccount::get_all_employee_wages($warehouse_id, $report_date, 'all', true);

                                                            $difference = $total_sale - $services - $new_parts - $old_parts - $new_accessories - $old_accessories - $new_bikes - $old_bikes;

                                                            $expenses = PosOrderAccount::get_cash_withdraws($warehouse_id, $report_date, true);
                                                            $less = 0;

                                                            $envelope = ($cash_sale - $cash_purchase - $expenses - $wages - $cash_refund);

                                                    @endphp
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td  style="min-width:150px;">{{date('D, M d, Y', strtotime($report_date))}}</td>
                                                    <td>{{number_format($cash_sale, 2)}}</td>
                                                    <td>{{number_format($partex, 2)}}</td>
                                                    <td>{{number_format($total_cash, 2)}}</td>
                                                    <td>{{number_format($bank_deposit, 2)}}</td>
                                                    <td>{{number_format($repair_voucher, 2)}}</td>
                                                    <td>{{number_format($paypal, 2)}}</td>
                                                    <td>{{number_format($workshop, 2)}}</td>
                                                    <td>{{number_format($cycle_scheme, 2)}}</td>
                                                    <td>{{number_format($card_sale, 2)}}</td>
                                                    <td>{{number_format($total_card, 2)}}</td>
                                                    <td>{{number_format($total_sale, 2)}}</td>
                                                    <td>{{number_format($bank_refund, 2)}}</td>
                                                    <td>{{number_format($cash_refund, 2)}}</td>
                                                    <td>{{number_format($card_refund, 2)}}</td>
                                                    <td>{{number_format($net_sale, 2)}}</td>
                                                    <td>{{number_format($difference, 2)}}</td>
                                                    <td>{{number_format($services, 2)}}</td>
                                                    <td>{{number_format($new_parts, 2)}}</td>
                                                    <td>{{number_format($new_accessories, 2)}}</td>
                                                    <td>{{number_format($old_parts, 2)}}</td>
                                                    <td>{{number_format($old_accessories, 2)}}</td>
                                                    <td>{{number_format($cash_purchase, 2)}}</td>
                                                    <td>{{number_format($card_cash_purchase, 2)}}</td>
                                                    <td>{{number_format($new_bikes, 2)}}</td>
                                                    <td>{{number_format($old_bikes, 2)}}</td>
                                                    <td>{{$total_new_bikes}}</td>
                                                    <td>{{$total_old_bikes}}</td>
                                                    <td>{{number_format($wages, 2)}}</td>
                                                    <td>{{number_format($expenses, 2)}}</td>
                                                    <td>{{number_format($less, 2)}}</td>
                                                    <td>{{$envelope}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                        </div>

                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
@endsection


@section('extra-scripts')

<script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="/assets/libs/jszip/jszip.min.js"></script>
<script src="/assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="/assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<!-- Responsive examples -->
<script src="/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<script>
    $(document).ready(function(){
        $("#datatable").DataTable({
            "sScrollX": '100%'
        }),
        $("#datatable-buttons").DataTable({
                scrollX:        true,
                scrollY:        "70vh",
                deferRender:    true,
                scroller:       true,
                responsive:     false,
                scrollCollapse: true,
                paging:         false,
                fixedColumns:   {
                    left: 2,
                    right: 1
                },
                lengthChange:!1,
                buttons:["csv","excel",

                {
                extend: 'print',
                text: 'Print',
                autoPrint: false,
                customize: function ( win ) {
                    $(win.document.body)
                        .css( 'font-size', '10pt' )
                        .prepend(
                            '<img src="{{url('/')}}/storage/{{$settings->admin_logo_dark}}" style="opacity:0.1; position:fixed; top:50%; left:50%; width:70%; transform: translate(-50%, -50%);" />'
                        );

                    $(win.document.body).find( 'table' )
                        .addClass( 'compact' ).removeClass('nowrap')
                        .css( {'font-size': 'inherit', 'width' : '100%'} );

                    $(win.document.body).find( 'table thead' )
                        .addClass( 'alert-info' );
                }
            }
            ],
                "pageLength": 50,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>

<style>
    td,th{
        text-align:center;
    }
    th.sunday, td.sunday{
        background-color:#b1e6d3;
    }
    th.absent, td.absent{
        background-color:#f1dada;
    }

    th.holiday, td.holiday{
        background-color:#b1cbff;
    }
</style>
@endsection

