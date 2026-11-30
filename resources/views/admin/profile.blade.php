@extends('admin.app')
@section('title', 'Profile')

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
                            <h4 class="mb-0">Profile</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Contacts</a></li>
                                    <li class="breadcrumb-item active">Profile</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row mb-4">
                    <div class="col-xl-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="dropdown float-end">
                                        <a class="text-body dropdown-toggle font-size-18" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                        <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Edit</a> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Remove</a> </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div>
                                        @if(!empty($profileData['user_profile']))
                                            <img src="/storage/{{$profileData['user_profile']}}" alt="" class="avatar-lg rounded-circle img-thumbnail">
                                        @else
                                            <img src="/assets/images/users/avatar-4.png" alt="" class="avatar-lg rounded-circle img-thumbnail">
                                        @endif
                                    </div>
                                    <h5 class="mt-3 mb-1">{{session('first_name')}} {{session('last_name')}} <a href="{{route('admin.profile.edit')}}"><span class="fa fa-edit"></span></a></h5>
                                    <p class="text-muted">{{ $profileData['title'] }}</p>
                                </div>
                                <hr class="my-4">
                                <div class="text-muted">
                                    <h5 class="font-size-16">About</h5>
                                    <p>{{ $profileData['user_desc'] }}</p>
                                    <div class="table-responsive mt-4">
                                        <div>
                                            <p class="mb-1">Name :</p>
                                            <h5 class="font-size-16">{{ $profileData['first_name'] }} {{ $profileData['last_name'] }}</h5> </div>
                                        <div class="mt-4">
                                            <p class="mb-1">Mobile :</p>
                                            <h5 class="font-size-16">{{ $profileData['user_phone'] }}</h5> </div>
                                        <div class="mt-4">
                                            <p class="mb-1">E-mail :</p>
                                            <h5 class="font-size-16">{{ $profileData['email'] }}</h5> </div>
                                        <div class="mt-4">
                                            <p class="mb-1">Location :</p>
                                            <h5 class="font-size-16">{{ $profileData['user_address'] }}</h5> </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="card mb-0">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#blogPosts" role="tab"> <i class="uil uil-user-circle font-size-20"></i> <span class="d-none d-sm-block">Blog Posts</span> </a>
                                </li>
                            </ul>
                            <!-- Tab content -->
                            <div class="tab-content p-4">
                                <div class="tab-pane active" id="blogPosts" role="tabpanel">
                                    <div>
                                        <div>
                                            <h5 class="font-size-16 mb-4">Blogs Posts</h5>
                                            <div class="table-responsive">
                                                <table class="table table-nowrap table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Product</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col" style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">01</th>
                                                            <td><a href="#" class="text-dark">Brand Logo Design</a></td>
                                                            <td> 18 Jun, 2020 </td>
                                                            <td> <span class="badge bg-soft-primary font-size-12">Open</span> </td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Another action</a> <a class="dropdown-item" href="#">Something else here</a> </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">02</th>
                                                            <td><a href="#" class="text-dark">Minible Admin</a></td>
                                                            <td> 06 Jun, 2020 </td>
                                                            <td> <span class="badge bg-soft-primary font-size-12">Open</span> </td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Another action</a> <a class="dropdown-item" href="#">Something else here</a> </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">03</th>
                                                            <td><a href="#" class="text-dark">Chat app Design</a></td>
                                                            <td> 28 May, 2020 </td>
                                                            <td> <span class="badge bg-soft-success font-size-12">Complete</span> </td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Another action</a> <a class="dropdown-item" href="#">Something else here</a> </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">04</th>
                                                            <td><a href="#" class="text-dark">Minible Landing</a></td>
                                                            <td> 13 May, 2020 </td>
                                                            <td> <span class="badge bg-soft-success font-size-12">Complete</span> </td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Another action</a> <a class="dropdown-item" href="#">Something else here</a> </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">05</th>
                                                            <td><a href="#" class="text-dark">Authentication Pages</a></td>
                                                            <td> 06 May, 2020 </td>
                                                            <td> <span class="badge bg-soft-success font-size-12">Complete</span> </td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"> <i class="uil uil-ellipsis-v"></i> </a>
                                                                    <div class="dropdown-menu dropdown-menu-end"> <a class="dropdown-item" href="#">Action</a> <a class="dropdown-item" href="#">Another action</a> <a class="dropdown-item" href="#">Something else here</a> </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
    </div>
@endsection



@section('extra-scripts')

@endsection