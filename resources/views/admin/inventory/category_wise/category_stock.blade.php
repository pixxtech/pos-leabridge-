@extends('admin.app')
@if(!empty($shop_details))
@section('title', $shop_details->warehouse_name . ' - Dept. Wise Total Stock')
@else
@section('title', 'Dept. Wise Total Stock')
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
                                <h4 class="mb-0">Dept. Wise Total Stock</h4>
    
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                        <li class="breadcrumb-item active">Dept. Wise Total Stock</li>
                                    </ol>
                                </div>
    
                            </div>
                        </div>
                    </div>
                        
                    <div class="row">  
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h3>Search</h3>
                                    <form method="post" action="{{route('category.stock')}}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-6 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="warehouse">Shop</label>
                                                    <select class="form-control select2" id="warehouse" name="warehouse">
                                                        <option value="0">All</option>
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <button type="submit" class='btn btn-success'>Load Stock</button>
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
                            @if (!empty($products))
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">{{$shop_details->warehouse_name}} - Department Wise Stock Count</h4>
                                    </div>
                                    <div class="card-body">
                                        @if($products->count() > 0)
                                            <table id="datatable-buttons" class="mt-3 table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th>#</th>    
                                                    <th>Product Name</th>
                                                    <th>Barcode</th>
                                                    <th>Sale Price</th>
                                                    <th>Dept./Category</th>
                                                    <th>Stock Count</th>
                                                    <th>Total Sold</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($products as $p)
                                                        <tr>
                                                            <td class="align-middle">{{$loop->index + 1}}</td>
                                                            <td class="align-middle">
                                                                {{$p->variation_name}}
                                                            </td>
                                                            <td class="align-middle">
                                                                {{$p->pos_code}}
                                                            </td>
                                                            <td class="align-middle">
                                                                {{$p->sale_price}}
                                                            </td>
                                                            <td class="align-middle">
                                                                {{$p->category_name}}
                                                            </td>
                                                            <td class="align-middle">
                                                                {{$p->available_stock}}
                                                            </td>
                                                            <td class="align-middle">
                                                                {{$p->sold_stock}}
                                                            </td>
                                                        </tr>
                                                    @endforeach                                    
                                                </tbody>
                                            </table>
                                        @endif
                                                                                
                                    </div>
                                </div>
                            @endif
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