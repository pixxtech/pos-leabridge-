@extends('admin.app')
@section('title', 'Edit User')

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
                            <h4 class="mb-0">Edit User</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Edit User</li>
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
                                <h4 class="card-title">Edit User</h4>
                                <form class="needs-validation" novalidate action="{{route('save.edit.user')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$user->id}}" required>
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="first_name">First Name</label>
                                                <input type="text" class="form-control" id="first_name" name="first_name" value="{{$user->first_name}}" placeholder="First Name" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct First Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="last_name">Last Name</label>
                                                <input type="text" class="form-control" id="last_name" name="last_name" value="{{$user->last_name}}" placeholder="Last Name" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Last Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="email">Email</label>
                                                <input type="text" class="form-control" id="email" name="email" value="{{$user->email}}" placeholder="Email" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Email Address
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="user_desc">Description</label>
                                                <textarea class="form-control" name="user_desc" id="user_desc">{{$user->user_desc}}</textarea>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Description
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="user_phone">Phone Number</label>
                                                <input type="text" class="form-control" id="user_phone" name="user_phone" value="{{$user->user_phone}}" placeholder="Phone Number">
                                                <div class="invalid-feedback">
                                                    Provide a Correct Phone Number
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="user_address">Address</label>
                                                <input type="text" class="form-control" id="user_address" name="user_address" value="{{$user->user_address}}" placeholder="Address">
                                                <div class="invalid-feedback">
                                                    Provide a Correct Address
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="username">Username</label>
                                                <input type="text" class="form-control" id="username" name="username" value="{{$user->username}}" placeholder="Username" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Username
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="password">Password</label>
                                                <input type="text" class="form-control" id="password" name="password" value="{{$user->password}}" placeholder="Password" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Password
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Select Role</label>
                                                <select class="form-control select2" name="role">
                                                    <option value="0">Select</option>
                                                    @foreach ($roles as $rol)
                                                        <option value="{{$rol['id']}}" @if($rol['id'] == $user->role) {{'selected'}} @endif>{{$rol['title']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <input type="checkbox" class="custom-checkbox" name="is_emp" id="is_emp" value='1' {{($user->is_emp == '1') ? 'checked' : ''}}>
                                                <label class="form-label" for="is_emp">Employee on wages</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Employee Status</label>
                                                <select class="form-control select2" name="status">
                                                    <option value="1"  @if(1 == $user->status) {{'selected'}} @endif >Active</option>
                                                    <option value="2"  @if(2 == $user->status) {{'selected'}} @endif >Inactive Listed</option>
                                                    <option value="0"  @if(0 == $user->status) {{'selected'}} @endif >Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        @if ($is_admin)
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if($warehouse['id'] == $user->warehouse) {{'selected'}} @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>
                                        @endif


                                        <div class="col-12">
                                            
                                            <h4 class="card-title">User Picture</h4>
                                            
                                            @if ($user->user_profile)
                                            <div class="preview-zone">    
                                            @else
                                            <div class="preview-zone hidden">
                                            @endif

                                            <div class="box box-solid">
                                                <div class="box-body">
                                                    @if ($user->user_profile)
                                                        <img class="mb-2" style="max-width:150px;" src="/storage/{{$user->user_profile}}" alt="Profile Picture">
                                                    @endif
                                                </div>
                                            </div>
                                            </div>
                                            <div class="dropzone-wrapper">
                                            <div class="dropzone-desc">
                                                <i class="glyphicon glyphicon-download-alt"></i>
                                                <p>Choose an image file or drag it here.</p>
                                            </div>
                                                <input type="file" name="user_profile" class="dropzone">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-info form-control mt-4" type="submit">Update User</button>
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
                                <h4 class="card-title">All Users</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Rank</th>
                                        <th>Shop</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1;
                                        @endphp
                                        @foreach ($users as $u)
                                            <tr>
                                                <td>{{$i}}@php $i++; @endphp</td>
                                                <td>{{$u['first_name']." ".$u['last_name'] }}</td>
                                                <td>
                                                    {{$u['title']}}
                                                </td>
                                                <td>
                                                    {{$u['warehouse_name']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('edit.user', $u['id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    <a href="{{route('delete.user', $u['id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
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
        $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection