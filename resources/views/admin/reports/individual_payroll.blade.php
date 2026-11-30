@extends('admin.app')
@if(!empty($employee))
    @section('title', $employee['first_name']. ' - Payroll Report')
@else
    @section('title', 'Payroll Report')
@endif

@section('navbar')
 @include('components.admin-nav')
@endsection

@section('content')
<div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row no-print">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Payroll Report</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                    <li class="breadcrumb-item active">Payroll Report</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row no-print">
                    <div class="col-12" @if (empty($employee)) style='min-height:100vh;' @endif>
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
                                <h4 class="card-title">Payroll Report</h4>
                                <form class="needs-validation" novalidate action="{{route('reports.payroll')}}" method="post" autocomplete="off">
                                    @csrf
                                    <div class="row">
                                        @if ($is_admin)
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
                                        @else
                                            <input type="hidden" name="warehouse" id='warehouse' value="{{$warehouse}}">
                                        @endif

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Select Type</label>
                                                <select class="form-control select2" name="report_type" id="report_type">
                                                        <option value="0">Select</option>
                                                        <option value="Hourly" @if(old('report_type') == 'Hourly') selected @endif>Hourly</option>
                                                        <option value="Daily" @if(old('report_type') == 'Daily') selected @endif>Daily</option>
                                                        <option value="Weekly" @if(old('report_type') == 'Weekly') selected @endif>Weekly</option>
                                                        <option value="Monthly" @if(old('report_type') == 'Monthly') selected @endif>Monthly</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Select Employee</label>
                                                <select class="form-control select2" name="employee" id="employee">
                                                        <option value="0">Select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4 hourly-daily hidden">
                                            <div class="mb-3">
                                                <label class="form-label">Select Duration</label>
                                                <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                                                    <input type="text" class="form-control" name="duration_start" placeholder="Start Date" />
                                                    <input type="text" class="form-control" name="duration_end" placeholder="End Date" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-2 weekly hidden">
                                            <div class="mb-3">
                                                <label class="form-label">Start Date</label>
                                                <div class="input-daterange input-group" id="datepicker7" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker7'>
                                                    <input type="text" class="form-control" name="dur_start" placeholder="Start Date" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-2 weekly hidden">
                                            <div class="mb-3">
                                                <label class="form-label">No of Weeks</label>
                                                <input type="number" class="form-control" name="duration" placeholder="Enter a number" min="1" value="1"/>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4 monthly hidden">
                                            <div class="mb-3">
                                                <label class="form-label">Select Month</label>
                                                <div class="position-relative" id="datepicker4">
                                                    <input type="text" class="form-control" data-date-container='#datepicker4' data-provide="datepicker"
                                                    data-date-format="MM yyyy" data-date-min-view-mode="1" name="month">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Generate Report</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!empty($employee))

                {{-- @php
                    if(){

                    }
                @endphp --}}



                <div class="row">
                    <div class="col-12">
                        {{-- Hourly Report Starts--}}
                        @if ($type == 'Hourly')
                        <div class="report">
                            <div class="report-head only-print">
                                <div class="row">
                                    <div class="col">
                                        <span></span>
                                    </div>
                                    <div class="col"></div>
                                </div>
                            </div>
                            <h4 class="report-title">Payroll Report - From: {{date('d/M/Y',strtotime($start))}}, To: {{date('d/M/Y',strtotime($end))}}</h4>
                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                <tr>
                                    <th>Name: <span class="underline">{{$employee['first_name']. ' ' .$employee['last_name'] }}</span></th>
                                    <th>Designation: <span class="underline">{{$employee['title']}}</span></th>
                                </tr>
                                <tr>
                                    <th>Total Hours: <span class="underline">{{number_format($employee['total_hours'], 1)}} hrs</span></th>
                                    <th>Total Salary: <span class="underline">{{$settings->currency}}{{$employee['total_wage']}}</span></th>
                                </tr>
                                </tbody>
                            </table>

                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Hours</th>
                                        <th>Wage per Hour</th>
                                        <th>Subtotal</th>
                                    </tr>
                                    @foreach ($employee['attendance'] as $att)


                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{date('d/m/Y', strtotime($att['date']))}}</td>
                                            <td>{{$att['hours']}}
                                                @php
                                                    if($att['attendance_type_id'] == '3'){
                                                        echo ' - Absent';
                                                    }
                                                @endphp


                                            </td>
                                            <td>{{$settings->currency.$employee['wage']}}</td>
                                            <td>{{$settings->currency}}{{$att['wage']}}</td>

                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan='4' class="text-right text-bold">Total</td>
                                        <td class="text-bold">{{$settings->currency}}{{$employee['total_wage']}}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        @endif
                        {{-- Hourly Report Ends--}}

                        {{-- Daily Report Starts--}}
                        @if ($type == 'Daily')
                        <div class="report">
                            <div class="report-head only-print">
                                <div class="row">
                                    <div class="col">
                                        <span></span>
                                    </div>
                                    <div class="col"></div>
                                </div>
                            </div>
                            <h4 class="report-title">Payroll Report - From: {{date('d/M/Y',strtotime($start))}}, To: {{date('d/M/Y',strtotime($end))}}</h4>
                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                <tr>
                                    <th>Name: <span class="underline">{{$employee['first_name']. ' ' .$employee['last_name'] }}</span></th>
                                    <th>Designation: <span class="underline">{{$employee['title']}}</span></th>
                                </tr>
                                <tr>
                                    <th>Total Presents: <span class="underline">{{$employee['total_days']}} Days</span> | Total Absents: <span class="underline">{{$all_days - $employee['total_days']}} Days</span></th>
                                    <th>Total Salary: <span class="underline">{{$settings->currency}}{{$employee['total_wage']}}</span></th>
                                </tr>
                                </tbody>
                            </table>

                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Wages per Day</th>
                                        <th>Subtotal</th>
                                    </tr>
                                    @foreach ($employee['attendance'] as $att)


                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{date('d/m/Y', strtotime($att['date']))}}</td>
                                            <td>{{$att['type']}}</td>
                                            <td>{{$settings->currency.$att['wage']}}</td>
                                            <td>{{$settings->currency}}{{$att['wage']}}</td>

                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan='4' class="text-right text-bold">Total</td>
                                        <td class="text-bold">{{$settings->currency}}{{$employee['total_wage']}}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        @endif
                        {{-- Daily Report Ends--}}


                        {{-- Weekly Report Starts--}}
                        @if ($type == 'Weekly')
                        <div class="report">
                            <div class="report-head only-print">
                                <div class="row">
                                    <div class="col">
                                        <span></span>
                                    </div>
                                    <div class="col"></div>
                                </div>
                            </div>
                            <h4 class="report-title">Payroll Report - From: {{date('d/M/Y',strtotime($start))}}, To: {{date('d/M/Y',strtotime($end))}}</h4>
                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                <tr>
                                    <th>Name: <span class="underline">{{$employee['first_name']. ' ' .$employee['last_name'] }}</span></th>
                                    <th>Designation: <span class="underline">{{$employee['title']}}</span></th>
                                </tr>
                                <tr>
                                    <th>Total Presents: <span class="underline">{{$employee['total_days']}} Days</span> | Total Absents: <span class="underline">{{$all_days - $employee['total_days']}} Days</span></th>
                                    <th>Wages Per Week: <span class="underline">{{$settings->currency}}{{$employee['wage']}}</span>  | Total Salary: <span class="underline">{{$settings->currency}}{{$employee['total_wage']}}</span></th>
                                </tr>
                                </tbody>
                            </table>

                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        {{-- <th>Wages per Day</th> --}}
                                        <th>Subtotal</th>
                                    </tr>
                                    @foreach ($employee['attendance'] as $att)


                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{date('d/m/Y', strtotime($att['date']))}}</td>
                                            <td>{{$att['type']}}</td>
                                            {{-- <td>{{$settings->currency.$employee['wage']}}</td> --}}
                                            <td>{{$settings->currency}}{{$att['wage']}}</td>

                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan='3' class="text-right text-bold">Total</td>
                                        <td class="text-bold">{{$settings->currency}}{{$employee['total_wage']}}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        @endif
                        {{-- Weekly Report Ends--}}


                        {{-- Monthly Report Starts--}}
                        @if ($type == 'Monthly')
                        <div class="report">
                            <div class="report-head only-print">
                                <div class="row">
                                    <div class="col">
                                        <span></span>
                                    </div>
                                    <div class="col"></div>
                                </div>
                            </div>
                            <h4 class="report-title">Payroll Report - {{$month}}, {{$year}}</h4>
                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                <tr>
                                    <th>Name: <span class="underline">{{$employee['first_name']. ' ' .$employee['last_name'] }}</span></th>
                                    <th>Designation: <span class="underline">{{$employee['title']}}</span></th>
                                </tr>
                                <tr>
                                    <th>Total Presents: <span class="underline">{{$employee['total_days']}} Days</span> | Total Absents: <span class="underline">{{$all_days - $employee['total_days']}} Days</span></th>
                                    <th>Wages Per Month: <span class="underline">{{$settings->currency}}{{$employee['wage']}}</span>  | Net Salary: <span class="underline">{{$settings->currency}}{{$employee['total_wage']}}</span></th>
                                </tr>
                                </tbody>
                            </table>

                            <table id="datatable-buttons" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <tbody>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        {{-- <th>Wages per Day</th> --}}
                                        <th>Subtotal</th>
                                    </tr>
                                    @foreach ($employee['attendance'] as $att)


                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{date('d/m/Y', strtotime($att['date']))}}</td>
                                            <td>{{$att['type']}}</td>
                                            {{-- <td>{{$settings->currency.$employee['wage']}}</td> --}}
                                            <td>{{$settings->currency}}{{$att['wage']}}</td>

                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan='3' class="text-right text-bold">Total</td>
                                        <td class="text-bold">{{$settings->currency}}{{$employee['total_wage']}}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        @endif
                        {{-- Monthly Report Ends--}}


                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
