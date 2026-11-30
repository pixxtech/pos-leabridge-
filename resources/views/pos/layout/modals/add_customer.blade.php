<div id="addCustomer" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade text-left">
    <div role="document" class="modal-dialog">
        <div class="modal-content">
            <form class='add-instant-customer-form' name="instant_customer_form" method="POST" action="" accept-charset="UTF-8" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 id="exampleModalLabel" class="modal-title">Add Customer</h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true"><i class="dripicons-cross"></i></span></button>
                </div>
                <div class="modal-body">
                    <p class="italic"><small>The field labels marked with * are required input fields.</small></p>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label" for="customer_name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required autofocus>
                                <div class="invalid-feedback">
                                    Provide a Correct Name
                                </div>
                            </div>
                        </div>
                        {{-- <div class="col-sm-6">
                            <div class="mb-3">
                                <label>Gender</label>
                                <select class="form-control" id='customer_gender' name="customer_gender">
                                    <option selected>Select Gender</option>
                                    <option value="M">Male</option>
                                    <option value="F">Female</option>
                                    <option value="O">Other</option>
                                </select>
                            </div>
                        </div> --}}

                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label" for="customer_phone">Phone Number</label>
                                <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone Number">
                                <div class="invalid-feedback">
                                    Provide a Correct Phone Number
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label class="form-label" for="customer_email">Email  <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email Address" required>
                                <div class="invalid-feedback">
                                    Provide a Correct Email Address
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label>Address <span class="text-danger">*</span></label>
                                <input type="text" name="customer_address" id="customer_address" placeholder="Your Address" class="form-control">
                                <div id="suggesstion-box"></div>
                                <div class="invalid-feedback">
                                    Provide a Correct Address
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="customer_postcode">Post Code</label>
                                <input value="{{old('customer_postcode')}}" name="customer_postcode" id="customer_postcode" type="text" placeholder="Your Area Post Code" class="form-control">
                            </div>
                        </div>
                    </div>
                    @if (!empty($custom_fields))
                        <div class="row">
                            @foreach ($custom_fields as $key => $cf)
                                @if (!empty($cf))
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
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <div class="row mt-1 mb-3">
                        <div class="col-12">
                            <input type="checkbox" class="" id="hear_from_us" name="hear_from_us" value="1">
                            <label class="" for="hear_from_us">Please select the box if you want to hear from us.</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <input type="hidden" name="pos" value="1">
                                <input id="add-instant-customer" value="Add Customer" class="btn btn-primary">
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>