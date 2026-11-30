@extends('admin.app')
@if (!empty($order_date))
    @section('title', 'Supplier Wise Purchases - Date: '. date('d-m-Y', strtotime($order_date)))    
@else
    @section('title', 'Supplier Wise Purchases')    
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
                        <h4 class="mb-0">Supplier Wise Purchases</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                                <li class="breadcrumb-item active">Supplier Wise Purchases</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="row no-print">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <h5>Search Sales</h5>   
                                <div class="row">
                                    <div class="col-md-12">
                                        <form action="{{route('reports.supplier.wise.purchase')}}" method="POST">
                                            @csrf
                                            <div class="row">
                                                @if($is_admin)
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Select Warehouse</label>
                                                        <select class="form-control select2" name="warehouse" id="warehouse">
                                                            @foreach ($warehouses as $warehouse)
                                                            <option value="{{$warehouse['id']}}" @if (!empty($old_warehouse)){{($old_warehouse == $warehouse['id']) ? 'selected' : ''}} @endif>{{$warehouse['warehouse_name']}}</option>
                                                            @endforeach
                                                        </select>
                                                        
                                                    </div>
                                                </div>
                                                @else
                                                <input type="hidden" name="warehouse" value="{{$settings->warehouse}}">
                                                @endif
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Date</label>
                                                        <input type="date" class="form-control" name="purchase_date" value="{{ !empty($order_date) ? $order_date : date('Y-m-d', strtotime('today')) }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Select Supplier</label>
                                                        <select class="form-control select2" name="supplier" id="supplier">
                                                            <option value="0">All Suppliers</option>
                                                            @foreach ($all_suppliers as $supplier)
                                                                <option value="{{$supplier['id']}}" @if (!empty($old_supplier)){{($old_supplier == $supplier['id']) ? 'selected' : ''}} @endif>{{$supplier['supplier_name']}}</option>
                                                            @endforeach
                                                        </select>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <button class="btn btn-primary form-control mt-4" type="submit">Search</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="row">  
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title text-center">Supplier Wise Purchases</h4>
                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Invoice #</th>
                                    <th>Barcode</th>
                                    <th>Item Code</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($suppliers as $sup)
                                        @if (!empty($sup['products_list']))
                                            @php
                                                $total_items = 0;
                                            @endphp
                                        <tr>
                                            <td><strong>{{$sup['supplier_name']}}</strong></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                            @foreach ($sup['products_list'] as $p)
                                            @php
                                                $total_items += $p['quantity'];
                                            @endphp
                                                <tr>
                                                    <td></td>
                                                    <td>{{date('d/m/Y', strtotime($p['order_date']))}}</td>
                                                    <td>{{$p['stock_invoice_no']}}</td>
                                                    <td>{{$p['pos_code']}}</td>
                                                    <td>{{$p['prefered_code']}}</td>
                                                    <td>{{$p['variation_name']}}</td>
                                                    <td>{{$p['quantity']}}</td>
                                                    <td>{{$p['unit_price']}}</td>
                                                </tr>        
                                            @endforeach
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><strong>Total Items</strong></td>
                                                <td>{{$total_items}}</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        @endif
                                        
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
            $("#datatabsle").DataTable(),
            $("#datatable-buttons").DataTable({
                "ordering": false,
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
                "pageLength": 50,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
        });
    </script>

@endsection