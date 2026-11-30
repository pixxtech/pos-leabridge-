@extends('admin.app')
@section('title', 'Customer Registration Form')

{{-- @section('navbar')
 @include('components.admin-nav')
@endsection --}}


@section('content')
<style>
    footer{
        display:none;
    }
    .card{
        min-height: 96vh;
        margin:2vh;
    }
</style>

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
                <div class="card">
                    <div class="card-body">

                        <div class="mb-3 text-center">
                            <div class="img mb-4">
                                <img src="/storage/{{ $warehouse['warehouse_image'] }}" alt="{{ $warehouse['warehouse_name'] }}" style="max-width: 200px;">
                            </div>
                            <h4 class="card-title">Customer Registration - {{ $warehouse['warehouse_name'] }}</h4>
                        </div>
                        <form class="needs-validation" novalidate action="{{route('add.pos.customer')}}" method="post" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <input type="hidden" name="warehouse" value="{{ $warehouse['id'] }}">
                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_name">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required autofocus>
                                        <div class="invalid-feedback">
                                            Provide a Correct Name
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
                                        <label class="form-label" for="customer_email">Email  <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email Address" required>
                                        <div class="invalid-feedback">
                                            Provide a Correct Email Address
                                        </div>
                                    </div>
                                </div>


                                {{-- <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label>Country <span class="text-danger">*</span></label>
                                        <select class="select2 form-control" id='country' name="country">
                                            @foreach (Country::all() as $c)
                                            <option value="{{$c->id}}" {{($c->id == $settings->country) ? 'selected' : ''}}>{{$c->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label>State <span class="text-danger">*</span></label>
                                        <select class="select2 form-control" id='state' name="state">
                                            @foreach (States::where('country_id', $settings->country)->get() as $s)
                                            <option value="{{$s->id}}" {{($s->id == $settings->state) ? 'selected' : ''}}>{{$s->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label>Address <span class="text-danger">*</span></label>
                                        <input type="text" name="customer_address" id="customer_address" placeholder="Your Address" class="form-control">
                                        <div id="suggesstion-box"></div>
                                        <div class="invalid-feedback">
                                            Provide a Correct Address
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label for="customer_postcode">Post Code</label>
                                        <input value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                @foreach ($custom_fields as $key => $cf)
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>{{ $key }}</h5>
                                    </div>

                                    @foreach ($cf as $field)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="custom_field_{{ $field['field_id'] }}">{{ $field['field_name'] }}</label><br>
                                                @if ($field['is_text'])
                                                    <input type="text" class="form-control" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                @else
                                                    <input type="checkbox" switch="success" value="1" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                    <label class="mb-0" for="custom_field_{{ $field['field_id'] }}" data-on-label="Yes" data-off-label="No"></label>
                                                @endif

                                            </span>
                                        </div>

                                    @endforeach

                                @endforeach
                            </div>
                            <div class="row mt-5">
                                <div class="co-12">
                                    <input type="checkbox" class="form-check-input" id="hear_from_us" name="hear_from_us" value="1">
                                    <label class="form-check-label" for="hear_from_us">Please select the box if you want to hear from us.</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <button class="btn btn-primary form-control mt-4" type="submit" name="step_2" value="1">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


@endsection



@section('extra-scripts')
<script>
$('select#country').change(function(){
  var c = $('select#country').val();
  $.ajax({
    url: '/getstates/'+c,
    success: function(r){
      $('select#state').html(r);
    }
  });
});

</script>

<script>
    let autocomplete;
    let address1Field;
    let postalField;
function initAutocomplete() {
  address1Field = document.querySelector("#customer_address");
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

}



</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>
@endsection
