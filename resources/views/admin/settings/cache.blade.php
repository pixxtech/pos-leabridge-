@extends('admin.app')
@section('title', 'Cache')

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
                        <h4 class="mb-0">Cache</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">Cache</li>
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
            
            <form class="" action="{{route('admin.cache')}}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-12 mb-2 align-self-center">
                        <button type="submit" class="btn btn-info" name="cache_clear" value="1">Clear All Cache</button>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-warning">
                            Use Caution while deleteing the Cache.
                        </div>
                    </div>
                </div>                                  
        </form>
            
            
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    
</div>
@endsection



@section('extra-scripts')

@endsection
