@extends('admin.pages.layout')

@section('title', 'Custom Page Builder')

@section('settings')
<div class="page-settings">
    <div class="header">
        <span class="close-settings fa fa-times"></span>
        <div class="row">
            <div class="col-12">
                <div class="">
                    <input placeholder="Page Title .... " type="text" class="form-control" id="page-title" autofocus>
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
            <div class="col-6">
                <div class="">
                    <label class="form-label">Display On Main Menu</label>
                    <div class="square-switch">
                        <input type="checkbox" id="for_main_menu" switch="info" value="1">
                        <label for="for_main_menu" data-on-label="Yes" data-off-label="No"></label>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="">
                    <label class="form-label">Display On Footer Menu</label>
                    <div class="square-switch">
                        <input type="checkbox" id="for_footer_menu" switch="info" value="1">
                        <label for="for_footer_menu" data-on-label="Yes" data-off-label="No"></label>
                    </div>
                </div>
            </div>
            <div class="seperator"></div>
            <div class="col-12">
                <div class="">
                    <input placeholder="Meta Title .... " type="text" class="form-control" id="meta-title" autofocus>
                </div>
            </div>
            <div class="seperator"></div>
            <div class="col-12">
                <div class="">
                    <input placeholder="Meta Keywords .... " type="text" class="form-control" id="meta-keywords" autofocus>
                </div>
            </div>
            <div class="seperator"></div>
            <div class="col-12">
                <div class="">
                    <input placeholder="Meta Description" type="text" class="form-control" id="meta-description" autofocus>
                </div>
            </div>
       </div>
    </div>


</div>
@endsection



@section('content')

@endsection







@section('extra-scripts')





@endsection







