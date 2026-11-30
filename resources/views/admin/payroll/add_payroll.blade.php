@extends('admin.app')
@section('title', 'Add Employee Payroll')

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
                            <h4 class="mb-0">Add Employee Payroll</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                    <li class="breadcrumb-item active">Add Employee Payroll</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-6">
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
                                <h4 class="card-title">Add Employee Payroll</h4>
                                <form class="needs-validation" novalidate action="{{route('payroll.add')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        @if ($is_admin)
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse" id="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Employee</label>
                                                <select class="form-control select2" name="employee" id="employee">
                                                    <option value="0">Select</option>
                                                </select>
                                                
                                            </div>
                                        </div>
                                        @else
                                        <input type="hidden" name="warehouse" value="{{Session::get('warehouse')}}">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Employee</label>
                                                <select class="form-control select2" name="employee">
                                                    <option value="0">Select</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{$user['id']}}">{{$user['first_name']}} {{$user['last_name']}} - {{$user['title']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>
                                        @endif

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Payroll Type</label>
                                                <select class="form-control select2" name="payroll_type">
                                                    <option value="Hourly">Hourly</option>
                                                    <option value="Daily">Daily</option>
                                                    <option value="Weekly">Weekly</option>
                                                    <option value="Monthly">Monthly</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Set Wage</label>
                                                <input data-toggle="touchspin" value="@if(old('wage')) {{old('wage')}} @else 0.0 @endif" type="text" data-step="0.1" data-decimals="2" name="wage" data-bts-prefix="{{$settings->currency}}">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Set Office Reporting Time</label>
                                                <input class="form-control" value="@if(old('reporting_time')) {{old('reporting_time')}} @endif" type="time" name="reporting_time">
                                            </div>
                                        </div>
                                        

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Add Employee Payroll</button>
                                        </div>
                                    </div>
                                   
                                </form>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Hourly Wages Employees</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Job Title</th>
                                        <th>Wage</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($hourly_emloyees as $emp)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$emp['first_name']." ".$emp['last_name'] }}</td>
                                                <td>
                                                    {{$emp['title']}}
                                                </td>
                                                <td>
                                                    {{$emp['wage']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('payroll.edit', $emp['payroll_id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Daily Wages Employees</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Job Title</th>
                                        <th>Wage</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($daily_emloyees as $emp)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$emp['first_name']." ".$emp['last_name'] }}</td>
                                                <td>
                                                    {{$emp['title']}}
                                                </td>
                                                <td>
                                                    {{$emp['wage']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('payroll.edit', $emp['payroll_id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Weekly Wages Employees</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Job Title</th>
                                        <th>Wage</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($weekly_emloyees as $emp)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$emp['first_name']." ".$emp['last_name'] }}</td>
                                                <td>
                                                    {{$emp['title']}}
                                                </td>
                                                <td>
                                                    {{$emp['wage']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('payroll.edit', $emp['payroll_id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Wages Employees</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Job Title</th>
                                        <th>Wage</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($monthly_emloyees as $emp)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$emp['first_name']." ".$emp['last_name'] }}</td>
                                                <td>
                                                    {{$emp['title']}}
                                                </td>
                                                <td>
                                                    {{$emp['wage']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('payroll.edit', $emp['payroll_id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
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
@if ($is_admin)
<script>
    $(document).ready(function(){
        $('#warehouse').change(function(){
            var w = $('#warehouse').val();
            $.ajax({
                url: '/admin/payroll/get-employees/'+ w,
                success: function(r){
                    $('#employee').html(r);
                    // $('select#state').select2();
                }
            });
        });        
    });
</script>    
@endif
@endsection

