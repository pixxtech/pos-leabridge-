@extends('admin.app')
@section('title', 'Edit Role')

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
                            <h4 class="mb-0">Edit Role</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Edit Role</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-12">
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
                        <form class="needs-validation" novalidate action="{{route('save.edit.role')}}" method="post">
                            @csrf
                            <input type="hidden" value="{{$role->id}}" name="id">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Update Role</h4>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="validationCustom01">Role Title</label>
                                                    <input type="text" class="form-control" id="validationCustom01" name="title" placeholder="Role Title" value="{{$role->title}}" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Role Title
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="mt-4 mt-lg-0">
                                                    <h5 class="font-size-14 mb-3">Status</h5>
                                                        <div class="d-flex">
                                                            <div class="square-switch">
                                                                <input type="hidden" name="status" value="0">
                                                                <input type="checkbox" name="status" @if($role->status) {{'checked'}} @endif id="square-switch3" value="1" switch="bool">
                                                                <label for="square-switch3" data-on-label="Active" data-off-label="Inactive"></label>
                                                            </div>
                                                        </div>
                                                </div>
                                            </div>

                                        </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">All Privledges</h4>
                                        <div class="row mt-3">
                                            <div class="col-lg-12 table-responsive">

                                                @if($is_admin)
                                                <table class="table table-bordered table-striped text-center align-middle">
                                                    <tbody>
                                                        <thead>
                                                            <tr class="table-dark">
                                                                <th colspan="4"><h5 class="mb-0 text-success">Administrative</h5></th>
                                                            </tr>
                                                        </thead>
                                                        <tr class="table-secondary">
                                                            <th>Is an Admin</th>
                                                            <th>Warehouses</th>
                                                            <th>Settings</th>
                                                            <th>Roles</th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" id="is_admin" switch="success" value="1" name="is_admin" {{($role->is_admin) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_admin" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_warehouse" switch="success" value="1" name="is_warehouse" {{($role->is_warehouse) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_warehouse" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_settings" switch="success" value="1" name="is_settings" {{($role->is_settings) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_settings" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_roles" switch="success" value="1" name="is_roles" {{($role->is_roles) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_roles" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr class="table-secondary">
                                                            <th>Taxes</th>
                                                            <th>POS</th>
                                                            <th>POS Multi Warehouse</th>
                                                            <th>Sales Invoice</th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" id="is_tax" switch="success" value="1" name="is_tax" {{($role->is_tax) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_tax" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_pos" switch="success" value="1" name="is_pos" {{($role->is_pos) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_pos" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_pos_multi_warehouse" switch="success" value="1" name="is_pos_multi_warehouse" {{($role->is_pos_multi_warehouse) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_pos_multi_warehouse" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_sales_invoice" switch="success" value="1" name="is_sales_invoice" {{($role->is_sales_invoice) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_sales_invoice" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr class="table-secondary">
                                                            <th>Refunds</th>
                                                            <th>Reports</th>
                                                            <th>Payroll</th>
                                                            <th>Attendance</th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" id="is_refund" switch="success" value="1" name="is_refund" {{($role->is_refund) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_refund" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_reports" switch="success" value="1" name="is_reports" {{($role->is_reports) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_reports" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_payroll" switch="success" value="1" name="is_payroll" {{($role->is_payroll) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_payroll" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_employee_attendance" switch="success" value="1" name="is_employee_attendance" {{($role->is_employee_attendance) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_employee_attendance" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr class="table-secondary">
                                                            <th>Accounts</th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" id="is_accounts" switch="success" value="1" name="is_accounts" {{($role->is_accounts) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_accounts" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                
                                                            </td>
                                                            <td>
                                                                
                                                            </td>
                                                            <td>
                                                                
                                                            </td>
                                                        </tr>
                                                        
                                                    </tbody>
                                                </table>
                                                @endif


                                                <table class="table table-bordered text-center table-responsive align-middle">
                                                    <thead class="thead-light">
                                                        <tr class="table-dark">
                                                            <th><h5 class="mb-0 text-success">Type</h5></th>
                                                            <th>Add</th>
                                                            <th>Edit</th>
                                                            <th>View</th>
                                                            <th>Delete</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <th class="table-secondary">Users</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_user" switch="success" value="1" name="is_add_user" {{($role->is_add_user) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_user" switch="success" value="1" name="is_edit_user" {{($role->is_edit_user) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_user" switch="success" value="1" name="is_view_user" {{($role->is_view_user) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_user" switch="success" value="1" name="is_delete_user" {{($role->is_delete_user) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Categories</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_category" switch="success" value="1" name="is_add_category" {{($role->is_add_category) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_category" switch="success" value="1" name="is_edit_category" {{($role->is_edit_category) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_category" switch="success" value="1" name="is_view_category" {{($role->is_view_category) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_category" switch="success" value="1" name="is_delete_category" {{($role->is_delete_category) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Brands</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_brand" switch="success" value="1" name="is_add_brand" {{($role->is_add_brand) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_brand" switch="success" value="1" name="is_edit_brand" {{($role->is_edit_brand) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_brand" switch="success" value="1" name="is_view_brand" {{($role->is_view_brand) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_brand" switch="success" value="1" name="is_delete_brand" {{($role->is_delete_brand) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Products</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_product" switch="success" value="1" name="is_add_product" {{($role->is_add_product) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_product" switch="success" value="1" name="is_edit_product" {{($role->is_edit_product) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_product" switch="success" value="1" name="is_view_product" {{($role->is_view_product) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_product" switch="success" value="1" name="is_delete_product" {{($role->is_delete_product) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Services</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_service" switch="success" value="1" name="is_add_service" {{($role->is_add_service) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_service" switch="success" value="1" name="is_edit_service" {{($role->is_edit_service) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_service" switch="success" value="1" name="is_view_service" {{($role->is_view_service) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_service" switch="success" value="1" name="is_delete_service" {{($role->is_delete_service) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Blog Post</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_post" switch="success" value="1" name="is_add_post" {{($role->is_add_post) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_post" switch="success" value="1" name="is_edit_post" {{($role->is_edit_post) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_post" switch="success" value="1" name="is_view_post" {{($role->is_view_post) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_post" switch="success" value="1" name="is_delete_post" {{($role->is_delete_post) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Stocks</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_stock" switch="success" value="1" name="is_add_stock" {{($role->is_add_stock) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_stock" switch="success" value="1" name="is_edit_stock" {{($role->is_edit_stock) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_stock" switch="success" value="1" name="is_view_stock" {{($role->is_view_stock) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_stock" switch="success" value="1" name="is_delete_stock" {{($role->is_delete_stock) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Supplier</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_supplier" switch="success" value="1" name="is_add_supplier" {{($role->is_add_supplier) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_supplier" switch="success" value="1" name="is_edit_supplier" {{($role->is_edit_supplier) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_supplier" switch="success" value="1" name="is_view_supplier" {{($role->is_view_supplier) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_supplier" switch="success" value="1" name="is_delete_supplier" {{($role->is_delete_supplier) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Customers</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_customer" switch="success" value="1" name="is_add_customer" {{($role->is_add_customer) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_add_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_customer" switch="success" value="1" name="is_edit_customer" {{($role->is_edit_customer) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_edit_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_customer" switch="success" value="1" name="is_view_customer" {{($role->is_view_customer) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_view_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_customer" switch="success" value="1" name="is_delete_customer" {{($role->is_delete_customer) ? 'checked' :''}}>
                                                                <label class="mb-0" for="is_delete_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                    </tbody>


                                                </table>

                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <button class="btn btn-primary form-control mt-4" type="submit">Update Role</button>
                                            </div>
                                        </div>
                                    

                                </div>
                            </div>
                        </form>
                    
                    </div> <!-- end col -->
                </div>
                
                
            </div> <!-- container-fluid -->
        </div>
        
    </div>
@endsection



@section('extra-scripts')

@endsection