@extends('admin.app')
@section('title', 'Edit Profile')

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
                            <h4 class="mb-0">Edit Profile</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Edit Profile</li>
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

                    @if(session()->has('err_message'))   
                        <div class="alert alert-danger">
                           {{session('err_message')}}
                        </div>
                    @endif
                    @if(session()->has('success_message'))   
                        <div class="alert alert-success">
                           {{session('success_message')}}
                        </div>
                    @endif
                
                <form class="needs-validation @if($errors->any()) {{'was-validated'}} @endif " novalidate action="/admin/profile/save" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="row">
                    <input type="hidden" name="user_id" value="{{$profileData['id']}}">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">General Details</h4>
                                <div class="mb-3 row">
                                    <label for="example-text-input" class="col-md-2 col-form-label">First Name</label>
                                    <div class="col-md-10">
                                    <input class="form-control" type="text" name="first_name" value="{{$profileData->first_name}}" id="example-text-input" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid Text.
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="example-search-input" class="col-md-2 col-form-label">Last Name</label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="text" name="last_name" value="{{$profileData->last_name}}" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid Text.
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="example-email-input" class="col-md-2 col-form-label">Email</label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="email" name="email" value="{{$profileData->email}}" id="example-email-input" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email.
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="example-tel-input" class="col-md-2 col-form-label">Telephone</label>
                                    <div class="col-md-10">
                                        <input class="form-control" type="tel" name="user_phone" value="{{$profileData->user_phone}}"  id="example-tel-input" required>
                                    </div>
                                    <div class="invalid-feedback">
                                        Please provide a valid Phone No.
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="user_address" class="col-md-2 col-form-label">Address</label>
                                    <div class="col-md-10">
                                        <textarea name="user_address" id="user_address" class="form-control" rows="3">{{$profileData->user_address}}</textarea>
                                        <div class="invalid-feedback">
                                            Please provide a valid Text.
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="user_desc" class="col-md-2 col-form-label">Description</label>
                                    <div class="col-md-10">
                                        <textarea name="user_desc" id="user_desc" class="form-control" rows="8">{{$profileData->user_desc}}</textarea>
                                        <div class="invalid-feedback">
                                            Please provide a valid Text.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
                <!-- end row -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Login Details</h4>
                                <div class="mt-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="username">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" placeholder="{{$profileData->username}} ---- Leave Empty if Unchanged">
                                        <div class="invalid-feedback">
                                            Please provide a valid username.
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Leave Empty if Unchanged">
                                        <div class="invalid-feedback">
                                            Please provide a valid Password.
                                        </div>
                                    </div>
                                </div>                
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Form Layout -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Profile Picture</h4>
                                @if ($profileData->user_profile)
                                <div class="preview-zone">    
                                @else
                                <div class="preview-zone hidden">
                                @endif
                                
                                <div class="box box-solid">
                                    <div class="box-header with-border">
                                    <div class="box-tools pull-right">
                                        <button type="button" class="btn btn-danger btn-xs remove-preview">
                                        <i class="fa fa-times"></i> Deselect the file
                                        </button>
                                    </div>
                                    </div>
                                    <div class="box-body">
                                        @if ($profileData->user_profile)
                                            <img class="mb-2" style="max-width:150px;" src="{{url('storage/')}}/{{$profileData->user_profile}}" alt="Profile Picture">
                                        @endif

                                    </div>
                                </div>
                                </div>
                                <div class="dropzone-wrapper">
                                <div class="dropzone-desc">
                                    <i class="glyphicon glyphicon-download-alt"></i>
                                    <p>Choose an image file or drag it here.</p>
                                </div>
                                <input type="file" name="user_profile" class="dropzone">
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>


                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mb-5">
                            <div class="card-body">
                                <h4 class="card-title">Custom Fields</h4>          
                            </div>
                        </div>
                    </div>
                </div>


                 <!-- Start Form Sizing -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mb-5">
                            <div class="card-body">
                                
                                <button type="submit" class="btn btn-primary form-control" >Submit</button>
                                   
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Form Sizing -->
            </form>
                
                
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        
    </div>
@endsection



@section('extra-scripts')

@endsection