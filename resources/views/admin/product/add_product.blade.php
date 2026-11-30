@extends('admin.app')

@section('title', 'Add Product')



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

                            <h4 class="mb-0">Add Product</h4>



                            <div class="page-title-right">

                                <ol class="breadcrumb m-0">

                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>

                                    <li class="breadcrumb-item active">Add Product</li>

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

                        <form class="repeater needs-validation" novalidate action="{{route('add.product')}}" method="post" enctype="multipart/form-data">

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

                                                            <label class="form-label" for="product_code">Barcode/POS Code</label>
                                                            <input id="product_code" name="product_code" value="{{old('product_code') ? old('product_code') : $latest_id}}" type="text" class="form-control" autofocus>
                                                            <small class='text-danger product-code-err'></small>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="prefered_code">Prefered Item Code</label>
                                                            <input id="prefered_code" name="prefered_code" value="{{old('prefered_code')}}" type="text" class="form-control">
                                                            <small class='text-danger prefered-code-err'></small>
                                                        </div>
                                                    </div>


                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="product_name">Product Name</label>
                                                            <input id="product_name" name="product_name" value="{{old('product_name')}}" type="text" class="form-control">
                                                        </div>
                                                    </div>



                                                    <div class="col-sm-6 col-md-4">

                                                        <div class="mb-3">

                                                            <label class="form-label" for="brand">Brand</label>

                                                            <select class="form-control select2" id='brands' name="brand">

                                                                <option value="0">Select</option>

                                                                @foreach ($brands as $brand)

                                                                    <option value="{{$brand['id']}}" {{($brand['id'] == 35 ? 'selected' : '')}}>{{$brand['brand_name']}}</option>

                                                                @endforeach

                                                            </select>
                                                            <span id="add_brand"><i class="fa fa-plus"></i> Add Brand</span>
                                                        </div>

                                                    </div>



                                                    <div class="col-sm-6 col-md-4">

                                                        <div class="mb-3">

                                                            <label class="form-label" class="control-label">Categories</label>

                                                            <select class="select2 form-control select2-multiple" name="category[]" id="categories" multiple="multiple" data-placeholder="Choose Categories ...">

                                                                @foreach ($categories as $category)

                                                                    <option value="{{$category['category_id']}}" {{($category['category_id'] == 53 ? 'selected' : '')}}>{{$category['category_name']}}</option>

                                                                @endforeach

                                                            </select>

                                                            <span id="add_category"><i class="fa fa-plus"></i> Add Category</span>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="product_type">Type</label>
                                                            <select id='types' class="form-control select2" name="product_type">
                                                                <option value="0">Select</option>
                                                                @foreach ($types as $type)
                                                                    <option value="{{$type['id']}}" {{(old('product_type') == $type['id']) ? 'selected' : (($type['id'] == 2 ? 'selected' : ''))  }} >{{$type['type_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                            {{-- <span id="add_type"><i class="fa fa-plus"></i> Add Type</span> --}}
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="product_condition">Condition</label>
                                                            <select class="form-control select2" name="product_condition">
                                                                @foreach ($conditions as $condition)
                                                                    <option value="{{$condition['id']}}" @if(old('product_condition') == $condition['id']) selected  @endif>{{$condition['condition_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="prefered_supplier">Prefered Supplier</label>
                                                            <select id='prefered_supplier' class="form-control select2" name="prefered_supplier">
                                                                <option value="0">Select</option>
                                                                @foreach ($suppliers as $supplier)
                                                                    <option value="{{$supplier['id']}}" {{(old('prefered_supplier') == $supplier['id']) ? 'selected' : ($supplier['id'] == 8 ? 'selected' : '') }} >{{$supplier['supplier_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                            {{-- <span id="add_type"><i class="fa fa-plus"></i> Add Type</span> --}}
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">Display On Website</label>
                                                            <div class="square-switch">
                                                                <input type="checkbox" id="for_website" name="for_website" switch="info" value="1" @if(old('for_website') == '1') checked @endif>
                                                                <label for="for_website" data-on-label="Yes" data-off-label="No"></label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div data-repeater-list="variation">
                                                    <div data-repeater-item class="row">
                                                        <hr />
                                                        <div class="col-sm-6 col-md-4">

                                                            <div class="mb-3">

                                                                <label class="form-label" for="pos_code">Barcode/POS Code</label>

                                                                <input id="pos_code" name="pos_code" value="{{old('pos_code') ? old('pos_code') : $latest_id}}" type="text" class="form-control">

                                                            </div>

                                                        </div>
                                                        <div class="col-sm-6 col-md-4">

                                                            <div class="mb-3">

                                                                <label class="form-label" for="variation_name">Variation Name</label>

                                                                <input id="variation_name" name="variation_name" value="{{old('variation_name') ? old('variation_name'): ''}}" type="text" class="form-control" required>

                                                            </div>

                                                        </div>

                                                        <div class="col-sm-6 col-md-4">

                                                            <div class="mb-3">

                                                                <label class="form-label" for="product_weight">Product Weight</label>

                                                                <input id="product_weight" name="product_weight" value="{{old('product_weight') ? old('product_weight'): '0'}}" type="text" class="form-control" >

                                                            </div>

                                                        </div>

                                                        <div class="col-sm-6 col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="frame_size">Frame Size</label>
                                                                <input id="frame_size" name="frame_size" value="{{old('frame_size') ? old('frame_size'): '0'}}" type="text" class="form-control" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="wheel_size">Wheel Size</label>
                                                                <input id="wheel_size" name="wheel_size" value="{{old('wheel_size') ? old('wheel_size'): '0'}}" type="text" class="form-control" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="colour">Colour</label>
                                                                <input id="colour" name="colour" value="{{old('colour') ? old('colour') : ''}}" type="text" class="form-control" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-5 col-md-3">

                                                            <div class="mb-3">

                                                                <label class="form-label" for="cost_price">Cost Price</label>

                                                                <input class="cost_price" id="cost_price" data-toggle="touchspin" value="@if(old('cost_price')) {{old('cost_price')}} @else 0.0 @endif" type="text" data-step="0.01" data-decimals="2" name="cost_price" data-bts-prefix="{{$settings->currency}}">

                                                            </div>

                                                        </div>

                                                        <div class="col-sm-5 col-md-3">

                                                            <div class="mb-3">

                                                                <label class="form-label" for="sale_price">Sale Price</label>

                                                                <input class="sale_price" id="sale_price" data-toggle="touchspin" value="@if(old('sale_price')) {{old('sale_price')}} @else 0.0 @endif" type="text" data-step="0.01" data-decimals="2" name="sale_price" data-bts-prefix="{{$settings->currency}}">

                                                            </div>

                                                        </div>
                                                        <div class="col-sm-2">
                                                            <input data-repeater-delete type="button" class="btn mt-4 btn-danger" value="Delete Variation"/>
                                                        </div>
                                                        <hr />
                                                    </div>
                                                </div>
                                                <div class="buttons mb-3">
                                                    <input data-repeater-create type="button" class="btn btn-info mt-3 mt-lg-0" value="Add Variations"/>
                                                </div>
                                                <div class="row">


                                                    <div class="col-12">

                                                        <div class="mb-3">

                                                            <label class="form-label" for="product_description">Product Description</label>

                                                            <textarea class="form-control" id="product_description" name="product_description">{{old('product_description')}}</textarea>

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

                                                    <h5 class="font-size-16 mb-1">Product Image and Gallery</h5>

                                                    <p class="text-muted text-truncate mb-0">Select Featured Image and Gallery</p>

                                                </div>

                                                <div class="flex-shrink-0"> <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>

                                            </div>

                                        </div>

                                    </a>

                                    <div id="addproduct-img-collapse" class="collapse" data-bs-parent="#addproduct-accordion">

                                        <div class="p-4 border-top">

                                           <div class="row">

                                                <div class="col-12">

                                                    <div class="preview-zone hidden" style="text-align:left;">

                                                        <div class="box box-solid">

                                                            <div class="box-body"></div>

                                                        </div>

                                                    </div>

                                                    <div class="dropzone-wrapper">

                                                        <div class="dropzone-desc">

                                                            <i class="glyphicon glyphicon-download-alt"></i>

                                                            <p>Choose a featured image file or drag it here.</p>

                                                        </div>

                                                        <input type="file" name="product_image" class="dropzone">

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-12 mt-4 mb-2">

                                                    <button class="btn btn-success btn-sm" id="add_gallery">Add More Pictures</button>

                                                </div>

                                                <div class="col-12">

                                                    <div class="gallery-add-area">

                                                        <div class="row">

                                                            <div class="gallery-image col-sm-4 col-md-2 mb-2">

                                                                <div class="preview-zone hidden">

                                                                    <div class="box box-solid">

                                                                        <div class="box-body"></div>

                                                                    </div>

                                                                </div>

                                                                <div class="dropzone-wrapper">

                                                                    <div class="dropzone-desc">

                                                                        <i class="glyphicon glyphicon-download-alt"></i>

                                                                        <p>Gallery Image</p>

                                                                    </div>

                                                                    <input type="file" name="gallery_image[]" class="dropzone">

                                                                </div>

                                                            </div>

                                                        </div>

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

                                                            <input id="meta_title" name="meta_title" type="text" value="{{old('meta_title')}}" class="form-control" required>

                                                            <input type="hidden" name="product_slug" id="slug" value="{{old('product_slug')}}">

                                                            <span id="product_slug" class="@if(old('meta_title')) {{''}} @else hidden @endif">Slug: {{old('product_slug')}}</span>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6">

                                                        <div class="mb-3">

                                                            <label class="form-label" for="meta_keywords">Meta Keywords</label>

                                                            <input id="meta_keywords" name="meta_keywords" value="{{old('meta_keywords')}}" type="text" class="form-control">

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6">

                                                        <div class="mb-3">

                                                            <label class="form-label" for="meta_description">Meta Description</label>

                                                            <textarea class="form-control" id="meta_description" name="meta_description"  rows="3">{{old('meta_description')}}</textarea>

                                                        </div>

                                                    </div>

                                                    <div class="col-sm-6">

                                                        <div class="mb-3">

                                                            <label class="form-label">Is Featured</label>

                                                            <div class="square-switch">

                                                                <input type="checkbox" id="is_featured" name="is_featured" switch="info" value="1" @if(old('is_featured')) checked @endif>

                                                                <label for="is_featured" data-on-label="Yes" data-off-label="No"></label>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="row mb-4">

                                    <div class="col text-end">

                                        <button class="btn btn-success form-control"> Add Product </button>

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

            </div>

        </div>



    </div>

@endsection


@section('extra-scripts')
<script src="/assets/libs/jquery.repeater/jquery.repeater.min.js"></script>
<script src="/assets/js/pages/form-repeater.int.js"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>

    $(document).ready(function(){

        $("#product_description").summernote({

            placeholder: 'Product Description',

            tabsize: 2,

            height: 100

        });
    });


    $('#add_category').click(function(){
        var cat = window.prompt('Add category name');
        var slug = '';
        $.ajax({
            url: '{{route("createCatSlug")}}',
            data: {title: cat},
            success: function(result){
                if(result != false){
                    if(result == ''){
                        alert("Category Cannot be created");
                        return;
                    }
                    $.ajax({
                        url: "{{route('add.instant.category')}}",
                        data: {
                            category_name: cat,
                            slug: result
                        },
                        success: function(r){
                            if(r != false){
                                $('#categories').html(r);
                                $(".select2").select2();
                                console.log(r);
                            }
                        },
                        error: function(e){
                            console.log(e);
                        }
                    });

                }
            }
        });

    });

    $('#add_brand').click(function(){
        var brand = window.prompt('Add Brand name');
        var slug = '';
        $.ajax({
            url: '{{route("createBrandSlug")}}',
            data: {title: brand},
            success: function(result){
                if(result != false){
                    if(result == ''){
                        alert("Brand Cannot be created");
                        return;
                    }
                    $.ajax({
                        url: "{{route('add.instant.brand')}}",
                        data: {
                            brand_name: brand,
                            slug: result
                        },
                        success: function(r){
                            if(r != false){
                                $('#brands').html(r);
                                $(".select2").select2();
                                console.log(r);
                            }
                        },
                        error: function(e){
                            console.log(e);
                        }
                    });

                }
            }
        });

    });

    $('#add_type').click(function(){
        var type = window.prompt('Add type name');
        $.ajax({
            url: "{{route('add.instant.type')}}",
            data: {
                type_name: type,
            },
            success: function(r){
                if(r != false){
                    $('#types').html(r);
                    $(".select2").select2();
                    console.log(r);
                }
            },
            error: function(e){
                console.log(e);
                alert('Type cannot be added: '+ e)
            }
        });
    });

    $('#product_code').keyup(function(){
        $('#pos_code').val($('#product_code').val());
        setTimeout(function(){
            $.ajax({
                url: "{{route('check.pos.code')}}",
                data: {code: $('#product_code').val()},
                success: function(r){
                    if(r != false){
                        $('#product_code').addClass('border border-danger');
                        $('#product_code').removeClass('border border-success');
                        $('.product-code-err').removeClass('text-sucess');
                        $('.product-code-err').addClass('text-danger');
                        $('.product-code-err').text('This Code is already in use!');
                    }else{
                        $('#product_code').removeClass('border border-danger');
                        $('#product_code').addClass('border border-success');
                        $('.product-code-err').removeClass('text-danger');
                        $('.product-code-err').addClass('text-success');
                        $('.product-code-err').text('This Code elligible for use!');

                    }
                },
                error: function(err){
                    console.log(err)
                }
            });
            $('.sale_price').val($('#sale_price').val());
        }, 800);
    });

    // $('#product_code').change(function(){

    //         setTimeout(function(){

    //             var code = $('#product_code').val();

    //             if(code == '' || code <= 0){

    //                 alert('No UPC code was entered');

    //             }else{

    //                 $.ajax({

    //                     url: "{{route('scan.barcode')}}",

    //                     data: {code: code},

    //                     success: function(result){

    //                         var r = JSON.parse(result);

    //                         if(r.code == 'OK'){

    //                             if(r.total == 1){

    //                                 var item = r.items[0];

    //                                 $('#product_name').val(item.title);

    //                                 $('#product_description').text(item.description);

    //                                 $('.note-placeholder').hide();

    //                                 $(".note-editable").text(item.description);

    //                                 console.log(item);

    //                             }else{

    //                                 alert('No Product Was found Kindly enter data manually');

    //                             }

    //                         }else{

    //                             alert('No Product Was found Kindly enter data manually');

    //                             console.log(r);

    //                         }



    //                     }

    //                 });

    //             }

    //             //console.log(code);

    //             }, 800);
    //     // }

    // });

</script>

<style>
    #add_category{
        cursor: pointer;
    }
</style>

@endsection



