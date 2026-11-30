@extends('admin.app')
@section('title', 'Stocks')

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
                                <h4 class="mb-0">Stocks</h4>
    
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Stocks</li>
                                    </ol>
                                </div>
    
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
    
                    <div class="row">  
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <a href="{{route('add.stock.page')}}" class="btn btn-success"><span class="fa fa-plus"></span> Add Stock</a>
                                </div>
                            </div>
                            <!-- end card -->
                        </div> <!-- end col -->
                    </div>
                    

                    <div class="row">  
                        <div class="col-xl-12">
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
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">All Stocks</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Warehouse</th>    
                                            <th>Ref #</th>
                                            <th>Order #</th>
                                            <th>Invoice #</th>
                                            <th>Supplier</th>
                                            <th>Total Items</th>
                                            <th>Discount Amount</th>
                                            <th>Tax Amount</th>
                                            <th>Grand Total</th>
                                            <th>Dated</th>
                                            {{-- <th>Document</th> --}}
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @php 
                                                $i = 1;
                                            @endphp
                                            @foreach ($stocks as $stock)
                                                <tr>
                                                    <td>{{$i}}@php $i++; @endphp</td>
                                                    <td>{{$stock['warehouse_name']}}</td>    
                                                    <td>{{$stock['ref_num']}}</td>
                                                    <td>{{$stock['stock_order_no']}}</td>
                                                    <td>{{$stock['stock_invoice_no']}}</td>
                                                    <td>{{$stock['supplier_name']}}</td>
                                                    <td>{{$stock['total_items']}}</td>
                                                    <td>{{$stock['total_discount']}}</td>
                                                    <td>{{$stock['total_tax']}}</td>
                                                    <td>{{$stock['grand_total']}}</td>
                                                    <td>
                                                        {{
                                                            date('d-M-Y',strtotime($stock['order_date']))
                                                        }}
                                                    </td>
                                                    {{-- <td>
                                                        @if (!empty($stock['order_document']))
                                                            <a href="/storage/{{$stock['order_document']}}" download>Document</a>    
                                                        @endif
                                                    </td> --}}
                                                    <td>
                                                        <a href="{{route('view.stock.details', $stock['stock_id'])}}" class="btn btn-primary btn-sm "><span class="fa fa-eye"></span></a>    
                                                        @if ($role->is_edit_stock || $role->is_admin)
                                                        <a href="{{route('edit.stock.page', $stock['stock_id'])}}" class="btn btn-success btn-sm " target="_blank"><span class="fa fa-edit"></span></a>
                                                        @endif
                                                        {{-- @if ($role->is_admin)
                                                        <a href="{{route( 'delete.stock', [$stock['stock_id'], $stock['ref_num']]) }}" class="btn btn-danger btn-sm "><span class="fa fa-trash"></span></a>
                                                        @endif --}}
                                                    </td>
                                                </tr>
                                            @endforeach                                    
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card -->
                        </div> <!-- end col -->
                    </div>
                    
                    
                </div> <!-- container-fluid -->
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