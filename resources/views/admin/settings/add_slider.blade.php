@extends('admin.app')
@section('title', 'Add Slides')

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
                        <h4 class="mb-0">Add Slides</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Slider</a></li>
                                <li class="breadcrumb-item active">Add Slides</li>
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
            
            <form class="repeater settings" action="{{route('admin.settings.slider.add')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div data-repeater-list="slide">
                    <div data-repeater-item class="row">
                        <div class="col-12 mb-2 align-self-center">
                            <div class="d-grid">
                                <input data-repeater-delete type="button" class="btn btn-danger" value="Delete Slide"/>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div  class="mb-3 col-12">
                                <label class="form-label" for="slider_heading">Slider Heading</label>
                                <textarea class="form-control" name="slider_heading"></textarea>
                            </div>

                            <div  class="mb-3 col-12">
                                <label class="form-label" for="slider_subheading">Slider Sub Heading</label>
                                <textarea class="form-control" name="slider_subheading"></textarea>
                            </div>

                            <div  class="mb-3 col-12">
                                <label class="form-label" for="subject" for="slider_tag">Slider Slogan</label>
                                <textarea class="form-control" name="slider_tag"></textarea>
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_button">Button Text</label>
                                <input type="text" class="form-control" name="slider_button">
                            </div>
                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_button_link">Button Link</label>
                                <input type="text" class="form-control" name="slider_button_link">
                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label" for="slider_image">Slider Image</label>
                                <input type="file" class="form-control-file" name="slider_image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            
                        </div>
                    </div>
                </div>                
                <div class="buttons mb-3">
                    <input data-repeater-create type="button" class="btn btn-info mt-3 mt-lg-0" value="Add More Slides"/>    
                    <button type="submit" class="btn btn-success">Save Slides</button>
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
