@extends('admin.app')
@section('title', 'Edit Service')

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
                            <h4 class="mb-0">Edit Service</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Services</a></li>
                                    <li class="breadcrumb-item active">Edit Service</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-12">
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
                        <form class="needs-validation" novalidate action="{{route('save.edit.service')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div id="addproduct-accordion" class="custom-accordion">
                                <div class="card">
                                    <a href="#addproduct-billinginfo-collapse" class="text-dark" data-bs-toggle="collapse" aria-expanded="true" aria-controls="addproduct-billinginfo-collapse">
                                        <div class="p-4">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar-xs">
                                                        <div class="avatar-title rounded-circle bg-soft-primary text-primary"> 01 </div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h5 class="font-size-16 mb-1">Billing Info</h5>
                                                    <p class="text-muted text-truncate mb-0">Fill all information below</p>
                                                </div>
                                                <div class="flex-shrink-0"> <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <div id="addproduct-billinginfo-collapse" class="collapse show" data-bs-parent="#addproduct-accordion">
                                        <div class="p-4 border-top">
                                                <div class="row">
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="service_name">Service Name</label>
                                                            <input name="id" value="{{$service->id}}" type="hidden">
                                                            <input id="service_name" name="service_name" value="{{$service->service_name}}" type="text" class="form-control">
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="pos_code">POS Code</label>
                                                            <input id="pos_code" name="pos_code" value="{{$service->pos_code}}" type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="service_price">Sale Price</label>
                                                            <input data-toggle="touchspin" value="@if(!empty($service->service_price)) {{$service->service_price}} @else 0.0 @endif" type="text" data-step="0.1" data-decimals="2" name="service_price" data-bts-prefix="{{$settings->currency}}">
                                                        </div>
                                                    </div>
                                                    @if($is_admin)
                                                        <div class="col-sm-6 col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="warehouse">Warehouse</label>
                                                                <select class="form-control select2" name="warehouse">
                                                                    <option value="0">Select</option>
                                                                    @foreach ($warehouses as $warehouse)
                                                                        <option value="{{$warehouse['id']}}" @if($service->warehouse == $warehouse['id']) selected @endif >{{$warehouse['warehouse_name']}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>    
                                                    @endif
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="service_description">Service Description</label>
                                                            <textarea class="form-control" id="service_description" name="service_description">{{$service->service_description}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <a href="#addproduct-img-collapse" class="text-dark collapsed" data-bs-toggle="collapse" aria-haspopup="true" aria-expanded="false" aria-haspopup="true" aria-controls="addproduct-img-collapse">
                                        <div class="p-4">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar-xs">
                                                        <div class="avatar-title rounded-circle bg-soft-primary text-primary"> 02 </div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h5 class="font-size-16 mb-1">Service Image</h5>
                                                    <p class="text-muted text-truncate mb-0">Select Featured Image</p>
                                                </div>
                                                <div class="flex-shrink-0"> <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <div id="addproduct-img-collapse" class="collapse" data-bs-parent="#addproduct-accordion">
                                        <div class="p-4 border-top">
                                           <div class="row">
                                                <div class="col-12">
                                                    @if (!empty($service->service_image))
                                                        <div class="preview-zone">    
                                                    @else
                                                        <div class="preview-zone hidden">
                                                    @endif
                                                            <div class="box box-solid">
                                                                <div class="box-body">
                                                                    @if (!empty($service->service_image))
                                                                        <img class="mb-2" style="max-width:150px;" src="{{url('storage/')}}/{{$service->service_image}}" alt="Profile Picture">
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dropzone-wrapper">
                                                            <div class="dropzone-desc">
                                                                <i class="glyphicon glyphicon-download-alt"></i>
                                                                <p>Choose a featured image file or drag it here.</p>
                                                            </div>
                                                            <input type="file" name="service_image" class="dropzone">
                                                        </div>  
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <a href="#addproduct-metadata-collapse" class="text-dark collapsed" data-bs-toggle="collapse" aria-haspopup="true" aria-expanded="false" aria-haspopup="true" aria-controls="addproduct-metadata-collapse">
                                        <div class="p-4">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar-xs">
                                                        <div class="avatar-title rounded-circle bg-soft-primary text-primary"> 03 </div>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h5 class="font-size-16 mb-1">Meta Data</h5>
                                                    <p class="text-muted text-truncate mb-0">For Search Engine SEO</p>
                                                </div>
                                                <div class="flex-shrink-0"> <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                            </div>
                                        </div>
                                    </a>
                                    <div id="addproduct-metadata-collapse" class="collapse" data-bs-parent="#addproduct-accordion">
                                        <div class="p-4 border-top">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="meta_title">Meta title</label>
                                                            <input id="meta_title" name="meta_title" type="text" value="{{$service->meta_title}}" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="slug">Slug</label>
                                                            <input id="slug" name="slug" type="text" value="{{$service->slug}}" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="meta_keywords">Meta Keywords</label>
                                                            <input id="meta_keywords" name="meta_keywords" value="{{$service->meta_keywords}}" type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="meta_description">Meta Description</label>
                                                            <textarea class="form-control" id="meta_description" name="meta_description"  rows="3">{{$service->meta_description}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col text-end">
                                        <button class="btn btn-success form-control"> Edit Service </button>
                                    </div>
                                    <!-- end col -->
                                </div>
                            </div>
                        </form> 
                        <!-- end card -->
                    </div> <!-- end col -->
                
                   
                </div>


                <div class="row">
                    <div class="col-lg-12">
                        
                    </div>
                </div>
                <!-- end row -->
                
                
                
            </div> <!-- container-fluid -->
        </div>
        
    </div>
@endsection



@section('extra-scripts')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function(){
        $("#service_description").summernote({
            placeholder: 'Service Description',
            tabsize: 2,
            height: 100
        });
        $("#service_name").keyup(function(){
            $("#meta_title").val($("#service_name").val());
        });

        $("#service_name").focusout(function(){
            var title = $("#service_name").val();
            $.ajax({
                url: '{{route("createServiceSlug")}}',
                data: {title: title},
                success: function(result){
                    console.log(result);
                    if(result != false){
                        $("#service_slug").html("Slug: " + result);
                        $("#slug").val(result);
                        $("#service_slug").removeClass('hidden');
                    }
                }
            });
        });
    });
</script>
@endsection

