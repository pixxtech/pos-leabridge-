@extends('admin.app')
@section('title', 'Edit Page')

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
                            <h4 class="mb-0">Edit Page</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                    <li class="breadcrumb-item active">Edit Page</li>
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
                        <form class="needs-validation" novalidate action="{{route('save.edit.page')}}" method="post" enctype="multipart/form-data">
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
                                                    <h5 class="font-size-16 mb-1">Edit Page</h5>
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
                                                            <label class="form-label" for="title">Page Title</label>
                                                            <input name="id" value="{{$page->id}}" type="hidden">
                                                            <input id="title" name="title" value="{{$page->title}}" type="text" class="form-control">
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="slug">Slug</label>
                                                            <input id="slug" name="slug" value="{{$page->slug}}" type="text" class="form-control">
                                                        </div>
                                                    </div>

                                                    @if($is_admin)
                                                        <div class="col-sm-6 col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="warehouse">Warehouse</label>
                                                                <select class="form-control select2" name="warehouse">
                                                                    <option value="0">Select</option>
                                                                    @foreach ($warehouses as $warehouse)
                                                                        <option value="{{$warehouse['id']}}" @if($warehouse['id'] == $page->warehouse) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Display On Main Menu</label>
                                                            <div class="square-switch">
                                                                <input type="checkbox" id="for_main_menu" name="for_main_menu" switch="info" value="1" @if($page->for_main_menu == '1') checked @endif>
                                                                <label for="for_main_menu" data-on-label="Yes" data-off-label="No"></label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Display On Footer Menu</label>
                                                            <div class="square-switch">
                                                                <input type="checkbox" id="for_footer_menu" name="for_footer_menu" switch="info" value="1" @if($page->for_footer_menu == '1') checked @endif>
                                                                <label for="for_footer_menu" data-on-label="Yes" data-off-label="No"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="description">Description</label>
                                                            <textarea class="form-control" id="description" name="description">{{$page->description}}</textarea>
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
                                                    <h5 class="font-size-16 mb-1">Featured Image</h5>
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
                                                    @if (!empty($page->featured_image))
                                                        <div class="preview-zone">    
                                                    @else
                                                        <div class="preview-zone hidden">
                                                    @endif
                                                            <div class="box box-solid">
                                                                <div class="box-body">
                                                                    @if (!empty($page->featured_image))
                                                                        <img class="mb-2" style="max-width:150px;" src="{{url('storage/')}}/{{$page->featured_image}}" alt="Profile Picture">
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="dropzone-wrapper">
                                                            <div class="dropzone-desc">
                                                                <i class="glyphicon glyphicon-download-alt"></i>
                                                                <p>Choose a featured image file or drag it here.</p>
                                                            </div>
                                                            <input type="file" name="featured_image" class="dropzone">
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
                                                            <input id="meta_title" name="meta_title" type="text" value="{{$page->meta_title}}" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="meta_keywords">Meta Keywords</label>
                                                            <input id="meta_keywords" name="meta_keywords" value="{{$page->meta_keywords}}" type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="meta_description">Meta Description</label>
                                                            <textarea class="form-control" id="meta_description" name="meta_description"  rows="3">{{$page->meta_description}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col text-end">
                                        <button class="btn btn-success form-control"> Edit Page </button>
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.js"></script>
<script>
    $(document).ready(function(){
        $("#description").summernote({
            placeholder: 'Post Description',
            tabsize: 2,
            height: 500
        });
        $("#title").focusout(function(){
            var title = $("#title").val();
            $.ajax({
                url: '{{route("pageSlug")}}',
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

        $('.note-btn.dropdown-toggle').click(function(){
            var data = $(this).attr('aria-label'); 
            //data = data.toLowerCase();
            if(data == 'Font Family'){
                data = 'fontname';
            }
            if(data == 'Paragraph'){
                data = 'para';
            }
            
            console.log(data.toLowerCase().replace(' ', ''));

            $('.note-'+data.toLowerCase().replace(' ', '')+' .dropdown-menu').toggleClass('open');
            if(data == 'More Color'){
                $('.note-color .dropdown-menu').toggleClass('open');
            }
        })

        $('.dropdown-menu').click(function(){
            // var data = $(this).attr('aria-label'); 
            // //data = data.toLowerCase();
            // console.log(data.toLowerCase().replace(' ', ''));
            $(this).removeClass('open');
        })

    });
    
</script>

<style>
    .note-editor .open{
          display:inline-block;
      }
  
      .dropdown-item, .dropdown-item i{
          color:#212529!important;
          visibility:visible!important;  
      }
      .note-icon-menu-check::before{
          display: none!important;
      }
  </style>
@endsection