@endsection


@section('extra-scripts')


<script>
    $(document).ready(function(){
        var table = $("body").find("table");
        if(table.length != 0){
            {{-- $("#datatable").DataTable({
                "sScrollX": '100%'
            }),
            $("#datatable-buttons").DataTable(
            {
                lengthChange:!1,
                buttons:["copy","excel","pdf","colvis"],

            }
            ).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm") --}}
        }
        $('#report_type').change(function(){
            var t = $('#report_type').val();
             console.log(t);
            if(t == 'Hourly' || t == 'Daily'){
                $('.hourly-daily').removeClass('hidden');
                if(!$('.weekly').hasClass('hidden')){
                    $('.weekly').addClass('hidden');
                }
                if(!$('.monthly').hasClass('hidden')){
                    $('.monthly').addClass('hidden');
                }
            }
            if(t == 'Weekly'){
                $('.weekly').removeClass('hidden');
                if(!$('.hourly-daily').hasClass('hidden')){
                    $('.hourly-daily').addClass('hidden');
                }
                if(!$('.monthly').hasClass('hidden')){
                    $('.monthly').addClass('hidden');
                }
            }

            if(t == 'Monthly'){
                $('.monthly').removeClass('hidden');
                if(!$('.hourly-daily').hasClass('hidden')){
                    $('.hourly-daily').addClass('hidden');
                }
                if(!$('.weekly').hasClass('hidden')){
                    $('.weekly').addClass('hidden');
                }
            }

            var w = $('#warehouse').val();
            if(w > 0){
                console.log(w);
                $.ajax({
                    type: 'GET',
                    url: "{{route('reports.get-employee-from-type')}}",
                    data: {type: t, warehouse: w},
                    success: function(r){
                        var data = '<option value="0">Select</option>';
                        for (let i = 0; i < r.length; i++) {
                            data += '<option value="'+ r[i].user_id +'">'+ r[i].first_name + ' ' + r[i].last_name + ' - ' + r[i].title +'</option>';
                        }
                        $('#employee').html(data);

                        //console.log(data);
                    }
                });
            }else{
             alert('Kindly Select a Warehouse first');
            }
        });

    });
</script>

<style>

    .underline{
        text-decoration: underline;
        font-weight: normal;
    }
    th.absent, td.absent{
        background-color:#f1dada;
    }

    th.holiday, td.holiday{
        background-color:#b1cbff;
    }
</style>
@endsection

