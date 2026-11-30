<?php 
    use App\Models\PosOrderAccount;
?>
@extends('admin.app')
@if(!empty($selected_warehouses_names) && !empty($start) && !empty($end))
    @section('title', $selected_warehouses_names.' Sales Summary Report '.$start.' - '.$end)
@elseif(empty($selected_warehouses_names) && !empty($start) && !empty($end))
    @section('title', 'All Shops Sales Summary Report '.$start.' - '.$end)
@else
    @section('title', 'Sales Summary Report')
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
                            <h4 class="mb-0">Sales  Summary Report</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Sales Summary Report</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row no-print">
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
                                <h4 class="card-title">Sales Summary Report</h4>
                                <form class="needs-validation" novalidate action="{{route('reports.vat.summary.report')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse[]" id="warehouse" multiple="multiple">
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}}  {{(in_array($warehouse['id'], $selected_warehouses)) ? 'selected' : ''}}>
                                                            {{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                       <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date</label>
                                                            <input type="date" class="form-control" name="start_date" value="{{ isset($start_date) ? $start_date : date('Y-m-d', strtotime('today -1 month')) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <input type="date" class="form-control" name="end_date" value="{{ isset($end_date) ? $end_date : date('Y-m-d', strtotime('today')) }}" required>
                                                        </div>
                                                    </div>
                                        <!--<div class="col-sm-6">-->
                                        <!--    <div class="mb-3">-->
                                        <!--        <label class="form-label">Percentage for Cash Sales</label>-->
                                        <!--        <input type='text' name='percentage_sales' class="form-control" value='10' min='0' max='100'>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Load Report</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <style>

                .table-bordered{
                    border: 1px solid #000!important;
                }
                .{
                    color:#fff;
                }
                footer{
                    display:none;
                }
                table{
                    page-break-inside:avoid;
                }
                td{
                    text-align:center;
                }
                th{
                    font-weight:700!important;
                    padding-left: 10px!important;
                    padding-right: 10px!important;
                }
                
                @media print{
                    .no-print{
                        display:none;
                    }
                
                    .print.col{
                        width:100%;
                    }
                }
                
                .print{
                    font-size:7pt;
                }
                .alert{
                    display:none;
                }
                tr td:first-child{
                    text-align: left;
                    font-weight: bold;
                    min-width: 150px;
                }
                </style>
                

                @if (!empty($report_data))
                
                <table id="datatable-buttons" class="table table-bordered dt-responsive stripe row-border order-column" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>Group Sales and Cash Deposits</th>
                            @for($i = 0; $i < count($report_data); $i++)
                            <th colspan="2"></th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-bold">
                            <td>Tenure {{$start}} to {{$end}}</td>
                            @for($i = 0; $i < count($report_data); $i++)
                            <td colspan="2"></td>
                            @endfor
                        </tr>
                        <tr>
                            <td style="min-width:150px;text-align:left;">Details</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{$r['warehouse_name']}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Bikes Sold (New)</td>
                            @foreach($report_data as $r)
                            <td><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['new_bikes_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['new_bike'], 2)}}</a></td>
                            <td>{{$r["total_new_bikes_sold"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Bikes Sold (2nd Hand)</td>
                            @foreach($report_data as $r)
                            <td><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['old_bikes_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['old_bike'], 2)}}</a></td>
                            <td>{{$r["total_old_bikes_sold"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Helmets Sold (New)</td>
                            @foreach($report_data as $r)
                            <td><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['new_hemlet_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['new_helmets_sold'], 2)}}</a></td>
                            <td>{{$r["total_new_helmets_sold"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Helmets Sold (2nd Hand)</td>
                            @foreach($report_data as $r)
                            <td><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['old_hemlet_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['old_helmets_sold'], 2)}}</a></td>
                            <td>{{$r["total_old_helmets_sold"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Bikes Services</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['services'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Part (New)</td>
                            @foreach($report_data as $r)
                            <td>{{number_format($r['new_parts'], 2)}}</td>
                            <td>{{$r["new_parts_count"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Part (2nd Hand)</td>
                            @foreach($report_data as $r)
                            <td>{{number_format($r['old_parts'], 2)}}</td>
                            <td>{{$r["old_parts_count"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Accessories (New)</td>
                            @foreach($report_data as $r)
                            <td>{{number_format($r['new_accessories'], 2)}}</td>
                            <td>{{$r["new_accessories_count"]}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Accessories (2nd Hand)</td>
                            @foreach($report_data as $r)
                            <td>{{number_format($r['old_accessories'], 2)}}</td>
                            <td>{{$r["old_accessories_count"]}}</td>
                            @endforeach
                        </tr>
                        
                        <tr>
                            <td style="min-width:150px;">Total Sale</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['total_sale'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Cash Sale</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['cash_sale'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Card Sale</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['card_sale'], 2)}}</td>
                            @endforeach
                        </tr>
                        
                        <tr>
                            <td></td>
                            @for($i = 0; $i < count($report_data); $i++)
                            <td colspan="2"></td>
                            @endfor
                        </tr>
                        <tr>
                            <td>Cash/Card Expenses</td>
                            @for($i = 0; $i < count($report_data); $i++)
                            <td colspan="2"></td>
                            @endfor
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Cash Refund</td>
                            @foreach($report_data as $r)
                            <td colspan="2"><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['cash_refund_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['cash_refund'], 2)}}</a></td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Card Refund</td>
                            @foreach($report_data as $r)
                            <td colspan="2"><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['card_refund_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['card_refund'], 2)}}</a></td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Part Exchange</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['part_ex'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Cash Purchase</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['cash_purchase'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Card Purchase</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['card_purchase'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Employee Wages</td>
                            @foreach($report_data as $r)
                            <td colspan="2">{{number_format($r['total_wages'], 2)}}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td style="min-width:150px;">Other Expenses</td>
                            @foreach($report_data as $r)
                            <td colspan="2"><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$r['cash_withdraw_orders']}}&warehouse={{$r['warehouse_id']}}">{{number_format($r['cash_withdraw'], 2)}}</a></td>
                            @endforeach
                        </tr>
                        
                    </tbody>
                </table>
                
                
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
                    
                    var table = $(win.document.body).find( 'table' );
                    $("tfoot").clone().appendTo(table);
                }
            }
            ],
                "pageLength": 50,
                fixedColumns: true,
                "order": [[ 1, "asc" ]],
                "ordering": false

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

