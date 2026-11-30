<?php 
    use App\Models\Discounts;
?>

@extends('admin.app')
@section('title', 'Edit Tax')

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
                            <h4 class="mb-0">Edit Tax</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Tax</a></li>
                                    <li class="breadcrumb-item active">Edit Tax</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-xl-6">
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
                                <h4 class="card-title">Discounts</h4>
                                <form class="needs-validation" novalidate action="{{route('edit.discounts')}}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="discount_title">Discount Title</label>
                                                <input type="hidden" name="id" value="{{$discount->id}}" required>
                                                <input type="text" class="form-control" id="discount_title" name="discount_title" value="{{$discount->discount_title}}" placeholder="Discount Title" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Title
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="discount_type">Discount Type</label>
                                                <select class="form-control" name="discount_type" data-placeholder="Discount Tpe ...">
                                                        <option value="Fix" @if($discount->discount_type == "Fix") checked @endif>Fix</option>
                                                        <option value="Percentage" @if($discount->discount_type == "Percentage") checked @endif>Percentage</option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Last Name
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="discount_amount">Discount Amount</label>
                                                <input type="text" class="form-control" id="discount_amount" name="discount_amount" value="{{$discount->discount_amount}}" placeholder="Discount Amount" required>
                                                <div class="invalid-feedback">
                                                    Provide a Correct Value
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" class="control-label">Choose Categories</label>
                                                <select class="select2 form-control select2-multiple" name="categories[]" multiple="multiple" data-placeholder="Choose Categories ...">
                                                    @foreach ($categories as $category)
                                                        <option value="{{$category['category_id']}}" @if(in_array($category['category_id'], explode(",", $discount->discount_categories))) checked @endif>{{$category['category_name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" class="control-label">Choose Brands</label>
                                                <select class="select2 form-control select2-multiple" name="brands[]" multiple="multiple" data-placeholder="Choose Brands ...">
                                                    @foreach ($brands as $brand)
                                                        <option value="{{$brand['id']}}" @if(in_array($brand['id'], explode(",", $discount->discount_brands))) checked @endif>{{$brand['brand_name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label" class="control-label">Starts On</label>
                                                <input type="datetime-local" class="form-control" id="starts_on" name="starts_on"  value="{{$discount->starts_on}}" placeholder="Starts On" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label" class="control-label">Expires On</label>
                                                <input type="datetime-local" class="form-control" id="expires_on" name="expires_on" value="{{$discount->expires_on}}"  placeholder="Expires On" required>
                                            </div>
                                        </div>

                                        @if ($is_admin)
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Select Warehouse</label>
                                                <select class="form-control select2" name="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}" @if($warehouse['id'] == $discount->warehouse) checked @endif>{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                                
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <button class="btn btn-info form-control mt-4" type="submit">Update Discount</button>
                                        </div>
                                    </div>
                                   
                                </form>
                            </div>
                        </div>
                        <!-- end card -->
                    </div> <!-- end col -->

                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Discounts</h4>
                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Discount</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Categories</th>
                                        <th>Brands</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $i = 1;
                                        @endphp
                                        @foreach ($discounts as $discount)
                                            <tr>
                                                <td>{{$i}}@php $i++; @endphp</td>
                                                <td>{{$discount['discount_title']}}</td>
                                                <td>{{$discount['discount_type']}}</td>
                                                <td>
                                                    @if($discount['discount_type'] == "Fix")
                                                        {{ $currency.$discount['discount_amount']}}
                                                    @else
                                                        {{ $discount['discount_amount'].'%'}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $discount_cat = Discounts::discounts_categories($discount['id']);
                                                        foreach ($discount_cat as $k => $v) {
                                                            if(!empty($v->category_name)){
                                                                echo "<li>".$v->category_name."</li>";
                                                            }
                                                        }
                                                    @endphp                                                   
                                                </td>
                                                <td>
                                                    @php
                                                        $discount_brand = Discounts::discounts_brands($discount['id']);
                                                        foreach ($discount_brand as $k => $v) {
                                                            if(!empty($v->brand_name)){
                                                                echo "<li>".$v->brand_name."</li>";
                                                            }
                                                        }
                                                    @endphp                                                   
                                                </td>

                                                <td>
                                                    <a href="{{route('edit.discounts.page', $discount['id'])}}" class="btn btn-success btn-sm "><span class="fa fa-edit"></span></a>
                                                    <a href="{{route('delete.discounts', $discount['id'])}}" class="btn btn-danger btn-sm "><span class="fa fa-times"></span></a>
                                                </td>
                                            </tr>
                                        @endforeach                                    
                                    </tbody>
                                </table>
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
<script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="/assets/libs/jszip/jszip.min.js"></script>
<script src="/assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="/assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<!-- Responsive examples -->
<script src="/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<script>
    $(document).ready(function(){
        $("#datatable").DataTable(),
        $("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf","colvis"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
        $(".dataTables_length select").addClass("form-select form-select-sm")
    });
</script>
@endsection