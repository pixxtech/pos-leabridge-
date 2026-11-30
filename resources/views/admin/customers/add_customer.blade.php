<?php
    use App\Models\Country;
    use App\Models\States;
?>
@extends('admin.app')
@section('title', 'Add Customer')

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
                            <h4 class="mb-0">Add Customer</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Add Customer</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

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
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add Customer</h4>
                                <form class="needs-validation" novalidate action="{{route('add.customer')}}" method="post" enctype="multipart/form-data" autocomplete="off">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="customer_name">Customer Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Customer Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="customer_phone">Phone Number</label>
                                                <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone Number">
                                                <div class="invalid-feedback">
                                                    Provide a Correct Phone Number
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="customer_email">Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Customer Email" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Email Address
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>Country<span class="text-danger">*</span></label>
                                                <select class="select2 form-control" id='country' name="country">
                                                    @foreach (Country::all() as $c)
                                                    <option value="{{$c->id}}" {{($c->id == $settings->country) ? 'selected' : ''}}>{{$c->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>State<span class="text-danger">*</span></label>
                                                <select class="select2 form-control" id='state' name="state">
                                                    @foreach (States::where('country_id', $settings->country)->get() as $s)
                                                    <option value="{{$s->id}}" {{($s->id == $settings->state) ? 'selected' : ''}}>{{$s->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>Address<span class="text-danger">*</span></label>
                                                <input type="text" name="customer_postal_address" id="customer_postal_address" placeholder="Your Address" class="form-control">
                                                <div id="suggesstion-box"></div>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Address
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>Post Code</label>
                                                <input value="{{old('customer_postcode')}}" name="customer_postcode" type="text" placeholder="Your Area Post Code" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>Username</label>
                                                <input value="{{old('customer_username')}}" name="customer_username" id="customer_username" type="text" placeholder="Enter your Username" class="form-control" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Username
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label>Password</label>
                                                <input name="customer_password" type="text" placeholder="Enter your Password" class="form-control" minlength="8" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Password with alteast 8 Characters for both aplha numeric values.
                                                </div>
                                            </div>
                                        </div>

                                        @if ($is_admin)
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse">
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" {{($warehouse['id'] == $settings->warehouse)? 'selected' : ''}}>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>
                                        @else
                                            <input type="hidden" name="warehouse" value="{{$settings->warehouse}}">
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-primary form-control mt-4" type="submit">Add Customer</button>
                                        </div>
                                    </div>
                                   
                                </form>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->

                </div>
 
            </div> <!-- container-fluid -->
        </div>
        
    </div>
@endsection



@section('extra-scripts')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&libraries=places"></script>

<script>
$("#customer_postal_address").keyup(function(){
    
    let address1Field = document.querySelector("#customer_postal_address");

    let autocomplete = new google.maps.places.Autocomplete(address1Field, {
        componentRestrictions: { country: ["uk"] },
        fields: ["address_components", "geometry"],
        types: ["address"],
    });
})

$('select#country').change(function(){
  var c = $('select#country').val();
  $.ajax({
    url: '/getstates/'+c,
    success: function(r){
      $('select#state').html(r);
    }
  });
});

$('#customer_email').keyup(function(){
    $('#customer_username').val($('#customer_email').val());
});

</script>
@endsection