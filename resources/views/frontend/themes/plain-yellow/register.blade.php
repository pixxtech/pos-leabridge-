<?php
    use App\Models\Country;
?>
@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Registration')
@section('page-description', $settings->meta_description)
@section('page-keywords', $settings->meta_keywords)
@section('page-author', $settings->web_name)
{{-- Meta Details --}}
@section('header-class', 'mb-0')


@section('breadcrumbs')
<div class="breadcrumb-area">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <ul>
                <li><a href="{{route('homepage')}}">Home</a></li>
                <li class="active">Login</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')
<div class="page-section mb-60 mt-60">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-12 col-xs-12 col-lg-6 mb-30">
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
                <form action="{{route('front.register')}}" autocomplete="off" method="POST">
                    @csrf
                    <div class="login-form">
                        <h4 class="login-title">Register</h4>
                        <div class="row">
                            <div class="col-md-12 col-12 mb-20">
                                <label>Full Name<span class="text-danger">*</span></label>
                                <input class="mb-0" value="{{old('customer_name')}}" name="customer_name" type="text" placeholder="Enter your Name" autofocus>
                            </div>
                            <div class="col-md-12 col-12 mb-20">
                                <label>Phone Number<span class="text-danger">*</span></label>
                                <input class="mb-0" value="{{old('customer_phone')}}" name="customer_phone" type="text" placeholder="Enter your phone number">
                            </div>
                            <div class="col-md-12 mb-20">
                                <label>Email Address<span class="text-danger">*</span></label>
                                <input class="mb-0" value="{{old('customer_email')}}" name="customer_email" type="email" placeholder="Email Address">
                            </div>
                            <div class="col-md-12 col-12 mb-20">
                                <label>Address<span class="text-danger">*</span></label>
                                <div class="ui-widget">
                                <input type="text" name="customer_postal_address" id="customer_postal_address" placeholder="Your Address">
                                </div>
                                <div id="suggesstion-box"></div>
                            </div>
                            <div class="col-md-12 col-12 mb-20">
                                <label>Country<span class="text-danger">*</span></label>
                                <select class="select2" id='country' name="country">
                                    <option value="0">Select a Country</option>
                                    @foreach (Country::all() as $c)
                                    <option value="{{$c->id}}" {{(old('country'))? 'selected' : (($settings->country == $c->id)? 'selected' : '')}}>{{$c->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 col-12 mb-20">
                                <label>State<span class="text-danger">*</span></label>
                                <select class="select2" id="state" name="state">
                                    <option value="0">Select a State</option>
                                </select>
                            </div>
                            
                            
                            <div class="col-md-12 mb-20">
                                <label>Post Code</label>
                                <input class="mb-0" value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code">
                            </div>
                            <div class="col-md-12 mb-20">
                                <label>Username</label>
                                <input class="mb-0" value="{{old('customer_username')}}" name="customer_username" type="text" placeholder="Enter your Username" required>
                            </div>
                            <div class="col-md-12 mb-20">
                                <label>Password</label>
                                <input class="mb-0" name="customer_password" type="password" placeholder="Enter your Password" required>
                            </div>
                            <div class="col-md-12 mb-20">
                                <label>Confirm Password</label>
                                <input class="mb-0" name="customer_confirm_password" type="password" placeholder="Confirm Password" required>
                            </div>
                            <div class="col-md-8">
                                <div class="check-box d-inline-block ml-0 ml-md-2 mt-10">
                                    <input value="1" name="subscribed" type="checkbox" id="subscribed" checked>
                                    <label for="subscribed">Subscribe to our Newsletter</label>
                                </div>
                            </div>
                            <div class="col-md-4 mt-10 mb-20 text-left text-md-right">
                                <a href="{{route('front.login')}}">Already a Member?</a>
                            </div>
                            <div class="col-12">
                                <button class="register-button mt-0">Register</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}

@section('extra-scripts')
<script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
<script defer src="https://cdn.getaddress.io/scripts/jquery.getAddress-4.0.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
var availableTags = [];
var selected_address = [];
    // $('#customer_postal_address').keyup(function(){
    //     var term = $('#customer_postal_address').val();
    //     setTimeout(
    //     function() 
    //     {
            
    //         availableTags = [];
    //     }, 1000);
    // })

    // $('#customer_postal_address').keyup(function(){
        
    // })
    
    
    // $( "#customer_postal_address" ).autocomplete({
      
    //   response: function( event, ui ) {
    //     // console.log(ui)
    //     // console.log(event)
    //     var term = $('#customer_postal_address').val();
    //     $.ajax({
    //         url: 'https://api.getAddress.io/autocomplete/'+ term + '?api-key=7btJutsVZEm5TjAjYO7RNA32753',
    //         success: function(r){
    //             //availableTags = [];
    //             $.each(r.suggestions, function(i, v){
                    
    //                 console.log(v.address)
    //                 availableTags.push(v.address)

    //             })
    //             console.log(availableTags);
    //             $( "#customer_postal_address" ).autocomplete( {source: availableTags})
    //         }
    //     })
        
    //     availableTags = [];
    //   },
    //   source: availableTags

      
      
    // });
    

</script>





<script>
    let autocomplete;
    let address1Field;
    let postalField;
function initAutocomplete() {
  address1Field = document.querySelector("#customer_postal_address");
  postalField = document.querySelector("#customer_postcode");
  // Create the autocomplete object, restricting the search predictions to
  // addresses in the US and Canada.
  autocomplete = new google.maps.places.Autocomplete(address1Field, {
    componentRestrictions: { country: ["uk"] },
    fields: ["address_components", "geometry"],
    types: ["address"],
  });
  address1Field.focus();
  // When the user selects an address from the drop-down, populate the
  // address fields in the form.
  autocomplete.addListener("place_changed", fillInAddress);
}


function fillInAddress() {
  // Get the place details from the autocomplete object.
  const place = autocomplete.getPlace();

  console.log(place.address_components);

  let address1 = "";
  let postcode = "";
  let state = '';
  let state2 = '';

  for (const component of place.address_components) {
    const componentType = component.types[0];
    console.log(componentType);

    switch (componentType) {
      case "street_number": {
        address1 = `${component.long_name} ${address1}`;
        break;
      }

      case "route": {
        address1 += component.short_name;
        break;
      }

      
      case "locality":
        address1 +=  ', ' +  component.long_name;
        //document.querySelector("#locality").value = component.long_name;
        break;
      case "postal_town": {
        address1 += ', ' + component.long_name;  
        //document.querySelector("#state").value = component.short_name;
        break;
      }
      case "administrative_area_level_2": {
        address1 += ', ' + component.long_name;
        state = component.long_name;
        //document.querySelector("#state").value = component.short_name;
        break;
      }
      case "administrative_area_level_1": {
        state2 = component.long_name;
        //document.querySelector("#state").value = component.short_name;
        break;
      }
      case "country":
        address1 += ', ' + component.long_name;
        //document.querySelector("#country").value = component.long_name;
        break;
      case "postal_code": {
        postcode = `${component.long_name}${postcode}`;
        $('#customer_postcode').val(postcode)
        break;
      }

      case "postal_code_suffix": {
        postcode = `${postcode}-${component.long_name}`;
        $('#customer_postcode').val(postcode)
        break;
      }
      case "postal_code_prefix": {
        postcode = component.long_name;
        $('#customer_postcode').val(postcode)
        break;
      }
    }
    
  }

  address1Field.value = address1;
  postalField.value = postcode;
  $.ajax({
      url: "{{route('get.state.id')}}",
      data:{
          state: state,
          state2: state2,
      },
      success: function(r){
        console.log(r);
        $('#state').val(r);
        $('#state').trigger('change');
      }
  })

}



</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>

@if (old('country'))
<script>
    $.ajax({
        url: '/getstates/{{old("country")}}',
        success: function(r) {
            $('select#state').html(r);
        }
    });
</script>
@else
<script>
    $.ajax({
        url: '/getstates/{{$settings->country}}',
        success: function(r) {
            $('select#state').html(r);
        }
    });
</script>
@endif

<style>
    ul.ui-autocomplete{
        max-width:300px!important;
        border: 1px solid #000;
        background-color:#eee;
    }
    .ui-widget.ui-widget-content{
        border: 1px solid rgba(0,0,0,0.3);
    }
    ul.ui-autocomplete li{
        padding:5px 15px;
    }

    ul.ui-autocomplete li:hover{
        border: 0px;
        cursor: pointer;
        color:#000;
        font-weight:bold;
        background-color: #ccc;
    }
    ul.ui-autocomplete .ui-state-active, ul.ui-autocomplete .ui-state-active:hover{
        border: 0px;
        background: transparent;
        color: #000;
    }
</style>


@endsection 