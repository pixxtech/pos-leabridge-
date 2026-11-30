@extends('admin.app')
@section('title', 'Cash Purchase Form')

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
            <hr>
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
                            <h4 class="card-title">Cash Purchase - {{ $warehouse['warehouse_name'] }}</h4>
                        </div>
                        @if(session()->has('cash_purchase_id'))
                            <div class="jumbotron text-center mt-5 pt-5">
                                {{-- <h1>Dear {{session('customer_name')}}, Your cash purchase number is <span class="text-danger">{{ session('cash_purchase_id') }}</span></h1> --}}
                                <h1 style="font-size:15rem;"><span class="text-danger">{{ session('cash_purchase_id') }}</span></h1>
                                <p>Please remember and give this number to the biller</p>
                            </div>
                        @else
                        <form id="cash_purchase_form" name="cash_purchase_form" class="needs-validation" novalidate action="{{route('add.cash.purchase')}}" method="post" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <input type="hidden" name="already_customer" id="already_customer" value="0">
                            <input type="hidden" name="customer_id" id="customer_id" value="0">
                            <input type="hidden" name="warehouse" id="warehouse" value="{{ $warehouse['id'] }}">

                            <div class="row personal-details">
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_phone"><strong>
                                            Date
                                        </strong></label>
                                       <input type="date" class="form-control" name="cash_purchase_date" value="{{ isset($start) ? $start : date('Y-m-d', strtotime('today')) }}" required>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-12 mb-3 mt-3">
                                    <h5>Personal Details</h5>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_phone"><strong>Phone Number</strong></label>
                                        <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone Number" autofocus required>
                                        <div class="invalid-feedback">
                                            Provide a Correct Phone Number
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_name"><strong>Name <span class="text-danger">*</span></strong></label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Full Name" required>
                                        <div class="invalid-feedback">
                                            Provide a Correct Name
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label" for="customer_email"><strong>Email  <span class="text-danger">*</span></strong></label>
                                        <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email Address" required>
                                        <div class="invalid-feedback">
                                            Provide a Correct Email Address
                                        </div>
                                    </div>
                                </div>


                                {{-- <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label><strong>Country <span class="text-danger">*</span</strong>></label>
                                        <select class="select2 form-control" id='country' name="country">
                                            @foreach (Country::all() as $c)
                                            <option value="{{$c->id}}" {{($c->id == $settings->country) ? 'selected' : ''}}>{{$c->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label><strong>State <span class="text-danger">*</span</strong>></label>
                                        <select class="select2 form-control" id='state' name="state">
                                            @foreach (States::where('country_id', $settings->country)->get() as $s)
                                            <option value="{{$s->id}}" {{($s->id == $settings->state) ? 'selected' : ''}}>{{$s->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label><strong>Address <span class="text-danger">*</span></strong></label>
                                        <input type="text" name="customer_address" id="customer_address" placeholder="Your Address" class="form-control" required>
                                        <div id="suggesstion-box"></div>
                                        <div class="invalid-feedback">
                                            Provide a Correct Address
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label for="customer_postcode"><strong>Post Code</strong></label>
                                        <input value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label><strong>Cash Purchase Product</strong></label>
                                        <select class="form-control" id='is_bike' name="is_bike">
                                            <option value="1">Bike</option>
                                            <option value="0">Other Accessories or Parts</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            @if(!empty($bike_questions))

                                <div class="row bike-details">
                                    <hr>
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>Bike Details</h5>
                                    </div>
                                    @foreach ($bike_questions as $bq)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="question_{{$bq->question_id }}"><strong>{{ $bq->question_title }}</strong></label><br>
                                                @if ($bq->question_type == 'text')
                                                    <input type="text" class="form-control {{ ($bq->is_required) ? 'required' : '' }}" id="question_{{ $bq->question_id }}" name="question[{{ $bq->question_id }}]" value="{{ $bq->default_answer }}" {{ ($bq->is_required) ? 'required' : '' }}>
                                                @elseif($bq->question_type == 'checkbox')
                                                    <input class="{{ ($bq->is_required) ? 'required' : '' }}" type="checkbox" switch="success" id="question_{{ $bq->question_id }}" name="question[{{ $bq->question_id }}]" value="{{ $bq->default_answer }}" {{ ($bq->is_required) ? 'required' : '' }}>
                                                    <label class="mb-0" for="question_{{$bq->question_id }}" data-on-label="Yes" data-off-label="No"></label>
                                                @endif
                                            </span>
                                        </div>

                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($bike_questions_files))

                                <div class="row bike-details">
                                <hr>
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>Bike Images or Documents</h5>
                                    </div>
                                    @foreach ($bike_questions_files as $bqf)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="question_{{$bqf->question_id }}"><strong>{{ $bqf->question_title }}</strong></label><br>
                                                <input type="file" class="form-control {{ ($bq->is_required) ? 'required' : '' }}" id="question_{{ $bqf->question_id }}" name="question_file[{{ $bqf->question_id }}]" {{ ($bqf->is_required) ? 'required' : '' }}>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($other_questions))

                                <div class="row other-details">
                                <hr>
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>Other Details</h5>
                                    </div>
                                    @foreach ($other_questions as $oq)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="question_{{$oq->question_id }}"><strong>{{ $oq->question_title }}</strong></label><br>
                                                @if ($oq->question_type == 'text')
                                                    <input type="text" class="form-control {{ ($bq->is_required) ? 'required' : '' }}" id="question_{{ $oq->question_id }}" name="question[{{ $oq->question_id }}]" value="{{ $oq->default_answer }}" {{ ($oq->is_required) ? 'required' : '' }}>
                                                @elseif($oq->question_type == 'checkbox')
                                                    <input class="{{ ($bq->is_required) ? 'required' : '' }}" type="checkbox" switch="success" id="question_{{ $oq->question_id }}" name="question[{{ $oq->question_id }}]" value="{{ $oq->default_answer }}" {{ ($oq->is_required) ? 'required' : '' }}>
                                                    <label class="mb-0" for="question_{{$oq->question_id }}" data-on-label="Yes" data-off-label="No"></label>
                                                @endif
                                            </span>
                                        </div>

                                    @endforeach
                                </div>
                            @endif
                            @if(!empty($other_questions_files))

                                <div class="row other-details">
                                <hr>
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>Other Images or Documents</h5>
                                    </div>
                                    @foreach ($other_questions_files as $oqf)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="question_{{$oqf->question_id }}"><strong>{{ $oqf->question_title }}</strong></label><br>
                                                <input type="file" class="form-control {{ ($bq->is_required) ? 'required' : '' }}" id="question_{{ $oqf->question_id }}" name="question_file[{{ $oqf->question_id }}]" {{ ($oqf->is_required) ? 'required' : '' }}>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif


                            <div class="row custom_fields">
                            <hr>
                                @foreach ($custom_fields as $key => $cf)
                                    <div class="col-12 mb-3 mt-3">
                                        <h5>{{ $key }}</h5>
                                    </div>

                                    @foreach ($cf as $field)
                                        <div class="col-sm-6 col-md-3 mb-3">
                                            <span class="">
                                                <label class="mb-1" for="custom_field_{{$field['field_id'] }}"><strong>{{ $field['field_name'] }}</strong></label><br>
                                                @if ($field['is_text'])
                                                    <input type="text" class="form-control" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                @else
                                                    <input type="checkbox" switch="success" value="1" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                                    <label class="mb-0" for="custom_field_{{$field['field_id'] }}" data-on-label="Yes" data-off-label="No"></label>
                                                @endif

                                            </span>
                                        </div>

                                    @endforeach

                                @endforeach
                            </div>

                            <div class="row mt-5">
                            <hr>
                                <div class="co-12">
                                    <input type="checkbox" class="form-check-input" id="hear_from_us" name="hear_from_us" value="1">
                                    <label class="form-check-label" for="hear_from_us"><strong>Please select the box if you want to hear from us.</strong></label>
                                </div>
                                <div class="co-12 mt-2">
                                    <input type="checkbox" class="form-check-input" id="legal_owner" name="legal_owner" value="1" required checked>
                                    <label class="form-check-label" for="legal_owner"><strong>By Submiting this form I confirm that I am legal owner of the product described above.</strong></label>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <label for="cash_purchase_description"><strong>	Cash Purchase Any Note</strong></label>
                                    <textarea id="cash_purchase_description" class="form-control" name="cash_purchase_description"></textarea>
                                </div>
                                <div class="col-lg-12">
                                    <button class="btn btn-primary form-control mt-4" type="submit" name="step_2" value="1">Submit</button>
                                </div>
                            </div>
                        </form>
                        @endif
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
  //address1Field.focus();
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

$('#is_bike').change(function(){
    var is_bike = $('#is_bike').val();
    if(is_bike == '1'){
        console.log(is_bike);
        $('.bike-details').show();
        $('.bike-details .required').each(function(){
            $(this).attr('required', '');
        });
    }else{
        $('.bike-details').hide();
        $('.bike-details .required').each(function(){
            $(this).removeAttr('required');
        });
    }
});

$('#customer_phone').keydown(function(e){
    if(e.which == 13){
        e.preventDefault();
        var phone_num = $('#customer_phone').val();
        var warehouse = $('#warehouse').val();
        $.ajax({
            url: '/pos/pos-customer/get-details-from-phone',
            data: {
                customer_phone: phone_num,
                warehouse: warehouse,
            },
            success: function(r){
                if(r == false || r == ''){
                    return false;
                }

                var con = confirm('Your are already register as our customer. \n Do you want to load data? \n Name: '+ r.customer_name);
                if(con){
                    //$('#customer_phone').attr('disabled','');

                    $('#customer_name').val(r.customer_name);
                    //$('#customer_name').attr('disabled','');

                    $('#customer_email').val(r.customer_email);
                    //$('#customer_email').attr('disabled','');

                    $('#customer_address').val(r.customer_address);
                    //$('#customer_address').attr('disabled','');

                    $('#customer_postcode').val(r.customer_postcode);
                    //$('#customer_postcode').attr('disabled','');

                    $('#already_customer').val('1');
                    $('#customer_id').val(r.id);
                    $('.custom_fields').hide();
                }

            },
            error: function(err){
                console.log(err);
            }
        });
    }
});

</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>
@endsection
