@extends('admin.app')
@section('title', 'Tax')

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
                            <h4 class="mb-0">Tax</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Tax</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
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
                    <div class="col-md-4">
                        <div>
                            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-xl"><i class="mdi mdi-plus me-1"></i>  Add Tax</button>
                        </div>
                    </div>
                    <div class="modal fade bs-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myExtraLargeModalLabel">Add Tax</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form class="needs-validation" novalidate action="{{route('add.tax')}}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="tax_title">Tax Title</label>
                                                    <input type="text" class="form-control" id="tax_title" name="tax_title" placeholder="Tax Title" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Tax Title
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="tax_percent">Tax Percent %</label>
                                                    <input type="percentage" class="form-control" id="tax_percent" name="tax_percent" placeholder="Tax Percent %" required>
                                                    <div class="invalid-feedback">
                                                        Provide a Correct Tax Percent
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <button class="btn btn-success form-control mt-4" type="submit">Add</button>
                                            </div>
                                        </div>



                                    </form>
                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-lg-12">
                        
                        <div class="table-responsive mb-4">
                            <table id="datatable" class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; border-spacing: 0 12px; width: 100%;">
                                <thead>
                                    <tr class="bg-transparent">
                                        <th style="width: 24px;">
                                            # @php
                                                $i = 1;
                                              @endphp
                                        </th>
                                        <th>Tax Title</th>
                                        <th>Percentage</th>
                                        <th style="width: 120px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($taxes as $tax)
                                    <tr>
                                        <td>
                                            <div class="form-check text-center font-size-16">
                                                @php
                                                    echo $i; $i++;
                                                @endphp
                                            </div>
                                        </td>
                                        
                                        <td><span class="text-dark fw-bold">{{$tax->tax_title}}</span></td>
                                        <td>
                                          {{$tax->tax_percent}}%
                                        </td>
                                        <td>
                                            <a href="#" class="px-3 text-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-tax-{{$tax->id}}" ><i class="fa fa-edit font-size-18"></i></a>
                                            <a href="{{route('delete.tax', $tax->id)}}" class="px-3 text-danger"><i class="fa fa-trash font-size-18"></i></a>
                                            <div id="modal-edit-tax-{{$tax->id}}" class="modal fade" tabindex="-1" aria-labelledby="#modal-edit-tax-{{$tax->id}}-Label" aria-hidden="true">
                                                <div class="modal-dialog modal-fullscreen">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="modal-edit-tax-{{$tax->id}}-Label">Edit {{$tax->tax_title}}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{route('edit.tax')}}" method="POST">
                                                            @csrf
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="tax_title">Tax Title</label>
                                                                        <input type="text" class="form-control" id="tax_title" name="tax_title" placeholder="Tax Title" value="{{$tax->tax_title}}" required>
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Tax Title
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <div class="mb-3">
                                                                        <label class="form-label" for="tax_percent">Tax Percent %</label>
                                                                        <input type="percentage" class="form-control" id="tax_percent" name="tax_percent" placeholder="Tax Percent %" value="{{$tax->tax_percent}}" required>
                                                                        <div class="invalid-feedback">
                                                                            Provide a Correct Tax Percent
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>                                                      
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="cancel" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light" name="tax_id" value="{{$tax->id}}">Save changes</button>
                                                        </div>
                                                    </form>
                                                    </div><!-- /.modal-content -->
                                                </div><!-- /.modal-dialog -->
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- end row -->
                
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