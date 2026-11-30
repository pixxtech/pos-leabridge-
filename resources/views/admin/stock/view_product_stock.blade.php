@extends('admin.app')
@section('title', 'Product Stocks')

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
                                <h4 class="mb-0">Product Stocks</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Stocks</a></li>
                                        <li class="breadcrumb-item active">Product Stocks</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <a href="{{route('add.stock.page')}}" class="btn btn-success"><span class="fa fa-plus"></span> Add Stock</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h3>Search Stock</h3>
                                    <form method="post" action="{{route('view.product.stock')}}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-6 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="warehouse">Warehouse</label>
                                                    <select class="form-control select2" id="warehouse" name="warehouse">
                                                        <option value="0">Select</option>
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="type">Type</label>
                                                    <select class="form-control select2" id="type" name="type">
                                                        <option value="0">All</option>
                                                        @foreach ($types as $type)
                                                            <option value="{{$type['type_name']}}">{{$type['type_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="condition">Condition</label>
                                                    <select class="form-control select2" id="condition" name="condition">
                                                        <option value="0">All</option>
                                                        <option value="New">New</option>
                                                        <option value="Old">Old</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <button type="submit" class='btn btn-success'>Load Stock Data</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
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
                                    <h4 class="card-title">All Product Stocks</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>Product Code</th>
                                            <th>Cost Price</th>
                                            <th>Sale Price</th>
                                            <th>Available Stock</th>
                                            <th>Items Sold</th>
                                        </tr>
                                        </thead>
                                        @if (!empty($stocks))
                                            <tbody>
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @foreach ($stocks as $stock)
                                                    <tr>
                                                        <td class="align-middle">{{$i}}@php $i++; @endphp</td>
                                                        <td class="align-middle">{{$stock['variation_name']}}</td>
                                                        <td class="align-middle">{{$stock['product_code']}}</td>
                                                        <td class="align-middle">{{$stock['cost_price']}}</td>
                                                        <td class="align-middle">{{$stock['sale_price']}}</td>
                                                        <td class="align-middle">{{$stock['available_stock']}}</td>
                                                        <td class="align-middle">{{$stock['sold_stock']}}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        @endif
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>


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
            $("#datatable").DataTable(),
            $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
        });
    </script>
@endsection
