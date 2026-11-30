@extends('admin.app')
@section('title', 'Cash Purchases')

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
                            <h4 class="mb-0">Cash Purchases</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item active">Cash Purchases</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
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
                        <div class="card pb-5">
                            <div class="card-body">
                                <h4 class="card-title">Cash Purchases</h4>
                                <form class="needs-validation" novalidate action="{{route('view.cash.purchases')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse[]" id="warehouse" multiple="multiple">
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}}  {{(in_array($warehouse['id'], $selected_warehouses)) ? 'selected' : ''}}>
                                                            {{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Start Date</label>
                                                <div class="input-group" id="datepicker4">
                                                    <input type="date" class="form-control" name="start_date" value="{{ isset($start_date) ? date('Y-m-d', strtotime($start_date)) : date('Y-m-d', strtotime('today -1 month')) }}" required>
                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">End Date</label>
                                                <div class="input-group" id="datepicker4">
                                                    <input type="date" class="form-control" name="end_date" value="{{ isset($end_date) ? date('Y-m-d', strtotime($end_date)) : date('Y-m-d', strtotime('today')) }}" required>
                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Load Data</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!empty($cash_purchases))
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                                <div class="card-header">
                                    <h4 class="card-title">Cash Purchases</h4>
                                </div>

                                <div class="card-body">
                                    <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date/Time</th>
                                            <th>Customer Name</th>
                                            <th>Purchase Amount</th>
                                            <th>Status</th>
                                            <th>Sold Amount</th>
                                            <th>Is Bike</th>
                                            <th>Make</th>
                                            <th>Model</th>
                                            <th>Colour</th>
                                            <th>Frame</th>
                                            
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cash_purchases as $c)
                                                <tr>
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>{{ date('d-m-Y H:i A', strtotime($c->cash_purchase_time)) }}</td>
                                                    <td>{{$c->customer_name}} ({{$c->cash_purchase_id}})</td>
                                                    <td>{{$c->cash_purchase_amount}}</td>
                                                    <td>
                                                        @if($c->is_sold)
                                                        <span class="alert alert-danger">Sold</span>
                                                        @else
                                                        <span class="alert alert-success">Available</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($c->cash_purchase_sold_amount > 0)
                                                        {{$c->cash_purchase_sold_amount}}
                                                        @else
                                                        ---
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($c->is_bike)
                                                        Yes
                                                        @else
                                                        No
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($c->basic['make']))
                                                            {{$c->basic['make']}}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($c->basic['model']))
                                                            {{$c->basic['model']}}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($c->basic['colour']))
                                                            {{$c->basic['colour']}}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($c->basic['frame number']))
                                                            {{$c->basic['frame number']}}
                                                        @endif
                                                    </td>
                                                    <td>{{ $c->cash_purchase_amount }}</td>
                                                    <td><a target="_blank" href="{{route('view.single.cash.purchase')}}?id={{$c->cash_purchase_id}}"><i class="fa fa-eye"></i></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                        </div>

                    </div>
                </div>
                @endif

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
        $("#datatable").DataTable({
            "sScrollX": '100%'
        }),
        $("#datatable-buttons").DataTable(
        {
            lengthChange:!1,
            buttons:["copy","excel","pdf","colvis"],

        }
        ).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>

<style>
    td,th{
        text-align:center;
    }
    th.sunday, td.sunday{
        background-color:#b1e6d3;
    }
    th.absent, td.absent{
        background-color:#f1dada;
    }

    th.holiday, td.holiday{
        background-color:#b1cbff;
    }
</style>
@endsection

