@extends('admin.app')
@section('title', 'Edit Supplier')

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
                            <h4 class="mb-0">Edit Supplier</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Suppliers</a></li>
                                    <li class="breadcrumb-item active">Edit Supplier</li>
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
                                <h4 class="card-title mb-4">Add Supplier</h4>
                                <form class="needs-validation wizard-form" novalidate action="{{route('save.edit.supplier')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$supplier->id}}">
                                    <div id="vertical-example" class="vertical-wizard">
                                        <!-- Seller Details -->
                                        <h3>Supplier Details</h3>
                                        <section>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_name">Supplier Name</label>
                                                            <input type="text" class="form-control" id="supplier_name" name="supplier_name" value="{{$supplier->supplier_name}}" placeholder="Supplier Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_company">Supplier Company</label>
                                                            <input type="text" class="form-control" id="supplier_company" name="supplier_company" value="{{$supplier->supplier_company}}" placeholder="Supplier Company" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_code">Supplier Reference Code</label>
                                                            <input type="text" class="form-control" id="supplier_code" name="supplier_code" value="{{$supplier->supplier_code}}" placeholder="Supplier Reference Code" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_email">Email</label>
                                                            <input type="email" class="form-control" id="supplier_email" name="supplier_email" value="{{$supplier->supplier_email}}" placeholder="Email" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label for="supplier_address">Address</label>
                                                            <textarea id="supplier_address" name="supplier_address" class="form-control" rows="2">{{$supplier->supplier_address}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                        </section>

                                        <!-- Contact Details -->
                                        <h3>Contact Details</h3>
                                        <section>
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_mobile">Supplier Mobile Number</label>
                                                            <input type="text" class="form-control" id="supplier_mobile" name="supplier_mobile" value="{{$supplier->supplier_mobile}}" placeholder="Supplier Mobile Number">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_phone">Supplier Phone Number</label>
                                                            <input type="text" class="form-control" id="supplier_phone" name="supplier_phone" value="{{$supplier->supplier_phone}}" placeholder="Supplier Phone Number">
                                                        </div>
                                                    </div>
            
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_rap_phone">Supplier Rap Phone Number</label>
                                                            <input type="text" class="form-control" id="supplier_rap_phone" name="supplier_rap_phone" value="{{$supplier->supplier_rap_phone}}" placeholder="Supplier Rap Phone Number">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="marketing_contact">Marketing Contact</label>
                                                            <input type="text" class="form-control" id="marketing_contact" name="marketing_contact" value="{{$supplier->marketing_contact}}" placeholder="Marketing Contact">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="sales_contact">Sales Representative Contact</label>
                                                            <input type="text" class="form-control" id="sales_contact" name="sales_contact" value="{{$supplier->sales_contact}}" placeholder="Sales Representative Contact">
                                                        </div>
                                                    </div>
            
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="accounts_contact">Accounts Department Contact</label>
                                                            <input type="text" class="form-control" id="accounts_contact" name="accounts_contact" value="{{$supplier->accounts_contact}}" placeholder="Accounts Department Contact">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                        </section>

                                        <!-- Bank Details -->
                                        <h3>Bank Details</h3>
                                        <section>
                                            <div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_bank_title">Bank Account Title</label>
                                                            <input type="text" class="form-control" id="supplier_bank_title" name="supplier_bank_title" value="{{$supplier->supplier_bank_title}}" placeholder="Bank Account Title">
                                                        </div>
                                                    </div>
            
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_bank_acc">Supplier Bank Account</label>
                                                            <input type="text" class="form-control" id="supplier_bank_acc" name="supplier_bank_acc" value="{{$supplier->supplier_bank_acc}}" placeholder="Supplier Bank Account">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="supplier_vat">Supplier VAT No.</label>
                                                            <input type="text" class="form-control" id="supplier_vat" name="supplier_vat" value="{{$supplier->supplier_vat}}" placeholder="Supplier VAT No.">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                        
                                        <h3>Supplier Image</h3>
                                        <section>
                                            <div class="row justify-content-center">
                                                <div class="col-12">
                                                    <h4 class="card-title">Supplier Image</h4>                                                    
                                                    <input type="file" name="supplier_image" value="{{$supplier->supplier_image}}">
                                                </div>
                                                @if(!empty($supplier->supplier_image))
                                                    <img src="/storage/{{$supplier->supplier_image}}" style="max-height:100px;width:auto;" alt="">
                                                @endif
                                            </div>
                                        </section>
                                        
                                        <h3>Confirm Submission</h3>
                                        <section>
                                            <div class="row justify-content-center">
                                                <div class="col-lg-6">
                                                    <div class="text-center">
                                                        <div class="mb-4">
                                                            <i class="mdi mdi-check-circle-outline text-success display-4"></i>
                                                        </div>
                                                        <div>
                                                            <h5>Confirm Detail</h5>
                                                            <p class="text-muted">Are you sure you want to submit the form?</p>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Suppliers</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Suppliers</th>
                                        <th>Ref #</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1;
                                        @endphp
                                        @foreach ($suppliers as $sup)
                                            <tr>
                                                <td>{{$i}}@php $i++; @endphp</td>
                                                <td>{{$sup['supplier_name']}}</td>
                                                <td>
                                                    {{$sup['supplier_code']}}
                                                </td>
                                                <td>
                                                    <a href="{{route('edit.supplier', $sup['id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    <a href="{{route('delete.supplier', $sup['id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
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
<script src="/assets/libs/jquery-steps/build/jquery.steps.min.js"></script>
        <!-- form wizard init -->
<script src="/assets/js/pages/form-wizard.init.js"></script>
@endsection