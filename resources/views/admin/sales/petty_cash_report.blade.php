<?php
    use App\Models\Product;
    use App\Models\Settings;
    use App\Models\Warehouse;
?>
@extends('admin.app')
@section('title', 'Petty Cash Report '.date('d/m/Y', strtotime($start_date)).'-'.date('d/m/Y', strtotime($end_date))." ".$warehouse['warehouse_name'])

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
                            <h4 class="mb-0">Petty Cash Report</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Petty Cash Report</li>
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
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5>Search Criteria</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('petty.cash.report')}}" method="POST">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Shop</label>
                                                            <select class="form-control select2" name="warehouse" id="warehouse" {{old('warehouse')}}>
                                                                <option value="0" >All Shops</option>
                                                                @foreach ($warehouses as $war)
                                                                    <option value="{{$war['id']}}" {{($warehouse['id'] == $war['id']) ? 'selected' : ''}} >{{$war['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date</label>
                                                            <input type="date" class="form-control" name="start_date" value="{{ isset($start_date) ? $start_date : date('Y-m-d', strtotime('today')) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <input type="date" class="form-control" name="end_date" value="{{ isset($end_date) ? $end_date : date('Y-m-d', strtotime('today')) }}" required>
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
                            <div class="card-body">
                                <h4 class="card-title">Sales {{date('d/m/Y', strtotime($start_date))}} - {{date('d/m/Y', strtotime($end_date))}}</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Invoice #</th>
                                        <th>Description</th>
                                        <th>Biller</th>
                                        @if($is_admin)
                                        <th>Warehouse</th>
                                        @endif
                                        <th>Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_orders as $or)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{date("d/m/Y h:i A", strtotime($or['order_date']))}}</td>
                                                <td>{{$or['invoice_no']}} <br>{{$or['ref_no']}}</td>
                                                <td>
                                                    {{$or['is_general_title']}}
                                                </td>
                                                <td>{{$or['first_name'].' '.$or['last_name']}}</td>
                                                @if($is_admin)
                                                <td>{{$or['warehouse_name']}}</td>
                                                @endif
                                                <td>{{$settings["currency"].$or['grand_total']}}</td>
                                            </tr>
                                        @endforeach
                                         <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            @if($is_admin)
                                            <td></td>
                                            @endif
                                            <td class="text-bold">Grand Total</td>
                                            <td class="text-bold">{{$settings["currency"].$grand_total}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                @else
                <div class="alert alert-warning">
                    No Petty Cash were found.
                </div>
                @endif


            </div>
            <!-- container-fluid -->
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
$(document).on('click', '.delete-order', function(e){
    var delete_order = confirm('Do you want to delete the order. (This process is irreversible)');
    if(delete_order == false){
        e.preventDefault();
    }
});
    $(document).ready(function(){
        $("#datatable").DataTable(),
            $("#datatable-buttons").DataTable({
                ordering: false,
                lengthChange:!1,
                buttons:["csv","excel","pdf",
                {
                extend: 'print',
                text: 'Print',
                autoPrint: false,
                customize: function ( win ) {
                    $(win.document.body)
                        .css( {"max-width":"210mm", "font-size":"0.6rem", "padding":"10px"})
                        .prepend(
                            '<img src="{{url('/')}}/storage/{{$settings->admin_logo_dark}}" style="opacity:0.1; position:fixed; top:50%; left:50%; width:70%; transform: translate(-50%, -50%);" />'
                        );
                    $(win.document.body).find( 'table' )
                        .addClass( 'compact' ).removeClass('nowrap')
                        .css( {'font-size': 'inherit', 'width' : '100%'} );
                    $(win.document.body).find( 'h1' )
                        .css( {'font-size': '1rem'} );

                    $(win.document.body).find( 'table thead' )
                        .addClass( 'alert-info' );
                        let foot = $("#datatable-buttons").find('tfoot')[0].outerHTML;
                        
                    $(win.document.body).find( 'table ').append(foot)
                    $(win.document.body).find( 'table th td').each(()=>{
                        //$(this).removeAttr('style')
                    })
                }
            }
            ],
                "pageLength": 100,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection
