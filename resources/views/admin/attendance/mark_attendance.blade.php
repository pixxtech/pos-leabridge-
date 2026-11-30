@extends('admin.app')
@section('title', 'Mark Attendance')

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
                            <h4 class="mb-0">Mark Attendance</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Attendance</a></li>
                                    <li class="breadcrumb-item active">Mark Attendance</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12" @if (empty($all_employees)) style='min-height:100vh;' @endif>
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
                                <h4 class="card-title">Mark Attendance</h4>
                                <form class="needs-validation" novalidate action="{{route('attendance.mark')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        @if ($is_admin)
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if(old('warehouse') == $warehouse['id']) selected @elseif($warehouse['id'] == $warehouse_id) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                        @endif

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Date</label>
                                                <div class="input-group" id="datepicker2">
                                                    <input type="text" name="date" class="form-control" placeholder="MM dd, yyyy"
                                                        data-date-format="MM dd, yyyy" data-date-container='#datepicker2' data-provide="datepicker"
                                                        data-date-autoclose="true" value="{{date('F d, Y', strtotime($date))}}">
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
                        <!-- end card -->
                    </div> <!-- end col -->
                </div>
                @if ($marked == true)
                <div class="alert alert-warning mt-2 mb-2">
                    Attendance has already been marked for the date: {{date('d/m/Y', strtotime($date))}}
                </div>
                @endif

                @if (!empty($all_employees))
                <div class="row">
                    <div class="col-12" >
                        <div class="card">

                                <div class="card-header">
                                    <h4 class="card-title">Attendance - {{date('d/m/Y', strtotime($date))}}</h4>
                                </div>

                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col">
                                            <form class="needs-validation" action="{{route('attendance.save.holiday')}}" method="post">
                                                @csrf
                                                <button class="btn btn-info" id="mark-holiday">Mark as Holiday</button>
                                                @if ($marked == true)
                                                <input type="hidden" name="marked" value="true">
                                                @endif
                                                <input type="hidden" name="date" id="date" value="{{date('Y-m-d', strtotime($date))}}">
                                                <input type="hidden" name="warehouse_id" id="warehouse_id" value="{{$warehouse_id}}">
                                                @foreach ($all_employees as $emp)
                                                  <input type="hidden" name="user_id[]" value="{{$emp['id']}}">
                                                @endforeach
                                            </form>
                                        </div>
                                <form class="needs-validation" action="{{route('attendance.save')}}" method="post">
                                    @csrf
                                        <div class="col" style="text-align:right;">
                                            <button class="btn btn-success" type="submit">Mark Attendance</button>
                                            @if ($marked == true)
                                            <input type="hidden" name="marked" value="true">
                                            @endif
                                            <input type="hidden" name="date" id="date" value="{{date('Y-m-d', strtotime($date))}}">
                                            <input type="hidden" name="warehouse_id" id="warehouse_id" value="{{$warehouse_id}}">
                                        </div>
                                    </div>
                                    <table id="" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Attendance</th>
                                            <th>Arrival Time</th>
                                            <th>Departure Time</th>
                                            <th>Note</th>
                                            {{-- <th>Late Duration</th> --}}
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($all_employees as $emp)
                                                <tr>
                                                    @php
                                                        $k = $loop->index;
                                                    @endphp
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>
                                                        {{$emp['first_name']." ".$emp['last_name'] }}
                                                        <input type="hidden" name="user_id[{{$k}}]" value="{{$emp['id']}}">
                                                    </td>
                                                    <td>
                                                        @if ($marked == true)
                                                            @foreach ($attendance_type as $at)
                                                                @if($at->type_symbol != 'H')
                                                                    <input type="radio" class="ml-3" name="attendance_type_id[{{$k}}]" id="id_{{$loop->index.$k}}" value="{{$at->id}}" @if($emp['attendance']['attendance_type_id'] == $at->id) checked @endif>
                                                                    <label for="id_{{$loop->index.$k}}">{{$at->type}}</label>
                                                                @endif
                                                                @if ($emp['attendance']['attendance_type_id'] == '4' && $at->type_symbol == 'H')
                                                                    <input type="radio" class="ml-3" name="attendance_type_id[{{$k}}]" id="id_{{$loop->index.$k}}" value="{{$at->id}}" @if($emp['attendance']['attendance_type_id'] == $at->id) checked @endif>
                                                                    <label for="id_{{$loop->index.$k}}">{{$at->type}}</label>
                                                                @endif
                                                            @endforeach
                                                            <input type="radio" class="ml-3" name="attendance_type_id[{{$k}}]" id="id_{{$loop->index.$k}}" value="no-marked" @if(empty($emp['attendance']['attendance_type_id'])) checked @endif>
                                                            <label for="id_0">Not Marked</label>
                                                        @else
                                                            @foreach ($attendance_type as $at)
                                                                @if($at->type_symbol != 'H')
                                                                    <input type="radio" class="ml-3" name="attendance_type_id[{{$k}}]" id="id_{{$loop->index.$k}}" value="{{$at->id}}" @if($at->type == 'Present' && $warehouse_id == $emp['warehouse'] ) checked @endif>
                                                                    <label for="id_{{$loop->index.$k}}">{{$at->type}}</label>
                                                                @endif
                                                            @endforeach
                                                            <input type="radio" class="ml-3" name="attendance_type_id[{{$k}}]" id="id_{{$loop->index.$k}}" value="no-marked" @if($warehouse_id != $emp['warehouse'] ) checked @endif>
                                                            <label for="id_0">Not Marked</label>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <input type="time" class="form-control" name="arrival_time[{{$k}}]" placeholder="Arrival time" value="{{$emp['attendance']['arrival_time']}}">
                                                        <input type="hidden" name="reporting_time[{{$k}}]" value="{{$emp['attendance']['reporting_time']}}">
                                                    </td>
                                                    <td>
                                                        <input type="time" class="form-control" name="departure_time[{{$k}}]" placeholder="Departure time" value="{{$emp['attendance']['departure_time']}}">
                                                    </td>
                                                    <td>
                                                        <textarea name="note[{{$k}}]" id="" cols="30" rows="1" class="form-control">{{$emp['attendance']['note']}}</textarea>
                                                    </td>
                                                    {{-- <td>
                                                        @php
                                                            if(!empty($emp['attendance']['late_duration'])){
                                                                echo ($emp['attendance']['late_duration']/60)."Min";
                                                            }
                                                        @endphp
                                                    </td> --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </form>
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
@if ($is_admin)
<script>
    $(document).ready(function(){
        $('#warehouse').change(function(){
            var w = $('#warehouse').val();
            $.ajax({
                url: '/payroll/get-emplyees/'+ w,
                success: function(r){
                    $('#employee').html(r);
                    // $('select#state').select2();
                }
            });
        });

        $('#mark-holiday').click(function(){
            var date = $('#date').val();
            var warehouse = $('#warehouse_id').val();
            $.ajax({
                type: 'GET',
                data: {date: date},
                url: "{{route('attendance.save.holiday')}}",
                success: function(r){

                }
            });
        });
    });
</script>
@endif
@endsection

