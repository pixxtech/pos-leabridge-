@extends('admin.app')
@section('title', 'Part Ex')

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
                            <h4 class="mb-0">Part Ex</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item active">Part Ex</li>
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
                                <h4 class="card-title">Part Ex</h4>

                                <form class="needs-validation" novalidate action="{{route('view.part.ex')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if(old('warehouse') == $warehouse['id']) selected @elseif($warehouse['id'] == $settings->warehouse) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Month</label>
                                                <div class="input-group" id="datepicker4">
                                                    <input type="text" class="form-control" name="month" value="@if(old('month')){{old('month')}}@else{{$current_month}}@endif" data-date-container='#datepicker4' data-provide="datepicker"
                                                    data-date-format="MM yyyy" data-date-min-view-mode="1" placeholder="Select">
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

                @if (!empty($part_exs))
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                                <div class="card-header">
                                    <h4 class="card-title">Part Ex</h4>
                                </div>

                                <div class="card-body">
                                    <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Customer Name</th>
                                            <th>Purchase Amount</th>
                                            <th>Status</th>
                                            <th>Sold Amount</th>
                                            <th>Is Bike</th>
                                            <th>Make</th>
                                            <th>Model</th>
                                            <th>Colour</th>
                                            <th>Frame</th>
                                            <th>Time</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($part_exs as $c)
                                                <tr>
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>{{$c->customer_name}}</td>
                                                    <td>{{$c->part_ex_amount}}</td>
                                                    <td>
                                                        @if($c->is_sold)
                                                        <span class="alert alert-danger">Sold</span>
                                                        @else
                                                        <span class="alert alert-success">Available</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($c->part_ex_sold_amount > 0)
                                                        {{$c->part_ex_sold_amount}}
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
                                                    <td>
                                                        {{ date('d-m-Y', strtotime($c->part_ex_time)) }}<br>
                                                        {{ date('H:i A', strtotime($c->part_ex_time)) }}
                                                    </td>
                                                    <td><a target="_blank" href="{{route('view.single.part.ex')}}?id={{$c->part_ex_id}}"><i class="fa fa-eye"></i></a></td>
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

