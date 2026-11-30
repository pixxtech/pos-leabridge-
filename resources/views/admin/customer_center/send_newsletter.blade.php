@extends('admin.customer_center.page_builder_layout')

@section('title', 'Send Newsletter/Email')

@section('settings')
<div class="page-settings">
    <div class="header">
        <span class="close-settings fa fa-times"></span>
        <div class="row">
            <div class="col-12">
                <div class="">
                    <input placeholder="Email Subject .... " type="text" class="form-control" id="email-subject" autofocus>
                </div>
            </div>
            <div class="seperator"></div>
            @if($is_admin)
                <div class="col-12">
                    <div class="">
                        <select class="form-control" id="warehouse">
                            <option value="0">Select Warehouse</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="seperator"></div>
            @else
                <input type="hidden" id="warehouse" value="{{$warehouse}}">
            @endif
            <div class="col-12 col-sm-6 col-md-4">
                <input type="radio" id="send_to_all" name="send_to" value="all">
                <label class="form-label" for="send_to_all">Send to all</label>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <input type="radio" id="send_to_subscribers" name="send_to" value="subscribers" checked>
                <label class="form-label" for="send_to_subscribers">Send to subscribers</label>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <input type="radio" id="send_to_individual" name="send_to" value="individual">
                <label class="form-label" for="send_to_individual">Send to individual</label>
            </div>

            <div class="seperator"></div>
            <div class="col-12">
                <label class="form-label" for="individual_emails">Individual Emails</label>
                <input type="text" id="individual_emails" class="form-control" placeholder="Enter email Addresses separated by comma. When send to individual is selected">
            </div>


       </div>
    </div>


</div>
@endsection



@section('content')

@endsection







@section('extra-scripts')





@endsection







