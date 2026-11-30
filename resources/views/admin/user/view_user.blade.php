@extends('admin.app')
@section('title', 'Users')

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
                            <h4 class="mb-0">All Users</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                    <li class="breadcrumb-item active">All Users</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    @foreach ($users as $user)
                    <div class="col-xl-3 col-sm-6">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="dropdown float-end">
                                    <a class="text-body dropdown-toggle font-size-16" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-h"></i> </a>
                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Edit</a> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Remove</a> </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="mb-4"> <img src="/storage/{{$user['user_profile']}}" alt="" class="avatar-lg rounded-circle img-thumbnail"> </div>
                                <h5 class="font-size-16 mb-1"><a href="#" class="text-dark">{{$user['first_name']." ".$user['last_name'] }}</a></h5>
                                <p class="text-muted mb-2">{{$user['title']}}</p>
                                <p class="text-muted mb-2">{{$user['email']}}</p>
                                <p class="text-muted mb-2">{{$user['username']}}</p>
                            </div>
                            <div class="btn-group" role="group">
                                <a href="{{route('edit.user', $user['id'])}}" class="btn btn-outline-light text-truncate"><i class="uil uil-user me-1"></i> Edit</a>
                                <a href="{{route('view.user.profile', $user['id'])}}" class="btn btn-outline-light text-truncate"><i class="uil uil-user me-1"></i> View Profile</a>
                                <a href="#" class="btn btn-outline-light text-truncate"><i class="uil uil-envelope-alt me-1"></i> Message</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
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