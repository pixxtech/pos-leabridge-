@extends('admin.app')
@section('title', 'Customer Registeration')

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
                        <h4 class="mb-0">Customer Registeration</h4>

                    </div>
                </div>
            </div>
               <div class="row">
                    <div class="col-12">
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
                    </div>
                </div>
            <div class="row">
            <form action="{{route('add.pos.customer')}}">
                
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label">Select Warehouse</label>
                        <select class="form-control select2" name="warehouse" id="warehouse" {{old('warehouse')}}>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{$warehouse['id']}}" {{(old('warehouse') == $warehouse['id']) ? 'selected' : ''}} >{{$warehouse['warehouse_name']}}</option>
                            @endforeach
                        </select>

                    </div>
                </div>
                
                <div class="col-sm-12">
                    <button class="btn btn-success" name="step_1" value="1">Open Registration Form</button>
                </div>
               
            </div>
        </div>
    </div>
</div>


@endsection



@section('extra-scripts')
<script>
$(document).ready(function(){
    daysheetCalculate();
});
$('.cash-notes').keyup(function(){
    daysheetCalculate();
});
</script>
@endsection
