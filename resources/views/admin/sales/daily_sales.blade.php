<?php
    use App\Models\Product;
    use App\Models\Settings;
    use App\Models\Warehouse;
?>
@extends('admin.app')
@section('title', 'Daily Sales List')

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
                            <h4 class="mb-0">Daily Sales List</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Daily Sales List</li>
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
                                <h5>Search Sales</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('view.day.sales')}}" method="POST">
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
                                                            <label class="form-label">Sales Type</label>
                                                            <select class="form-control select2" name="sale_type">
                                                                <option value="0">All</option>
                                                                @foreach ($sale_types as $st)
                                                                    <option value="{{$st->id}}">{{$st->status_title}}</option>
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
                            <div class="card-body">
                                <h4 class="card-title">Sales - {{date('d-m-Y', strtotime($sale_date))}}</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Reference</th>
                                        <th>Invoice #</th>
                                        <th>Biller</th>
                                        <th>Customer</th>
                                        <th>Order Status</th>
                                        <th>Service</th>
                                        <th>Payment Method</th>
                                        <th>Grand Total</th>
                                        <th>Paid Amount</th>
                                        <th>Is Sale</th>
                                        @if($is_admin)
                                        <th>Warehouse</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_orders as $or)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$or['ref_no']}}</td>
                                                <td>{{$or['invoice_no']}}</td>
                                                <td>{{$or['first_name'].' '.$or['last_name']}}</td>
                                                <td>
                                                    @if ($or['customer_id'] == '0' || $or['customer_id'] < 0)
                                                        Walking Customer
                                                    @else
                                                        Regular Customer
                                                    @endif
                                                </td>
                                                <td>{{$or['status_title']}}</td>
                                                <td>{{$or['workshop_job'] ? 'Yes' : '---'}}</td>
                                                <td>{{$or['payment_method']}}</td>
                                                <td>{{$or['grand_total']}}</td>
                                                <td>{{$or['paid_amount']}}</td>
                                                <td>{{$or['is_sale']}}</td>
                                                @if($is_admin)
                                                <td>{{$or['warehouse_name']}}</td>
                                                @endif
                                                <td>
                                                    <a href="{{route('sales.invoice', $or['order_id'])}}" class="btn btn-info btn-sm" target="_blank"><span class="fa fa-print"></span></a>
                                                    @if($is_admin)
                                                        <a href="{{route('pos.delete.order', $or['order_id'])}}" class="btn btn-danger btn-sm delete-order" onclick="return confirm('Are you sure you want to Delete this order?');"><span class="fa fa-times"></span></a>
                                                    @endif
                                                    {{-- <a href="#" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                         --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                @else
                <div class="alert alert-warning">
                    No Orders were found.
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
                lengthChange:!1,buttons:["csv","excel","pdf",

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
                "pageLength": 100,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection
