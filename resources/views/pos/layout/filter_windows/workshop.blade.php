<div class="services card mt-3">
    <form id="workshop_job_form" name="workshop_job_form" action="" method="POST">
        @csrf
        <div class="card-header bg-success">
            <div class="row ml-2 mr-2">
                <div class="col-7"><h3 class="mt-2 mb-0 text-white">Workshop Details</h3></div>
                <div class="col-5 text-right">
                    <span class="btn btn-default btn-sm close-filter">
                    <i class="dripicons-cross"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="row ml-2 mr-2 mt-3">
            <div class="col-4">
                <div class="form-group">
                    <div class="input-group">
                        <span class="btn btn-primary pt-2 pb-2 bt-0 btn-block btn-sm registrationLink"><i class="fa fa-envelope"></i> Email Registration Link</span>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <div class="input-group">
                        <span class="btn btn-primary pt-2 pb-2 bt-0 main-btn btn-sm pos-link form-control" data-url="{{route('customer.interface')}}?warehouse={{$warehouse}}" data-target="_blank" >Reg Form</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row ml-2 mr-2 mt-3">
            <input type="hidden" id="services_bill" name="services_bill" value="0">
            <div class="col-12 mb-2">
                <div class="form-group">
                    <div class="input-group pos pos-customer">
                        <select required name="customer_id" id="service_customer_id" class="selectpicker form-control" data-live-search="true" title="Select customer..." style="width: 100px">
                            <option value="0" selected>--- Walk in Customer ---</option>
                        </select>
                        <button type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#addCustomer"><i class="dripicons-plus"></i></button>
                    </div>
                </div>

            </div>
            <div class="col-sm-6 col-md-4 mb-2">
                <label for="bike_make">Bike Make</label>
                <input type="text" id="bike_make" name="bike_make" class="form-control">
            </div>
            <div class="col-sm-6 col-md-4 mb-2">
                <label for="bike_model">Bike Model</label>
                <input type="text" id="bike_model" name="bike_model" class="form-control">
            </div>
            <div class="col-sm-6 col-md-4 mb-2">
                <label for="bike_colour">Bike Colour</label>
                <input type="text" id="bike_colour" name="bike_colour" class="form-control">
            </div>
            <div class="col-12 mb-2">
                <div class="row">
                    <div class="col-sm-6 col-md-7">
                        <div class="col-12 mb-2">
                            <h5 class="mb-2 mt-2">Services</h5>
                            <div class="pos-services">
                            </div>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label for="other_services">Other Service (Each Line for Multiple)</label>
                                    <textarea id="other_services" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-6 mb-2">
                                    <label for="other_services_price">Other Service Price (Each Line for Multiple)</label>
                                    <textarea id="other_services_price" class="form-control" rows="3"></textarea>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-12 mb-2">
                            <h5 class="mb-2 mt-2">Products</h5>
                            <div class="search-box form-group">

                                <select id="services_product_search" class="selectpicker product_search_products form-control" data-live-search="true" title="Scan/Search product by name/code" >

                                </select>

                            </div>
                            <div class="mt-2 row">
                                {{-- @foreach ($general_products as $gp)
                                    <div class="button-group-pills col-sm-6 col-md-4" data-toggle="buttons">
                                        <label class="btn btn-default form-control">
                                            <input type="checkbox" class="job-general-list" value="{{$gp['pos_general_product_id']}}" name="general_products[]" id="general_{{$gp['pos_general_product_id']}}" data-title="{{$gp['general_product_name']}}">
                                            <div>{{$gp['general_product_name']}}</div>
                                        </label>
                                    </div>
                                @endforeach --}}
                                    @foreach ($general_products as $gp)
                                    <div class="col-sm-6 col-md-4 mb-1">
                                        <span class="job-general-list btn btn-block btn-info" data-value="{{$gp['pos_general_product_id']}}" id="general_{{$gp['pos_general_product_id']}}" data-title="{{$gp['general_product_name']}}">
                                            {{$gp['general_product_name']}}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-6 col-md-5">
                        <div class="register">
                            <div class="item-list">
                                <div class="services-list products">
                                    <div class="text-center selected pt-2 pb-2 mb-1">
                                        <span>
                                            Items' List
                                        </span>
                                    </div>
                                    <ul>
                                        {{-- <li class="product-bar">
                                            <i class="fa fa-times text-danger delete-service-product" data-variation="job_general_1"></i>
                                            <span>
                                                Any New Item
                                            </span>
                                            <span>
                                            <input style="width:40px;border:0px;background:#eee;" type="number" min="0" class="job_general_quan job_general_quan_1" name="general_quantity[]" value="1"> x
                                            £<input style="width:60px;border:0px;background:#eee;" type="float" min="0" data-id="1" class="job_general_price job_general_1" name="general_price[]" value="0">
                                            <input type="hidden" name="general_products[]" value="1">
                                            </span>
                                        </li> --}}
                                    </ul>
                                </div>
                                <div class="other-list products">
                                    <ul>

                                    </ul>
                                </div>
                                <div class="products-list products">
                                    <ul>

                                    </ul>
                                </div>
                                <div class="general-list products">
                                    <ul>

                                    </ul>
                                </div>
                            </div>
                            <div class="pay-button">
                                <span>
                                    <div class="total">
                                        <b>Total Bill: </b> {{$settings->currency}}<i class="services_bill">0.00</i>
                                    </div>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="col-sm-6 col-md-4 mb-2">
                <label for="job_due_date">Select Collection Date and Time</label>
                <input type="datetime-local" id="job_due_date" name="job_due_date" class="form-control">
            </div>

            <div class="col-12 mb-2">
                <label for="deposit_taken">Deposit Taken</label>
                <input type="float" id="deposit_taken" name="deposit_taken" class="form-control" min='0' value="0">
            </div>
            <div class="col-12 mb-2">
                <label for="job_description">Any Instructions</label>
                <textarea id="job_description" name="job_description" class="form-control" rows="5" placeholder="Description"></textarea>
            </div>
            <div class="col-12 mb-2">
                <label for="job_status">Job Status</label>
                <select id="job_status" name="job_status" class="form-control">
                    <option value="None">None</option>
                    <option value="Awaiting Parts">Awaiting Parts</option>
                    <option value="On Hold">On Hold</option>
                    <option value="Fraud Check">Fraud Check</option>
                </select>
            </div>
            <div class="col-12 mb-2">
                <button class="btn btn-block btn-dark" type="submit">Save Job</button>
            </div>


        </div>
    </form>
</div>