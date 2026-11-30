@extends('admin.app')
@section('title', 'Add Warehouse')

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
                            <h4 class="mb-0">Add Warehouses</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Add Warehouses</li>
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
                                <h4 class="card-title">Add Warehouse</h4>
                                <form class="needs-validation" novalidate action="{{route('add.warehouse')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_name">Warehouse Name</label>
                                                <input type="text" class="form-control" id="warehouse_name" name="warehouse_name" placeholder="Warehouse Name" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Warehouse Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_code">Warehouse Code</label>
                                                <input type="text" class="form-control" id="warehouse_code" name="warehouse_code" placeholder="Warehouse Code" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Code
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_phone">Warehouse Phone</label>
                                                <input type="text" class="form-control" id="warehouse_phone" name="warehouse_phone" placeholder="Warehouse Phone" />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Warehouse Phone
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_address">Warehouse Address</label>
                                                <input type="text" class="form-control" id="warehouse_address" name="warehouse_address" placeholder="Warehouse Address" />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Warehouse Address
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_email">Warehouse Email</label>
                                                <input type="email" class="form-control" id="warehouse_email" name="warehouse_email" placeholder="Warehouse Email" />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Warehouse Email
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_website">Warehouse Website</label>
                                                <input type="text" class="form-control" id="warehouse_website" name="warehouse_website" placeholder="Warehouse Website" />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Warehouse Website
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse_image">Warehouse Image</label>
                                                <input type="file" class="form-control" id="warehouse_image" name="warehouse_image" />
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="print_logo">Warehouse Printable Logo</label>
                                                <input type="file" class="form-control" id="print_logo" name="print_logo" />
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="mt-4 mt-lg-0">
                                                <h5 class="font-size-14 mb-3">Status</h5>
                                                <div class="d-flex">
                                                    <div class="square-switch">
                                                        <input type="checkbox" name="status" id="square-switch3" value="1" switch="bool" checked='checked'>
                                                        <label for="square-switch3" data-on-label="Active" data-off-label="Inactive"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Add Warehouse</button>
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
                                <h4 class="card-title">All Warehouses</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Warehouses</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 1;
                                        @endphp
                                        @foreach ($warehouses as $war)
                                            <tr>
                                                <td>{{$i}}@php $i++; @endphp</td>
                                                <td>{{$war['warehouse_name']}}</td>
                                                <td>
                                                    @if($war['status'])
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{route('edit.warehouse', $war['id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    @if ($war['id'] != "1")
                                                        <a href="{{route('delete.warehouse', $war['id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
                                                    @endif

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->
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
