<?php 
use App\Models\Workshop;
?>
@extends('admin.app')
@section('title', 'Workshop Jobs')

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
                            <h4 class="mb-0">Workshop Jobs</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Workshop</a></li>
                                    <li class="breadcrumb-item active">Workshop Jobs</li>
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
                                            <form action="{{route('view.workshop.jobs')}}" method="POST">
                                                @csrf
                                                <div class="row">
                                                    @if($is_admin)
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Warehouse</label>
                                                            <select class="form-control select2" name="warehouse" id="warehouse" {{old('warehouse')}}>
                                                                <option value="0">Select Warehouse</option>
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}} >{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                    @else
                                                    <input type="hidden" name="warehouse" value="{{$warehouse}}">
                                                    @endif
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Job Type</label>
                                                            <select class="form-control select2" name="job_type">
                                                                <option value="all">All</option>
                                                                <option value="completed">Completed</option>
                                                                <option value="pending">Pending</option>
                                                                <option value="canceled">Canceled</option>
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Date</label>
                                                            <input type="date" class="form-control" name="start_date" value="{{ old('start_date') ? old('start_date') : date('Y-m-d', strtotime('today -30 days')) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">End Date</label>
                                                            <input type="date" class="form-control" name="end_date" value="{{ old('end_date') ? old('end_date') : date('Y-m-d', strtotime('today')) }}" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-primary form-control mt-4" type="submit">Search Jobs</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    
                            </div>
                        </div>
                    </div>
                </div>
                

                @if (!empty($all_jobs))
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Jobs</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Reference</th>
                                        <th>Customer</th>
                                        <th>Is Paid</th>
                                        <th>Grand Total</th>
                                        <th>Deposit</th>
                                        <th>Status</th>
                                        <th>Shop</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_jobs as $j)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>Job #{{$j['job_id']}}</td>
                                                <td>
                                                    @if ($j['customer_id'] == '0' || $j['customer_id'] < 0)
                                                        Walking Customer
                                                    @else
                                                        Regular Customer
                                                    @endif
                                                </td>
                                                <td>
                                                @php
                                                    $job = Workshop::get_job_order_details_from_id($j['job_id']);
                                                    //print_r($job);
                                                    if(empty($job)){
                                                        echo "Not Paid";
                                                    }else{
                                                        echo "Paid";
                                                    }
                                                @endphp
                                                </td>
                                                <td>{{$j['total_bill']}}</td>
                                                <td>{{$j['deposit_taken']}}</td>
                                                <td>{{$j['is_completed'] ? 'Completed' : 'Pending'}}</td>
                                                <td>{{$j['warehouse_name']}}</td>
                                                <td>{{date('d-m-Y', strtotime($j['created_at']))}}</td>
                                                <td> 
                                                    {{-- <a href="{{route('sales.invoice', $j['order_id'])}}" class="btn btn-info btn-sm" target="_blank"><span class="fa fa-print"></span></a> --}}
                                                    {{-- <a href="#" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                         --}}
                                                         <a href="{{route('delete.workshop.job', $j['job_id'])}}" class="btn btn-danger btn-sm " title='Delete'><span class="fa fa-times"></span></a>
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
                    No Jobs were found.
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