@extends('admin.app')
@section('title', 'Book Service')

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

                            <h4 class="mb-0">View Attendance</h4>



                            <div class="page-title-right">

                                <ol class="breadcrumb m-0">

                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Attendance</a></li>

                                    <li class="breadcrumb-item active">View Attendance</li>

                                </ol>

                            </div>



                        </div>

                    </div>

                </div>

                <!-- end page title -->



                <div class="row">

                    <div class="col-12" @if (empty($all_attendance)) style='min-height:100vh;' @endif>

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

                                <h4 class="card-title">View Attendance</h4>

                                <form class="needs-validation" novalidate action="{{route('attendance.view')}}" method="post">

                                    @csrf

                                    <div class="row">

                                        @if ($roles->is_admin || $roles->is_pos_multi_warehouse)

                                        <div class="col-sm-6">

                                            <div class="mb-3">

                                                <label class="form-label">Select Warehouse</label>

                                                <select class="form-control select2" name="warehouse" id="warehouse">

                                                    <option value="0">Select</option>

                                                    @foreach ($warehouses as $warehouse)

                                                        <option value="{{$warehouse['id']}}" @if(old('warehouse') == $warehouse['id']) selected @endif>{{$warehouse['warehouse_name']}}</option>

                                                    @endforeach

                                                </select>

                                                

                                            </div>

                                        </div>

                                        @else

                                            <input type="hidden" name="warehouse" value="{{$warehouse}}">
                                            <div class="col-sm-6">

                                                <div class="mb-3">
    
                                                    <label class="form-label">Select Customer</label>
    
                                                    <select class="form-control select2" name="customer" id="customer">
    
                                                        <option value="0">Select</option>
    
                                                        @foreach ($customers as $customer)
    
                                                            <option value="{{$customer['id']}}" @if(old('customer') == $customer['id']) selected @endif>{{$customer['customer_name']}}</option>
    
                                                        @endforeach
    
                                                    </select>
    
                                                    
    
                                                </div>
    
                                            </div>

                                        @endif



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

                                            <button class="btn btn-primary form-control mt-4" type="submit">Load Attendance</button>

                                        </div>

                                    </div>

                                   

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

                

                @if (!empty($all_attendance))

                <div class="row">

                    <div class="col-12">

                        <div class="card">

                            

                                <div class="card-header">

                                    <h4 class="card-title">Attendance - {{$month. ', ' . $year}}</h4>

                                </div>



                                <div class="card-body">

                                    <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                                        <thead>

                                        <tr>

                                            <th>#</th>

                                            <th>Name</th>

                                            {{-- @foreach ($attendance_type as $at)

                                            <th>{{$at['type_symbol']}}</th>    

                                            @endforeach --}}



                                            @for ($i=1; $i <= $total_days; $i++)

                                                @if (date('D', strtotime($i.'-'.$month.'-'.$year)) == 'Sun')

                                                    <th class='sunday'>{{$i}}</th>        

                                                @else

                                                    <th>{{$i}}</th>        

                                                @endif

                                            @endfor

                                        </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($all_attendance as $aa)

                                                <tr>

                                                    <td>{{$loop->index + 1}}</td>

                                                    <td>{{$aa['first_name'] .' '. $aa['last_name'] . ' - ' . $aa['title']}}</td>

                                                    @for ($i=1; $i <= $total_days; $i++)

                                                        @if(!empty($aa['attendance'][$i-1]))

                                                            @if (date('D', strtotime($i.'-'.$month.'-'.$year)) == 'Sun')

                                                                <td class='sunday'>{{$aa['attendance'][$i-1]['type_symbol']}}</td>

                                                            @else

                                                                @if ($aa['attendance'][$i-1]['type_symbol'] == 'A')

                                                                    <td class="absent">{{$aa['attendance'][$i-1]['type_symbol']}}</td>    

                                                                @else

                                                                    <td>{{$aa['attendance'][$i-1]['type_symbol']}}</td>

                                                                @endif

                                                            @endif     

                                                        @else

                                                            @if (date('D', strtotime($i.'-'.$month.'-'.$year)) == 'Sun')

                                                                <td class="sunday"></td>

                                                            @else

                                                                <td></td>

                                                            @endif

                                                        @endif

                                                    @endfor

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



