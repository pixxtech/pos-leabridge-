@extends('admin.app')
@section('title', 'Add Instant Product')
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
                            <h4 class="mb-0">Add Instant Product</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Add Instant Product</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-12">
                        <button class="mb-3 main-btn btn btn-warning camera-modal-btn" data-toggle="modal" data-target="#camBarcode"><i class="dripicons-camera"></i> Barcode Cam</button>
                    </div>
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
                        <form class="repeater needs-validation" novalidate action="{{route('add.instant.product')}}" method="post">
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
                                                    <h5 class="font-size-16 mb-1">Product Information</h5>
                                                    <p class="text-muted text-truncate mb-0">Fill all information below</p>
                                                </div>
                                                <div class="flex-shrink-0"> <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                            </div>
                                        </div>
                                    </a>


                                    <div id="addproduct-billinginfo-collapse" class="collapse show" data-bs-parent="#addproduct-accordion">
                                        <div class="p-4 border-top">
                                                <div class="row">
                                                    @if($is_admin)
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="warehouse">Warehouse</label>
                                                            <select class="form-control select2" id="warehouse" name="warehouse">
                                                                @foreach ($warehouses as $warehouse)
                                                                    <option value="{{$warehouse['id']}}" {{$warehouse['id'] == '5' ? 'selected' : ''}}>{{$warehouse['warehouse_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="product_code">Barcode/POS Code</label>
                                                            <input id="product_code" name="product_code" value="{{old('product_code') ? old('product_code') : ''}}" type="text" class="form-control" autofocus>
                                                            <input id="pos_code" type='hidden' value="">
                                                            <small class='text-danger product-code-err'></small>
                                                        </div>
                                                    </div>
                                                     <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="prefered_code">Prefered Code</label>
                                                            <input id="prefered_code" name="prefered_code" value="{{old('prefered_code') ? old('prefered_code') : ''}}" type="text" class="form-control" autofocus>
                                                            <small class='text-danger prefered-code-err'></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="product_name">Product Name</label>
                                                            <input id="product_name" name="product_name" value="{{old('product_name')}}" type="text" class="form-control">
                                                            <input type="hidden" name="product_slug" id="slug" value="{{old('product_slug')}}">
                                                            <input type="hidden" name="already_in_use" id="already_in_use" value="{{old('already_in_use') ? old('already_in_use') : '0'}}">
                                                            <input type="hidden" name="product_id" id="product_id" value="{{old('product_id') ? old('product_id') : '0'}}">
                                                            <input type="hidden" name="variation_id" id="variation_id" value="{{old('variation_id') ? old('variation_id') : '0'}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="brand">Brand</label>
                                                            <select class="form-control select2" id='brands' name="brand">
                                                                @foreach ($brands as $brand)
                                                                    <option value="{{$brand['id']}}" {{($brand['id'] == old('brand') ? 'selected' : ($brand['id'] == '35' ? 'selected' : ''))}}>{{$brand['brand_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                            <span id="add_brand"><i class="fa fa-plus"></i> Add Brand</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" class="control-label">Category</label>
                                                            <select class="select2 form-control" name="category" id="categories" data-placeholder="Choose Categories ...">
                                                                @foreach ($categories as $category)
                                                                    <option value="{{$category['category_id']}}" {{(old('category')) ? 'selected' : ($category['category_id'] == '51' ? 'selected' : '')}}>{{$category['category_name']}}</option>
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
                                                            <select class="form-control select2" name="product_condition" id="product_condition">
                                                                @foreach ($conditions as $condition)
                                                                    <option value="{{$condition['id']}}" @if(old('product_condition') == $condition['id']) selected  @endif>{{$condition['condition_name']}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="cost_price">Cost Price</label>
                                                            <input class="cost_price" id="cost_price" data-toggle="touchspin" value="@if(old('cost_price')) {{old('cost_price')}} @else 0.0 @endif" type="text" data-step="0.01" data-decimals="2" name="cost_price" data-bts-prefix="{{$settings->currency}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="sale_price">Sale Price</label>
                                                            <input class="sale_price" id="sale_price" data-toggle="touchspin" value="@if(old('sale_price')) {{old('sale_price')}} @else 0.0 @endif" type="text" data-step="0.01" data-decimals="2" name="sale_price" data-bts-prefix="{{$settings->currency}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label" for="available_quantity">Available Quantity</label>
                                                            <input name="available_quantity" id="available_quantity" data-toggle="touchspin" value="{{(old('available_quantity')) ? old('available_quantity') : '0' }}" type="number" >
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <input name="is_taxable" id="is_taxable" value="1" type="checkbox" checked>
                                                            <label class="form-label" for="is_taxable"> Is Product Taxable</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr />
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col text-end">
                                        <button class="btn btn-success form-control"> Add Instant Product </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
    <div class="mb-3 mt-3 pb-3 pt-3 checking"></div>
    <div id="camBarcode" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">Cam Barcode Scanner </h5>
                    <button class="camera-modal-btn-close btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                </div>
                <div class="modal-body">
                    <div id="camera-area"></div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra-scripts')
{{-- <script src="//code.jquery.com/jquery-1.11.0.min.js"></script> --}}
<script type="text/javascript" src="/assets/pos/js/quagga.js"></script>
<script>
    $('#add_category').click(function(){
        var cat = window.prompt('Add category name');
        var slug = '';
        console.log(cat);
        $.ajax({
            url: '{{route("createCatSlug")}}',
            data: {title: cat},
            success: function(result){
                console.log(result);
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
                            console.log(r);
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
                console.log(result);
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
                            console.log(r);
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

    var typingTimer;
    var doneTypingInterval = 800;
    $('#product_code').keydown(function(e){
        if(e.which == 13){
            $('#product_name').focus();
            e.preventDefault();
            return false;
        }
    });

    $('#product_code').keypress(function(e){
        if(e.which == 13){
            $('#product_name').focus();
            e.preventDefault();
            return false;
        }
    });

    $(document).on('input', '#product_code' ,function(e){
        var code = $('#product_code').val();
        {{-- $('.checking').append(code);
        $('.checking').append('<br><br>'); --}}
        if(e.which == 13){
            $('#product_name').focus();
            e.preventDefault();
            return false;
        }
        if(code != '' && code.length > 6){
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function(){
                $('#pos_code').val(code);
                LoadProductFromCode(code)
                }
                , 800);
        }
    });

    Quagga.onDetected(function(r) {
        var code = r.codeResult.code;
        $('#product_code').val(code);
        LoadProductFromCode(code);
        $('#camBarcode').modal('hide');
        //$('.checking').append(r.codeResult.format);
        //$('.checking').append('<br><br>');
        Quagga.stop();
    });
    $('.camera-modal-btn-close').click(function(){
        Quagga.stop();
        $('#camBarcode').modal('hide');
    });
    $('.camera-modal-btn').click(function(){
            $('#camBarcode').modal('show');
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#camera-area') // Or '#yourElement' (optional)
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        //'ean_8_reader',
                        'code_39_reader',
                        'code_39_vin_reader',
                        'codabar_reader',
                        'upc_reader',
                        'upc_e_reader',
                        //'i2of5_reader',
                        //'2of5_reader',
                        'code_93_reader'
                    ],
                    multiple: false
                }
            }, function(err) {
                if (err) {
                    console.log(err);
                    return;
                }
                //console.log("Initialization finished. Ready to start");
                Quagga.start();
            });
    });

    function LoadProductFromCode(code){
        var w = $('#warehouse').val();
        @if($is_admin)
            if(w == null || w == 0){
                alert('Select a Shop first');
            }
        @endif

        $.ajax({
            url: "{{route('check.pos.code')}}",
            data: {code: code, warehouse: w},
            success: function(r){
                if(r != false){
                    console.log(r);
                    $('#already_in_use').val(1);
                    $('#variation_id').val(r.product.variation_id);
                    $('#product_id').val(r.product.p_id);
                    $('#product_name').val(r.product.variation_name);
                    $('#brands').val(r.product.brand);
                    $('#categories').val(r.product.category);
                    $('#types').val(r.product.product_type);
                    $('#product_condition').val(r.product.product_condition);
                    $('#cost_price').val(r.product.cost_price);
                    $('#sale_price').val(r.product.sale_price);
                    $('#available_quantity').val(r.product_stock);
                    $('#prefered_code').val(r.prefered_code);
                    if(r.is_taxable == '1'){
                        $('#is_taxbale').prop('checked', true);
                    }else{
                        $('#is_taxbale').prop('checked', false);
                    }
                    $('#product_code').addClass('border border-danger');
                    $('#product_code').removeClass('border border-success');
                    $('.product-code-err').removeClass('text-sucess');
                    $('.product-code-err').addClass('text-danger');
                    $('.product-code-err').text('This Code is already in use!');
                }else{
                    $('#already_in_use').val(0);
                    $('#variation_id').val(0);
                    $('#product_id').val(0);
                    $('#product_name').val('');
                    $('#available_quantity').val(0);
                    $('#is_taxbale').prop('checked', true);
                    $('#product_code').removeClass('border border-danger');
                    $('#product_code').addClass('border border-success');
                    $('.product-code-err').removeClass('text-danger');
                    $('.product-code-err').addClass('text-success');
                    $('.product-code-err').text('This Code elligible for use!');
                }
                $(".select2").select2();
            },
            error: function(err){
                console.log(err)
            }
        });
    }
</script>
<style>
    #add_category{
        cursor: pointer;
    }
    #camera-area video, #camera-area canvas{
        width:100%;
    }
</style>
@endsection
