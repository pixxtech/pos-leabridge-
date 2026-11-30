<?php 
    use App\Models\MultiWarehouseEmployees;
?>
@extends('admin.app')
@section('title', 'Add Users')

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
                            <h4 class="mb-0">Add Users</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Add Users</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <form class="needs-validation" novalidate action="{{route('multi.warehouse.users')}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">All Users</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th colspan="2"></th>
                                            <th colspan="{{$total_warehouses}}">Warehouses</th>
                                        </tr>
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            @foreach ($warehouses as $w)
                                                <th>{{$w->warehouse_name}}</th>    
                                            @endforeach
                                            
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td>{{$loop->index + 1}}</td>
                                                    <td>{{$user['first_name']." ".$user['last_name'] }}</td>
                                                    @foreach ($warehouses as $w)
                                                        <td>
                                                        @php 
                                                            $check = MultiWarehouseEmployees::is_employee_active($user['id'], $w->id);
                                                        @endphp
                                                            <input type="checkbox" id="emp_{{$user['id']}}_{{$w->id}}" switch="success" value="{{$w->id}}" name="warehouse[{{$user['id']}}][]" {{($check == '1') ? 'checked' : ''}}>
                                                            <label class="mb-0" for="emp_{{$user['id']}}_{{$w->id}}" data-on-label="Yes" data-off-label="No"></label>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach                                    
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td><button type="submit" class='form-control btn btn-success'>Save</button></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <!-- end card -->
                        </div> <!-- end col -->
                    </div>
                </form>
            </div> <!-- container-fluid -->
        </div>
        
    </div>
@endsection



@section('extra-scripts')

@endsection