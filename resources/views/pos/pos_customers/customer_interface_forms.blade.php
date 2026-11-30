<div class="mb-3 text-center">
    <div class="img mb-4">
        <img src="/storage/{{ $warehouse['warehouse_image'] }}" alt="{{ $warehouse['warehouse_name'] }}" style="max-width: 200px;">
    </div>
    {{-- <h4>Cash Purchase - {{ $warehouse['warehouse_name'] }}</h4> --}}
</div>
    <div class="jumbotron text-center mt-5 pt-5" style="display:none">
        <h1 style="font-size:15rem;"><span class="text-danger token_id"></span></h1>
        <p>Please remember and give this number to the biller</p>
    </div>

<form id="customer_interface_form" name="customer_interface_form" class="needs-validation" novalidate {{--action="{{route('add.cash.purchase')}}" --}} method="post" enctype="multipart/form-data" autocomplete="off">
    @csrf
    <input type="hidden" name="form_type" id="form_type" value="{{$form_type}}">
    <input type="hidden" name="warehouse" id="warehouse" value="{{ $warehouse['id'] }}">


    @if(!empty($customer))
        <input type="hidden" name="already_customer" id="already_customer" value="1">
        <input type="hidden" name="customer_id" id="customer_id" value="{{$customer->id}}">
    @else
        <input type="hidden" name="already_customer" id="already_customer" value="0">
        <input type="hidden" name="customer_id" id="customer_id" value="0">
    @endif


    <div class="row personal-details">
        <hr>
        <div class="col-12 mb-3 mt-3">
            <h5>Personal Details</h5>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label for="customer_name">
                    <input type="text" id="customer_name" name="customer_name" placeholder="Full Name" value="{{(!empty($customer->customer_name))? $customer->customer_name : ''}}" required autofocus >
                    <span>Name <span class="text-danger">*</span></span>
                </label>
            </div>
        </div>

        <div class="col-12">
            <div class="mb-3">
                <label for="customer_phone">
                    <input type="text" id="customer_phone" name="customer_phone" placeholder="Phone Number" value="{{(!empty($customer->customer_phone))? $customer->customer_phone : ''}}" required>
                    <span>Phone Number</span>
                </label>
            </div>
        </div>

        <div class="col-12">
            <div class="mb-3">
                <label for="customer_email">
                    <input type="email" id="customer_email" name="customer_email" placeholder="Email Address" value="{{(!empty($customer->customer_email))? $customer->customer_email : $email}}" required>
                    <span>Email  <span class="text-danger">*</span></span>
                </label>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label>
                    <input type="text" name="customer_address" id="customer_address" placeholder="Your Address" value="{{(!empty($customer->customer_address))? $customer->customer_address : ''}}" required>
                    <span>Address <span class="text-danger">*</span></span>
                    <div id="suggesstion-box"></div>
                </label>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label for="customer_postcode">
                    <input value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code" value="{{(!empty($customer->customer_postcode))? $customer->customer_postcode : ''}}">
                    <span>Post Code</span>
                </label>
            </div>
        </div>
    </div>
    @if($form_type != 'service')
        <div class="row">
            <div class="col-12">
                <div class="mb-3">
                    <label>
                        <select id='is_bike' name="is_bike">
                            <option value="1">Bike</option>
                            <option value="0">Other Accessories or Parts</option>
                        </select>
                        <span>Cash Purchase Product</span>
                    </label>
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
                    @if ($bq->question_type == 'text')
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="question_{{$bq->question_id }}">
                                    <input value="{{ $bq->default_answer }}" name="question[{{ $bq->question_id }}]" id="question_{{$bq->question_id }}" type="text" placeholder="{{ $bq->question_title }}" class="{{ ($bq->is_required) ? 'required' : '' }}">
                                    <span>{{ $bq->question_title }}</span>
                                </label>
                            </div>
                        </div>
                    @elseif($bq->question_type == 'checkbox')
                    <div class="col-6 mb-3">
                        <input class="{{ ($bq->is_required) ? 'required' : '' }}" type="checkbox" switch="success" id="question_{{ $bq->question_id }}" name="question[{{ $bq->question_id }}]" value="{{ $bq->default_answer }}" {{ ($bq->is_required) ? 'required' : '' }}>
                        <label class="mb-0" for="question_{{$bq->question_id }}" data-on-label="Yes" data-off-label="No"></label>
                    </div>
                    @endif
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
                    <div class="col-12 mb-3">
                        <span class="">
                            <label class="mb-1" for="question_{{$bqf->question_id }}"><strong>{{ $bqf->question_title }}</strong></label>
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
                    @if ($oq->question_type == 'text')
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="question_{{$oq->question_id }}">
                                    <input value="{{ $oq->default_answer }}" name="question[{{ $oq->question_id }}]" id="question_{{$oq->question_id }}" type="text" placeholder="{{ $oq->question_title }}" class="{{ ($oq->is_required) ? 'required' : '' }}">
                                    <span>{{ $oq->question_title }}</span>
                                </label>
                            </div>
                        </div>
                    @elseif($oq->question_type == 'checkbox')
                        <div class="col-6 mb-3">
                            <input class="{{ ($oq->is_required) ? 'required' : '' }}" type="checkbox" switch="success" id="question_{{ $oq->question_id }}" name="question[{{ $oq->question_id }}]" value="{{ $oq->default_answer }}" {{ ($oq->is_required) ? 'required' : '' }}>
                            <label class="mb-0" for="question_{{$oq->question_id }}" data-on-label="Yes" data-off-label="No"></label>
                        </div>
                    @endif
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
                    <div class="col-12 mb-3">
                        <span class="">
                            <label class="mb-1" for="question_{{$oqf->question_id }}"><strong>{{ $oqf->question_title }}</strong></label>
                            <input type="file" class="form-control {{ ($oqf->is_required) ? 'required' : '' }}" id="question_{{ $oqf->question_id }}" name="question_file[{{ $oqf->question_id }}]" {{ ($oqf->is_required) ? 'required' : '' }}>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
    {{-- Customer Preference not for old customers --}}
    @if(empty($customer))
    <div class="row custom_fields">
    <hr>
        @foreach ($custom_fields as $key => $cf)
            @if($loop->index == '1')
            <div class="col-12 mb-3 mt-3">
                <h5>{{ $key }}</h5>
                <small class="text-danger"><i>(Skip if not interested)</i></small>
            </div>

                {{-- @foreach ($cf as $field)
                    @if ($field['is_text'])
                        <div class="col-12 mb-3">
                            <label for="custom_field_{{$field['field_id'] }}">
                                <input type="text" id="custom_field_{{$field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]" placeholder="{{ $field['field_name'] }}">
                                <span>{{ $field['field_name'] }}</span>
                            </label>
                        </div>
                    @else
                        <div class="col-6 mb-3">
                            <span class="">
                                <label class="mb-1" for="custom_field_{{$field['field_id'] }}">{{ $field['field_name'] }}</label>
                                <input type="checkbox" switch="success" value="1" id="custom_field_{{ $field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]">
                                <label class="mb-0" for="custom_field_{{$field['field_id'] }}" data-on-label="Yes" data-off-label="No"></label>
                            </span>
                        </div>
                    @endif
                @endforeach --}}
                <label>
                    <select id='hear_custom_field' name="hear_custom_field">
                    <option value="">Leave empty if none</option>
                    @foreach ($cf as $field)
                        <option value="{{ $field['field_id'] }}">{{ $field['field_name'] }}</option>
                    @endforeach
                    </select>
                    <span>Select or Skip</span>
                </label>
                @foreach ($cf as $field)
                    @if ($field['is_text'])
                        <div class="col-12 mb-3">
                            <label for="custom_field_{{$field['field_id'] }}">
                                <input type="text" id="custom_field_{{$field['field_id'] }}" name="custom_field[{{ $field['field_id'] }}]" placeholder="{{ $field['field_name'] }}">
                                <span>{{ $field['field_name'] }}</span>
                            </label>
                        </div>
                    @endif
                @endforeach
            @endif

        @endforeach
    </div>
    @endif
    <div class="row mt-5">
    <hr>
        @if(empty($customer))
            <div class="co-12">
                <input type="checkbox" class="form-check-input" id="monthly_discount_offers" name="monthly_discount_offers" value="1" checked>
                <label class="form-check-label" for="monthly_discount_offers">Would you like to receive our Monthly Discount Offers?</label>
            </div>
            <div class="co-12 mt-2">
                <input type="checkbox" class="form-check-input" id="hear_from_us" name="hear_from_us" value="1">
                <label class="form-check-label" for="hear_from_us">Click here if you don't want to hear back from us.</label>
            </div>
        @endif
        @if($form_type != 'service')
        <div class="co-12 mt-2">
            <input type="checkbox" class="form-check-input" id="legal_owner" name="legal_owner" value="1" required checked>
            <label class="form-check-label" for="legal_owner">By Submiting this form I confirm that I am legal owner of the product described above.</label>
        </div>
        @endif
    </div>
    <hr>
    <div class="row">
        <div class="col-12 mt-4 mb-4">
            <button class="btn btn-primary btn-block form-control" type="submit" name="step_2" value="1">Submit</button>
        </div>
    </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js" integrity="sha512-37T7leoNS06R80c8Ulq7cdCDU5MNQBwlYoy1TX/WUsLFC2eYNqtKlV0QjH7r8JpG/S0GUMZwebnVFLPd6SU5yg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCEppixHv9OkGNWr3rcqAAVQ37yv8qIKNE&callback=initAutocomplete&libraries=places&v=weekly"></script>
