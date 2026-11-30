@extends('admin.app')
@section('title', 'Edit Slides')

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
                        <h4 class="mb-0">Edit Slides</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Slider</a></li>
                                <li class="breadcrumb-item active">Edit Slides</li>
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
            
            <form class="repeater settings" action="{{route('admin.settings.slider.edit', $slide->slider_id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            <div  class="mb-3 col-12">
                                <label class="form-label" for="slider_heading">Slider Heading</label>
                                <textarea class="form-control" name="slider_heading">{{$slide->slider_heading}}</textarea>
                            </div>

                            <div  class="mb-3 col-12">
                                <label class="form-label" for="slider_subheading">Slider Sub Heading</label>
                                <textarea class="form-control" name="slider_subheading">{{$slide->slider_subheading}}</textarea>
                            </div>

                            <div  class="mb-3 col-12">
                                <label class="form-label" for="subject" for="slider_tag">Slider Slogan</label>
                                <textarea class="form-control" name="slider_tag">{{$slide->slider_tag}}</textarea>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_button">Button Text</label>
                                <input type="text" class="form-control" name="slider_button" value="{{$slide->slider_button}}">
                            </div>
                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_button_link">Button Link</label>
                                <input type="text" class="form-control" name="slider_button_link" value="{{$slide->slider_button_link}}">
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_image">Slider Image</label>
                                <input type="file" class="form-control-file" name="slider_image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <img src="/storage/{{$slide->slider_image}}" alt="" class="img-thumbnail" style="max-width:100%;">
                        </div>
                    </div>      
                <div class="buttons mb-3">
                    <button type="submit" class="btn btn-success">Save Slide</button>
                </div>
                    
        </form>
            
            
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    
</div>
@endsection



@section('extra-scripts')
<script src="/assets/libs/jquery.repeater/jquery.repeater.min.js"></script>
<script src="/assets/js/pages/form-repeater.int.js"></script>

@endsection
