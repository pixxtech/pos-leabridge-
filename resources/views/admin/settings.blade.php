<?php 
use App\Models\States;
?>
@extends('admin.app')
@section('title', 'Settings')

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
                        <h4 class="mb-0">Main Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">Main Settings</li>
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
            
            <form class="settings needs-validation @if($errors->any()) {{'was-validated'}} @endif" novalidate action="/admin/settings/save" method="POST" enctype="multipart/form-data">
                @csrf
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">General Settings</h4>

                            <div class="mb-3 row">
                                <label for="example-text-input" class="col-md-2 col-form-label">Website Name</label>
                                <div class="col-md-10">
                                <input class="form-control" type="text" name="web_name" value="{{$settings->web_name}}" id="example-text-input" required>
                                    <div class="invalid-feedback">
                                        Please provide a valid Text.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="currency_title" class="col-md-2 col-form-label">Currency Title</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="text" name="currency_title" value="{{$settings->currency_title}}" id="currency_title" required>
                                    <div class="invalid-feedback">
                                        Currency Must be a Title.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="currency" class="col-md-2 col-form-label">Currency Symbol</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="text" name="currency" value="{{$settings->currency}}" id="currency" required>
                                    <div class="invalid-feedback">
                                        Currency Must be a Symbol.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="admin_mail" class="col-md-2 col-form-label">Admin Email</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="email" name="admin_mail" value="{{$settings->admin_mail}}" id="admin_mail" required>
                                    <div class="invalid-feedback">
                                        Please provide a valid email.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="admin_phone" class="col-md-2 col-form-label">Telephone</label>
                                <div class="col-md-10">
                                    <input class="form-control" type="tel" name="admin_phone" value="{{$settings->admin_phone}}"  id="admin_phone" required>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid Phone No.
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="web_address" class="col-md-2 col-form-label">Address</label>
                                <div class="col-md-10">
                                    <textarea class="form-control" name="web_address" id="web_address" required>{{$settings->web_address}}</textarea>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid Text.
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="country" class="col-md-2 col-form-label">Default Country</label>
                                <div class="col-md-10">
                                    <select class="form-control select2" name="country" id="country">
                                        <option value="0">Select</option>
                                        @foreach ($countries as $country)
                                            <option value="{{$country['id']}}" @if($country['id'] == $settings->country) selected @endif>{{$country['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid Text.
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="state" class="col-md-2 col-form-label">Default State</label>
                                <div class="col-md-10">
                                    @php
                                        $states = States::where('country_id', $settings->country)->get();
                                    @endphp
                                    <select class="form-control select2" name="state" id="state">
                                        <option value="0">Select</option>
                                        @foreach ($states as $state)
                                            <option value="{{$state['id']}}" @if($state['id'] == $settings->state) selected @endif>{{$state['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid Text.
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="warehouse" class="col-md-2 col-form-label">Default Warehouse</label>
                                <div class="col-md-10">
                                    <select class="form-control select2" name="warehouse" id="warehouse">
                                        <option value="0">Select</option>
                                        @foreach ($warehouses as $warehouse)
                                            <option value="{{$warehouse['id']}}" @if($warehouse['id'] == $settings->warehouse) selected @endif>{{$warehouse['warehouse_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Please provide a valid Text.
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
                            <h4 class="card-title">Social Media Details</h4>
                            <div class="mt-4">
                                <div class="mb-3">
                                    <label class="form-label" for="facebook_link"><i class="fa fa-facebook"></i> Facebook</label>
                                    <input type="url" class="form-control" id="facebook_link" name="facebook_link" value="{{$settings->facebook_link}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Url.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="twitter_link"><i class="fa fa-twitter"></i> Twitter</label>
                                    <input type="url" class="form-control" id="twitter_link" name="twitter_link" value="{{$settings->twitter_link}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Url.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="instagram_link"><i class="fa fa-instagram"></i> Instagram</label>
                                    <input type="url" class="form-control" id="instagram_link" name="instagram_link" value="{{$settings->instagram_link}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Url.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="tiktok_link"><i class="fa fa-tiktok"></i> Tik Tok</label>
                                    <input type="url" class="form-control" id="tiktok_link" name="tiktok_link" value="{{$settings->tiktok_link}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Url.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="youtube_link"><i class="fa fa-youtube"></i> YouTube</label>
                                    <input type="url" class="form-control" id="youtube_link" name="youtube_link" value="{{$settings->youtube_link}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Url.
                                    </div>
                                </div>                                        
                            </div>



                            

                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Form Layout -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Search Engine Details</h4>
                            <div class="mt-4">
                                <div class="mb-3">
                                    <label class="form-label" for="google_verification"><i class="fa fa-facebook"></i> Google Verification</label>
                                    <input type="text" class="form-control" id="google_verification" name="google_verification" value="{{$settings->google_verification}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Text.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="bing_verification"><i class="fa fa-twitter"></i> Bing Verification</label>
                                    <input type="text" class="form-control" id="bing_verification" name="bing_verification" value="{{$settings->bing_verification}}">
                                    <div class="invalid-feedback">
                                        Please provide a valid Text.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <div class="">
                                        <textarea class="form-control" name="meta_description" id="meta_description" required>{{$settings->meta_description}}</textarea>
                                    </div>
                                    <div class="invalid-feedback">
                                        Please provide a valid Text.
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <div class="">
                                        <textarea class="form-control" name="meta_keywords" id="meta_keywords" required>{{$settings->meta_keywords}}</textarea>
                                    </div>
                                    <div class="invalid-feedback">
                                        Please provide a valid Text.
                                    </div>
                                </div>
                                                                       
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">POS Settings</h4>
                            <div class="mt-4">
                                <div class="mb-3">
                                    <label class="form-label" class="control-label">Categories to show as Button</label>
                                    <select class="select2 form-control select2-multiple" name="category[]" id="categories" multiple="multiple" data-placeholder="Choose Categories ...">
                                        @foreach ($categories as $category)
                                            <option value="{{$category['category_id']}}" {{(in_array( $category['category_id'], explode(',', $settings->pos_categories))) ? 'selected' : ''}} >{{$category['category_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" class="control-label">Brands to show as Button</label>
                                    <select class="select2 form-control select2-multiple" name="brand[]" id="brands" multiple="multiple" data-placeholder="Choose Brands ...">
                                        @foreach ($brands as $brand)
                                            <option value="{{$brand['id']}}" {{(in_array( $brand['id'], explode(',', $settings->pos_brands))) ? 'selected' : ''}}>{{$brand['brand_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" class="control-label">Types to show as Button</label>
                                    <select class="select2 form-control select2-multiple" name="type[]" id="types" multiple="multiple" data-placeholder="Choose types ...">
                                        @foreach ($types as $type)
                                            <option value="{{$type['id']}}" {{(in_array( $type['id'], explode(',', $settings->pos_types))) ? 'selected' : ''}}>{{$type['type_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                                                       
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-5">
                        <div class="card-body">
                            <h4 class="card-title">Logos</h4>
                            <div class="row">
                                <div class="col-sm-6 col-md-3 mt-3">
                                    <h6>Admin Panel Logo Light</h6>
                                    
                                     @if ($settings->admin_logo_light)
                                    <div class="preview-zone">    
                                    @else
                                    <div class="preview-zone hidden">
                                    @endif
                                        <div class="box box-solid">
                                            <div class="box-body">
                                                @if ($settings->admin_logo_light)
                                                    <img class="mb-2" style="max-width:150px;" src="/storage/{{$settings->admin_logo_light}}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropzone-wrapper">
                                        <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <p>Choose an image or drag it here.</p>
                                        </div>
                                        <input type="file" name="admin_logo_light" class="dropzone">
                                    </div>  
                                </div>
                                <div class="col-sm-6 col-md-3 mt-3">
                                    <h6>Admin Panel Logo Dark</h6>
                                    
                                     @if ($settings->admin_logo_dark)
                                    <div class="preview-zone">    
                                    @else
                                    <div class="preview-zone hidden">
                                    @endif
                                        <div class="box box-solid">
                                            <div class="box-body">
                                                @if ($settings->admin_logo_dark)
                                                    <img class="mb-2" style="max-width:150px;" src="/storage/{{$settings->admin_logo_dark}}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropzone-wrapper">
                                        <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <p>Choose an image or drag it here.</p>
                                        </div>
                                        <input type="file" name="admin_logo_dark" class="dropzone">
                                    </div>  
                                </div>
                                <div class="col-sm-6 col-md-3 mt-3">
                                    <h6>Admin Panel Logo Small</h6>
                                    
                                     @if ($settings->admin_logo_small)
                                    <div class="preview-zone">    
                                    @else
                                    <div class="preview-zone hidden">
                                    @endif
                                        <div class="box box-solid">
                                            <div class="box-body">
                                                @if ($settings->admin_logo_small)
                                                    <img class="mb-2" style="max-width:150px;" src="/storage/{{$settings->admin_logo_small}}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropzone-wrapper">
                                        <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <p>Choose an image or drag it here.</p>
                                        </div>
                                        <input type="file" name="admin_logo_small" class="dropzone">
                                    </div>  
                                </div>
                                <div class="col-sm-6 col-md-3 mt-3">
                                    <h6>Frontend Logo</h6>
                                    @if ($settings->frontend_logo)
                                    <div class="preview-zone">    
                                    @else
                                    <div class="preview-zone hidden">
                                    @endif
                                        <div class="box box-solid">
                                            <div class="box-body">
                                                @if ($settings->frontend_logo)
                                                    <img class="mb-2" style="max-width:150px;" src="/storage/{{$settings->frontend_logo}}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropzone-wrapper">
                                        <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <p>Choose an image or drag it here.</p>
                                        </div>
                                        <input type="file" name="frontend_logo" class="dropzone">
                                    </div>  
                                </div>
                                <div class="col-sm-6 col-md-3 mt-3">
                                    <h6>Favicon</h6>
                                    @if ($settings->favicon)
                                    <div class="preview-zone">    
                                    @else
                                    <div class="preview-zone hidden">
                                    @endif
                                        <div class="box box-solid">
                                            <div class="box-body">
                                                @if ($settings->favicon)
                                                    <img class="mb-2" style="max-width:150px;" src="/storage/{{$settings->favicon}}" alt="">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dropzone-wrapper">
                                        <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <p>Choose an image or drag it here.</p>
                                        </div>
                                        <input type="file" name="favicon" class="dropzone">
                                    </div>  
                                </div>
                            </div>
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
<script>
    $('select#country').change(function(){
        console.log('working')
        var c = $('select#country').val();
        $.ajax({
            url: '/getstates/'+c,
            success: function(r){
                $('select#state').html(r);
                $('select#state').select2();
            }
        });
    });

</script>
@endsection
