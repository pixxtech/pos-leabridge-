@extends('admin.app')
@section('title', 'Edit Category')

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
                            <h4 class="mb-0">Edit Category</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Edit Category</li>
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
                                <h4 class="card-title">Edit Category</h4>
                                <form class="needs-validation" novalidate action="{{route('save.edit.category')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="category_name">Category Name</label>
                                                <input type="hidden" name="category_id" value="{{$category->category_id}}" />
                                                <input type="text" class="form-control" id="category_name" name="category_name" value="{{$category->category_name}}" placeholder="Category Name" required />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Catgeory Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="slug">Category Slug</label>
                                                <input type="text" class="form-control" id="slug" name="slug" value="{{$category->slug}}" placeholder="Category Slug" required />
                                                <div class="invalid-feedback">
                                                    Provide a Correct Catgeory Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Single Select</label>
                                                <select class="form-control select2" name="category_parent">
                                                    <option value="0">Select</option>
                                                    @foreach ($categories as $cat)
                                                        @if ($cat['category_id'] == $category->category_parent)
                                                            <option value="{{$cat['category_id']}}" selected>{{$cat['category_name']}}</option>    
                                                        @else
                                                            <option value="{{$cat['category_id']}}">{{$cat['category_name']}}</option>
                                                        @endif
                                                        
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Display On Website</label>
                                                <div class="square-switch">
                                                    <input type="checkbox" id="for_website" name="for_website" switch="info" value="1" @if($category->for_website == '1') checked @endif>
                                                    <label for="for_website" data-on-label="Yes" data-off-label="No"></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            
                                            <h4 class="card-title">Category Picture</h4>

                                            @if (!empty($category->category_image))
                                            <div class="preview-zone">    
                                            @else
                                            <div class="preview-zone hidden">
                                            @endif

                                            <div class="box box-solid">
                                                <div class="box-body">
                                                    @if (!empty($category->category_image))
                                                        <img class="mb-2" style="max-width:150px;" src="{{url('storage/')}}/{{$category->category_image}}" alt="Profile Picture">
                                                    @endif
                                                </div>
                                            </div>
                                            </div>
                                            <div class="dropzone-wrapper">
                                            <div class="dropzone-desc">
                                                <i class="glyphicon glyphicon-download-alt"></i>
                                                <p>Choose an image file or drag it here.</p>
                                            </div>
                                                <input type="file" name="category_image" class="dropzone">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-info form-control mt-4" type="submit">Update Category</button>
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
                                <h4 class="card-title">All Categories</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>On Website</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1;
                                        @endphp
                                        @foreach ($categories as $cat)
                                            <tr>
                                                <td>{{$i}}@php $i++; @endphp</td>
                                                <td>{{$cat['category_name']}}</td>
                                                <td>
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
                                                <td>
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