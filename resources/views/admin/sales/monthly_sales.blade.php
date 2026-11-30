@extends('admin.app')
@if(isset($warehouse_name) && isset($start))
    @section('title', $warehouse_name.' Sales '.date('d/m/Y', strtotime($start)).' - '.date('d/m/Y', strtotime($end)))
@else
    @section('title', 'Monthly Sales')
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
                            <h4 class="mb-0">Monthly Sales List</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Monthly Sales List</li>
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
                    <div class="col-xl-12" @if (empty($all_orders)) style='min-height:100vh;'@endif>
                        <div class="card">
                            <div class="card-body">
                                <h5>Search Sales</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('view.monthly.sales')}}" method="post">
                                                @csrf
                                                <div class="row">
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
                                                    </div>

                                                    @if($is_admin)
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Warehouse</label>
                                                            <select class="form-control select2" name="warehouse">
                                                                <option value="">Select</option>
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}" @if($warehouse_name == $warehouse['warehouse_name']) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </div>
                                                    @endif

                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Type</label>
                                                            <select class="form-control select2" name="type">
                                                                <option value="" {{($type == "" ? "selected" : "")}}>Select</option>
                                                                <option value="Cash" {{($type == "Cash" ? "selected" : "")}}>Cash</option>
                                                                <option value="Card" {{($type == "Card" ? "selected" : "")}}>Card</option>
                                                                <option value="Cash Purchase" {{($type == "Cash Purchase" ? "selected" : "")}}>Cash Purchase</option>
                                                                <option value="Card Purchase" {{($type == "Card Purchase" ? "selected" : "")}}>Card Purchase</option>
                                                                <option value="Cash Refund" {{($type == "Cash Refund" ? "selected" : "")}}>Cash Refund</option>
                                                                <option value="Card Refund" {{($type == "Card Refund" ? "selected" : "")}}>Card Refund</option>
                                                                <option value="Cash Withdraw" {{($type == "Cash Withdraw" ? "selected" : "")}}>Petty Cash</option>
                                                                <option value="Deposit" {{($type == "Deposit" ? "selected" : "")}}>Deposit</option>
                                                                <option value="Part Ex" {{($type == "Part Ex" ? "selected" : "")}}>Part Ex</option>
                                                                <option value="Paypal" {{($type == "Paypal" ? "selected" : "")}}>Paypal</option>
                                                                <option value="Workshop" {{($type == "Workshop" ? "selected" : "")}}>Workshop</option>
                                                            </select>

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
                                <h4 class="card-title">{{$warehouse_name}} Sales {{date('d/m/Y', strtotime($start))}} - {{date('d/m/Y', strtotime($end))}}</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        {{-- <th>Reference</th> --}}
                                        <th>Invoice #</th>
                                        <th>Biller</th>
                                        <th>Workshop</th>
                                        <th>Order Status</th>
                                        <th>Payment Method</th>
                                        <th>Grand Total</th>
                                        <th>Paid</th>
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
                                                <td>{{date("d/m/Y", strtotime($or['created_at']))}}</td>
                                                {{-- <td>{{$or['ref_no']}}</td> --}}
                                                <td>{{$or['invoice_no']}}</td>
                                                <td>{{$or['first_name'].' '.$or['last_name']}}</td>
                                                <td>
                                                    @if($or['workshop_job_id'] != '0')
                                                        Yes
                                                    @endif
                                                </td>
                                                <td>{{$or['status_title']}}</td>
                                                <td>{{$or['payment_method']}}</td>
                                                <td>{{$or['grand_total']}}</td>
                                                <td>{{$or['paid_amount']}}</td>
                                                @if($is_admin)
                                                <td>{{$or['warehouse_name']}}</td>
                                                @endif
                                                <td>
                                                    <a href="{{route('sales.invoice', $or['order_id'])}}" class="btn btn-info btn-sm" target="_blank"><span class="fa fa-eye"></span></a>
                                                    @if($or['status_title'] == 'Draft')
                                                        <a href="#" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    @endif
                                                    @if($is_admin)
                                                        <a href="{{route('pos.delete.order', $or['order_id'])}}" class="btn btn-danger btn-sm delete-order" onclick="return confirm('Are you sure you want to Delete this order?');"><span class="fa fa-times"></span></a>
                                                    @endif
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
    $(document).ready(function(){
        $("#datatable").DataTable(),
        $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection
