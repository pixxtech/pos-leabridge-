<?php 
    use App\Models\PosOrderAccount;
?>
@extends('admin.app')
@if(!empty($selected_warehouses_names) && !empty($start) && !empty($end))
    @section('title', $selected_warehouses_names.' Invoice VAT Report '.$start.' - '.$end)
@elseif(empty($selected_warehouses_names) && !empty($start) && !empty($end))
    @section('title', 'All Shops Invoice VAT Report '.$start.' - '.$end)
@else
    @section('title', 'Shops Invoice VAT Report')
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
                            <h4 class="mb-0">Invoice VAT Report</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Invoice VAT Report</li>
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
                                <h4 class="card-title">Invoice VAT Report</h4>
                                <form class="needs-validation" novalidate action="{{route('reports.invoice.vat.report')}}" method="post">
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
                                                            <input type="date" class="form-control" name="start_date" value="{{ isset($start) ? $start : date('Y-m-d', strtotime('today -1 month')) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <input type="date" class="form-control" name="end_date" value="{{ isset($end) ? $end : date('Y-m-d', strtotime('today')) }}" required>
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

                @if (!empty($sales))
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                                <div class="card-header">
                                    <h4 class="card-title">
                                        @if(!empty($selected_warehouses_names))
                                        {{$selected_warehouses_names}}
                                        @endif
                                        Invoice VAT
                                        
                                    </h4>
                                </div>

                                <div class="card-body">
                                    <table id="datatable-buttons" class="table table-bordered dt-responsive stripe row-border order-column" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th style="min-width:150px;">Date</th>
                                                <th>Invoice #</th>
                                                <th>Shop</th>
                                                <th>Invoice Amount</th>
                                                <th>Gross Amount</th>
                                                <!--<th>VAT</th>-->
                                                <th>VAT</th>
                                                <!--<th>Ex Value</th>-->
                                                <th>EX Val</th>
                                                <th>Cash</th>
                                                <th>Card</th>
                                                <th>PartEx</th>
                                                <th>Bank</th>
                                                <th>Others</th>
                                                <th>Used Bike</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total_invoice = 0;
                                                $total_gross = 0;
                                                $total_vat = 0;
                                                $total_ex = 0;
                                                $total_cash = 0;
                                                $total_card = 0;
                                                $total_partex = 0;
                                                $total_bank = 0;
                                                $total_other = 0;
                                            @endphp
                                            @foreach ($sales as $s)
                                                <tr>
                                                   @php
                                                        $ex_value = $s['grand_total'];
                                                        $vat = 0;
                                                        if(!$s['contains_old_bike']){
                                                            $ex_value = $s['grand_total'] / (1 + $vat_tax);
                                                            $vat = $s['grand_total'] - $ex_value;
                                                        }
                                                        
                                                        $total_invoice += $s['grand_total'];
                                                        $total_gross += $s['grand_total'];
                                                        $total_vat += $s["calculated_total_vat"];
                                                        $total_ex += $s["calculated_ex_value"];
                                                   @endphp
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td  style="min-width:150px;">{{date('d/m/Y', strtotime($s['order_completed_date']))}}</td>
                                                    <td><a target="_blank" href="/admin/sales/detail-orders-list?order_ids={{$s['order_id']}}&warehouse={{$s['warehouse_id']}}">{{$s['invoice_no']}}</a></td>
                                                    <td>{{$s['warehouse_name']}}</td>
                                                    <td>{{number_format($s['grand_total'], 2)}}</td>
                                                    <td>{{number_format($s['grand_total'], 2)}}</td>
                                                    <!--<td>{{number_format($vat, 2)}}</td>-->
                                                    <td>{{number_format($s["calculated_total_vat"], 2)}}</td>
                                                    <!--<td>{{number_format($ex_value, 2)}}</td>-->
                                                    <!--<td>{{number_format(($s['grand_total'] - $s["calculated_total_vat"]), 2)}}</td>-->
                                                    <td>{{number_format(($s["calculated_ex_value"]), 2)}}</td>
                                                    @php
                                                        $splits = PosOrderAccount::split_transactions_into_methods($s['order_id']);
                                                    @endphp
                                                    <td>
                                                        @php
                                                        if(!empty($splits['Cash'])){
                                                            echo $splits['Cash'];
                                                            $total_cash += $splits['Cash'];
                                                        }
                                                        @endphp
                                                    </td>
                                                    <td>
                                                        @php
                                                        if(!empty($splits['Card'])){
                                                            echo $splits['Card'];
                                                            $total_card += $splits['Card'];
                                                        }
                                                        @endphp
                                                    </td>
                                                    <td>
                                                        @php
                                                        if(!empty($splits['Part-ex'])){
                                                            echo $splits['Part-ex'];
                                                            $total_partex += $splits['Part-ex'];
                                                        }
                                                        @endphp
                                                    </td>
                                                    <td>
                                                        @php
                                                        if(!empty($splits['Bank'])){
                                                            echo $splits['Bank'];
                                                            $total_bank += $splits['Bank'];
                                                        }
                                                        @endphp
                                                    </td>
                                                    <td>
                                                        @php
                                                                foreach($splits as $m => $amount){
                                                                if($m != 'Cash' && $m != 'Card' && $m != 'Bank' && $m != 'Part-ex'){
                                                                    echo "<br><b>" . $m . ":</b> " . $amount;
                                                                    $total_other += $amount;
                                                                    }
                                                                }
                                                        @endphp
                                                    </td>
                                                    <td>{{$s['contains_old_bike']}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><b>Total</b></td>
                                                <td>{{number_format($total_invoice, 2)}}</td>
                                                <td>{{number_format($total_gross, 2)}}</td>
                                                <td>{{number_format($total_vat, 2)}}</td>
                                                <td>{{number_format($total_ex, 2)}}</td>
                                                <td>{{number_format($total_cash, 2)}}</td>
                                                <td>{{number_format($total_card, 2)}}</td>
                                                <td>{{number_format($total_partex, 2)}}</td>
                                                <td>{{number_format($total_bank, 2)}}</td>
                                                <td>{{number_format($total_other, 2)}}</td>
                                            </tr>
                                        </tfoot>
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
                    
                    var table = $(win.document.body).find( 'table' );
                    $("tfoot").clone().appendTo(table);
                }
            }
            ],
                "pageLength": 50,
                fixedColumns: true,
                // "order": [[ 1, "asc" ]],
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

