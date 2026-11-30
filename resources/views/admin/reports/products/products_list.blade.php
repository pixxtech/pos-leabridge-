@extends('admin.app')
@section('title', 'All Products')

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
                                <h4 class="mb-0">All Products</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                                        <li class="breadcrumb-item active">All Products</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">All Products</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product Name</th>
                                            <th>Product id</th>
                                            <th>Variation id</th>
                                            <th>Barcode</th>
                                            <th>Prefered Code</th>
                                            <th>Cost Price</th>
                                            <th>Sale Price</th>
                                            <th>Type</th>
                                            <th>Condition</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($products as $p)
                                                <tr>
                                                    <td class="align-middle">{{$loop->index + 1}}</td>
                                                    <td class="align-middle">{{$p['variation_name']}}
                                                        <br>
                                                        <small><i>{{$p['product_name']}}</i></small>
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['p_id']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['variation_id']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['pos_code']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['prefered_code']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['cost_price']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['sale_price']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['type_name']}}
                                                    </td>
                                                    <td class="align-middle">
                                                        {{$p['condition_name']}}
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
                "pageLength": 50,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm")
        });
    </script>

@endsection
