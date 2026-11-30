@extends('admin.app')
@if(isset($warehouse_name) && isset($start))
    @section('title', $warehouse_name.' - Type Wise Sales - '.date('d/m/Y', strtotime($start)).' - '.date('d/m/Y', strtotime($end)))
@else
    @section('title', 'Type Wise Sales')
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
                            <h4 class="mb-0">Type Wise Sales</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Type Wise Sales</li>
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
                    <div class="col-xl-12" @if (empty($load_report)) style='min-height:100vh;'@endif>
                        <div class="card">
                            <div class="card-body">
                                <h5>Search Sales</h5>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <form action="{{route('view.type.wise.sales')}}" method="post">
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

                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Warehouse</label>
                                                            <select class="form-control select2" name="warehouse">
                                                                <option value="0">Select</option>
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}" @if($warehouse_name == $warehouse['warehouse_name']) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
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

                @if (!empty($load_report))
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Type Wise Sales List</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                    @php
                                        $i = 1;
                                        $total = 0;
                                    @endphp
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Condition</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($sold_products as $p)
                                        <tr>
                                            <td>@php echo $i; $i++; @endphp</td>
                                            <td>
                                                {{$p['name']}}
                                                </td>
                                            <td class="text-capitalize">
                                                {{$p['item_type']}}
                                            </td>
                                            <td>
                                                @if($p['product_condition'] == '1')
                                                    New
                                                @else
                                                    Old
                                                @endif
                                            </td>
                                            <td>{{$p['quantity']}}</td>
                                            <td>{{number_format($p['total'], 2)}}@php $total += $p['total']; @endphp</td>
                                        </tr>
                                    @endforeach

                                    @foreach ($workshop as $w)

                                        <tr>
                                            <td></td>
                                            <th>
                                                <a href="{{route('sales.invoice', $w['order_id'])}}" target="_blank">
                                                    Workshop Job # {{$w['job_id']}}
                                                    </a>
                                                </th>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{number_format($w['sub_total'], 2)}}@php $total += $w['sub_total']; @endphp</td>
                                        </tr>
                                            @foreach ($w['products'] as $p)
                                                <tr>
                                                    <td>@php echo $i; $i++; @endphp</td>
                                                    <td>{{$p->name}}</td>
                                                    <td>
                                                        {{$p->item_type}}
                                                    </td>
                                                    <td>
                                                        @if($p->product_condition == '1')
                                                            New
                                                        @elseif($p->product_condition == '2')
                                                            Old
                                                        @endif
                                                    </td>
                                                    <td>{{$p->quantity}} x {{$p->price}}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                        
                                    @endforeach



                                    @foreach ($order_deposits as $d)

                                        <tr>
                                            <td></td>
                                            <th>
                                                <a href="{{route('sales.invoice', $d['order_id'])}}" target="_blank">
                                                Deposit Ref # {{$d['deposit_id']}}
                                                </a>
                                                </th>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{number_format($d['sub_total'], 2)}}@php $total += $d['sub_total']; @endphp</td>
                                        </tr>
                                            @foreach ($d['products'] as $p)
                                                <tr>
                                                    <td>@php echo $i; $i++; @endphp</td>
                                                    <td>{{$p->name}}</td>
                                                    <td>
                                                        {{$p->item_type}}
                                                    </td>
                                                    <td>
                                                        @if($p->product_condition == '1')
                                                            New
                                                        @elseif($p->product_condition == '2')
                                                            Old
                                                        @endif
                                                    </td>
                                                    <td>{{$p->quantity}}</td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                    @endforeach
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <th>Grand Total</th>
                                            <td>{{number_format($total, 2)}}</td>
                                        </tr>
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
        $("#datatable-buttons").DataTable({
            lengthChange:!1,buttons:["excel","pdf",

            {
            extend: 'print',
            text: 'Print',
            autoPrint: false,
            customize: function ( win ) {
                $(win.document.body)
                    .css( 'font-size', '10pt');

                $(win.document.body).find( 'table' )
                    .addClass( 'compact' ).removeClass('nowrap')
                    .css( {'font-size': 'inherit', 'width' : '100%'} );

                $(win.document.body).find( 'table thead' )
                    .addClass( 'alert-info' );
            }
        }
        ],
            "pageLength": 100,
            fixedColumns: true,
            "ordering": false
        }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection
