@extends('admin.app')
@section('title', 'Add Role')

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
                            <h4 class="mb-0">Add Roles</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Add Roles</li>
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
                        <form class="needs-validation" novalidate action="{{route('add.role')}}" method="post">
                            @csrf
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Add Role</h4>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="validationCustom01">Role Name</label>
                                                    <input type="text" class="form-control" id="validationCustom01" name="title" placeholder="Role Name" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Role Name
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="mt-4 mt-lg-0">
                                                    <h5 class="font-size-14 mb-3">Status</h5>
                                                        <div class="d-flex">
                                                            <div class="square-switch">
                                                                <input type="checkbox" name="status" id="square-switch3" value="1" switch="bool" checked='checked'>
                                                                <label class="mb-0" for="square-switch3" data-on-label="Active" data-off-label="Inactive"></label>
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
                                                                <input type="checkbox" id="is_admin" switch="success" value="1" name="is_admin">
                                                                <label class="mb-0" for="is_admin" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_warehouse" switch="success" value="1" name="is_warehouse">
                                                                <label class="mb-0" for="is_warehouse" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_settings" switch="success" value="1" name="is_settings">
                                                                <label class="mb-0" for="is_settings" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_roles" switch="success" value="1" name="is_roles">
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
                                                                <input type="checkbox" id="is_tax" switch="success" value="1" name="is_tax">
                                                                <label class="mb-0" for="is_tax" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_pos" switch="success" value="1" name="is_pos">
                                                                <label class="mb-0" for="is_pos" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_pos_multi_warehouse" switch="success" value="1" name="is_pos_multi_warehouse">
                                                                <label class="mb-0" for="is_pos_multi_warehouse" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_sales_invoice" switch="success" value="1" name="is_sales_invoice">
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
                                                                <input type="checkbox" id="is_refund" switch="success" value="1" name="is_refund">
                                                                <label class="mb-0" for="is_refund" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_reports" switch="success" value="1" name="is_reports">
                                                                <label class="mb-0" for="is_reports" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_payroll" switch="success" value="1" name="is_payroll">
                                                                <label class="mb-0" for="is_payroll" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_employee_attendance" switch="success" value="1" name="is_employee_attendance">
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
                                                                <input type="checkbox" id="is_accounts" switch="success" value="1" name="is_accounts">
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
                                                                <input type="checkbox" id="is_add_user" switch="success" value="1" name="is_add_user">
                                                                <label class="mb-0" for="is_add_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_user" switch="success" value="1" name="is_edit_user">
                                                                <label class="mb-0" for="is_edit_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_user" switch="success" value="1" name="is_view_user">
                                                                <label class="mb-0" for="is_view_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_user" switch="success" value="1" name="is_delete_user">
                                                                <label class="mb-0" for="is_delete_user" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Categories</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_category" switch="success" value="1" name="is_add_category">
                                                                <label class="mb-0" for="is_add_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_category" switch="success" value="1" name="is_edit_category">
                                                                <label class="mb-0" for="is_edit_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_category" switch="success" value="1" name="is_view_category">
                                                                <label class="mb-0" for="is_view_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_category" switch="success" value="1" name="is_delete_category">
                                                                <label class="mb-0" for="is_delete_category" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Brands</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_brand" switch="success" value="1" name="is_add_brand">
                                                                <label class="mb-0" for="is_add_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_brand" switch="success" value="1" name="is_edit_brand">
                                                                <label class="mb-0" for="is_edit_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_brand" switch="success" value="1" name="is_view_brand">
                                                                <label class="mb-0" for="is_view_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_brand" switch="success" value="1" name="is_delete_brand">
                                                                <label class="mb-0" for="is_delete_brand" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Products</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_product" switch="success" value="1" name="is_add_product">
                                                                <label class="mb-0" for="is_add_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_product" switch="success" value="1" name="is_edit_product">
                                                                <label class="mb-0" for="is_edit_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_product" switch="success" value="1" name="is_view_product">
                                                                <label class="mb-0" for="is_view_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_product" switch="success" value="1" name="is_delete_product">
                                                                <label class="mb-0" for="is_delete_product" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Services</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_service" switch="success" value="1" name="is_add_service">
                                                                <label class="mb-0" for="is_add_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_service" switch="success" value="1" name="is_edit_service">
                                                                <label class="mb-0" for="is_edit_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_service" switch="success" value="1" name="is_view_service">
                                                                <label class="mb-0" for="is_view_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_service" switch="success" value="1" name="is_delete_service">
                                                                <label class="mb-0" for="is_delete_service" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Blog Post</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_post" switch="success" value="1" name="is_add_post">
                                                                <label class="mb-0" for="is_add_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_post" switch="success" value="1" name="is_edit_post">
                                                                <label class="mb-0" for="is_edit_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_post" switch="success" value="1" name="is_view_post">
                                                                <label class="mb-0" for="is_view_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_post" switch="success" value="1" name="is_delete_post">
                                                                <label class="mb-0" for="is_delete_post" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Stocks</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_stock" switch="success" value="1" name="is_add_stock">
                                                                <label class="mb-0" for="is_add_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_stock" switch="success" value="1" name="is_edit_stock">
                                                                <label class="mb-0" for="is_edit_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_stock" switch="success" value="1" name="is_view_stock">
                                                                <label class="mb-0" for="is_view_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_stock" switch="success" value="1" name="is_delete_stock">
                                                                <label class="mb-0" for="is_delete_stock" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Supplier</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_supplier" switch="success" value="1" name="is_add_supplier">
                                                                <label class="mb-0" for="is_add_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_supplier" switch="success" value="1" name="is_edit_supplier">
                                                                <label class="mb-0" for="is_edit_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_supplier" switch="success" value="1" name="is_view_supplier">
                                                                <label class="mb-0" for="is_view_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_supplier" switch="success" value="1" name="is_delete_supplier">
                                                                <label class="mb-0" for="is_delete_supplier" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <th class="table-secondary">Customers</th>
                                                            <td>
                                                                <input type="checkbox" id="is_add_customer" switch="success" value="1" name="is_add_customer">
                                                                <label class="mb-0" for="is_add_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_edit_customer" switch="success" value="1" name="is_edit_customer">
                                                                <label class="mb-0" for="is_edit_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_view_customer" switch="success" value="1" name="is_view_customer">
                                                                <label class="mb-0" for="is_view_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                            <td>
                                                                <input type="checkbox" id="is_delete_customer" switch="success" value="1" name="is_delete_customer">
                                                                <label class="mb-0" for="is_delete_customer" data-on-label="Yes" data-off-label="No"></label>
                                                            </td>
                                                        </tr>

                                                    </tbody>


                                                </table>

                                            </div>


                                            
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <button class="btn btn-primary form-control mt-4" type="submit">Add Role</button>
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