@extends('admin.app')
@section('title', 'Categories')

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
                                <h4 class="mb-0">Categories</h4>
    
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Categories</li>
                                    </ol>
                                </div>
    
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
    
                    <div class="row">  
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <a href="{{route('add.category')}}" class="btn btn-success"><span class="fa fa-plus"></span> Add Category</a>
                                </div>
                            </div>
                            <!-- end card -->
                        </div> <!-- end col -->
                    </div>
                    

                    <div class="row">  
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">All Categories</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Category</th>
                                            <th>Category Image</th>
                                            <th>Type</th>
                                            <th>Display on Website</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @php 
                                                $i = 1;
                                            @endphp
                                            @foreach ($categories as $cat)
                                                <tr>
                                                    <td class="align-middle">{{$i}}@php $i++; @endphp</td>
                                                    <td class="align-middle">{{$cat['category_name']}}</td>
                                                    <td class="align-middle">
                                                        <a class="image-popup-no-margins" href="/storage/{{$cat['category_image']}}">
                                                            <img class="img-fluid img-thumbnail" alt="" src="/storage/{{$cat['category_image']}}" width="75">
                                                        </a>
                                                    </td>
                                                    <td class="align-middle">
                                                        @if($cat['category_parent'])
                                                            Child
                                                        @else
                                                            Parent    
                                                        @endif
                                                    </td>
                                                    @if ($cat['for_website'] == '1')
                                                        <td><span class="alert alert-success">Yes</span></td>    
                                                    @else
                                                        <td><span class="alert alert-danger">No</span></td>    
                                                    @endif
                                                    <td class="align-middle">
                                                        <a href="{{route('edit.category', $cat['category_id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                        <a href="{{route('delete.category', $cat['category_id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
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