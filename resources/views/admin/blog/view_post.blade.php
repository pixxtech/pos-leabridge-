<?php
    use App\Models\Blog;
    use App\Models\Settings;
    use App\Models\Warehouse;
?>
@extends('admin.app')
@section('title', 'Posts')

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
                            <h4 class="mb-0">Posts</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Blog</a></li>
                                    <li class="breadcrumb-item active">Posts</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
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

                @if($is_admin)
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5>All Posts</h5>   
                                    <div class="row">
                                        <div class="col-md-6">
                                            <form action="{{route('view.post')}}" method="post">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Warehouse</label>
                                                            <select class="form-control select2" name="warehouse">
                                                                <option value="0">Select</option>
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-primary form-control mt-4" type="submit">Search Posts</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if (!empty($all_posts))
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Posts</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Created by</th>
                                        @if($is_admin)
                                        <th>Warehouse</th>
                                        @endif
                                        <th>Created on</th>
                                        <th>Last Updated</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($all_posts as $p)
                                            <tr>
                                                <td>{{$loop->index + 1}}</td>
                                                <td>{{$p['title']}}</td>
                                                <td>{{$p['first_name']}} {{$p['last_name']}}</td>
                                                @if($is_admin)
                                                <td>{{$p['warehouse_name']}}</td>
                                                @endif
                                                <td>{{date('d-m-Y', strtotime($p['created_at']))}}</td>
                                                <td>{{date('d-m-Y', strtotime($p['updated_at']))}}</td>
                                                <td>
                                                    <a href="{{route('edit.post', $p['id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    <a href="" class="btn btn-warning btn-sm "><span class="fa fa-eye"></span></a>
                                                    <a href="{{route('delete.post', $p['id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>    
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
                @else
                <div class="alert alert-warning">
                    No Post was found, Try to add some Posts
                </div>
                @endif


            </div>
            <!-- container-fluid -->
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