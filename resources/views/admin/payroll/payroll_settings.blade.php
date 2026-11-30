<?php 
use App\Models\States;
?>
@extends('admin.app')
@section('title', 'Payroll Settings')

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
                        <h4 class="mb-0">Payroll Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Payroll</a></li>
                                <li class="breadcrumb-item active">Payroll Settings</li>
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
            
            <form class="settings" action="/admin/settings/save" method="POST">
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
