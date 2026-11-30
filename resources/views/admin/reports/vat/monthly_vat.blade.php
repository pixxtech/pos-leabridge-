<?php 
    use App\Models\PosOrderAccount;
?>
@extends('admin.app')
@if(!empty($warehouse_details) && !empty($month))
    @section('title', $warehouse_details['warehouse_name'].' Monthly VAT Report '.$month)
@elseif(empty($warehouse_details) && !empty($month))
    @section('title', 'All Shops Monthly VAT Report '.$month)
@else
    @section('title', 'All Shops Monthly VAT Report')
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
                            <h4 class="mb-0">Monthly VAT Report</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Monthly VAT Report</li>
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
                                <h4 class="card-title">Monthly VAT Report</h4>
                                <form class="needs-validation" novalidate action="{{route('reports.monthly.vat.report')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">All</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}}>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Month</label>
                                                <div class="input-group" id="datepicker4">
                                                    <input type="text" class="form-control" name="month" value="@if(old('month')){{old('month')}}@else{{$current_month}}@endif" data-date-container='#datepicker4' data-provide="datepicker"
                                                    data-date-format="MM yyyy" data-date-min-view-mode="1" placeholder="Select">
                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Percentage for Cash Sales</label>
                                                <input type='text' name='percentage_sales' class="form-control" value='10' min='0' max='100'>
                                            </div>
                                        </div>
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
                                    <h4 class="card-title">Monthly VAT</h4>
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
                                                <th>VAT</th>
                                                <th>Ex Value</th>
                                                <th>Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total_invoice = 0;
                                                $total_gross = 0;
                                                $total_vat = 0;
                                                $total_ex = 0;
                                            @endphp
                                            @foreach ($sales as $s)
                                                <tr>
                                                   @php
                                                        $ex_value = $s['grand_total'] / (1 + $vat_tax);
                                                        $vat = $s['grand_total'] - $ex_value;
                                                        $total_invoice += $s['grand_total'];
                                                        $total_gross += $s['grand_total'];
                                                        $total_vat += $vat;
                                                        $total_ex += $ex_value;
                                                   @endphp
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td  style="min-width:150px;">{{date('d/m/Y', strtotime($s['created_at']))}}</td>
                                                    <td>{{$s['invoice_no']}}</td>
                                                    <td>{{$s['warehouse_name']}}</td>
                                                    <td>{{number_format($s['grand_total'], 2)}}</td>
                                                    <td>{{number_format($s['grand_total'], 2)}}</td>
                                                    <td>{{number_format($vat, 2)}}</td>
                                                    <td>{{number_format($ex_value, 2)}}</td>
                                                    <td>
                                                        @php
                                                            if($s['amount_split']){
                                                                $splits = PosOrderAccount::split_transaction_by_order_id($s['order_id']);
                                                                foreach($splits as $sp){
                                                                    echo "<br><b>" . $sp['entry_type'] . ":</b> " . $sp['amount'];
                                                                }
                                                            }else{
                                                                echo $s['payment_method'];
                                                            }
                                                        @endphp
                                                    </td>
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
                                                <td></td>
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
                "order": [[ 1, "asc" ]],
                {{-- "ordering": false --}}

            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
    });
    $(document).keydown(function(e){
        console.log(e);
        console.log(e.which);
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

