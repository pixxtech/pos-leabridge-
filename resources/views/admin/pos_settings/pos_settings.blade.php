<?php 
use App\Models\States;
?>
@extends('admin.app')
@section('title', 'POS Settings')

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
                        <h4 class="mb-0">POS Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">POS Settings</li>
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
