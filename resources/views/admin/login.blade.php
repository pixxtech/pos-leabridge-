@section("page-class") authentication-bg @endsection
@extends('admin.app')
@section('title', 'Admin Login')


@section('content')
<style>
    .footer{
        left:0;
    }
</style>

<div class="account-pages my-5 pt-sm-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="text-center">
                    <a href="{{route('homepage')}}" class="mb-5 d-block auth-logo">
                        @if (!empty($settings->admin_logo_dark))
                            <img src="/storage/{{$settings->admin_logo_dark}}" alt="" height="100" class="logo logo-dark">
                        @else
                            <img src="/assets/images/logo-dark.png" alt="" height="100" class="logo logo-dark">
                        @endif
                    </a>
                </div>
            </div>
        </div>
        <div class="row align-items-center justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="text-center mt-2">
                            <h5 class="text-primary">Welcome Back!</h5>
                        </div>
                        <div class="p-2 mt-4">
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    @foreach ($errors->all() as $err)
                                        <li>{{$err}}</li>
                                    @endforeach
                                </div>
                            @endif

                            @if(Session::get('error'))
                                <div class="alert alert-danger">
                                    {{Session::get('error')}}
                                </div>
                            @endif

                            <form action="{{route('admin.login')}}" method="POST">
                                @csrf
                                <input type="hidden" name='previous' value="{{ old('previous') ? old('previous') : @$previous_url['url'] }}"> 
                                <div class="mb-3">
                                    <label class="form-label" for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" value="{{ old('username') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="userpassword">Password</label>
                                    <input type="password" class="form-control" id="userpassword" name="userpassword" placeholder="Enter password">
                                </div>
                                <div class="mt-3 text-end">
                                    <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Log In</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->
</div>
@endsection
