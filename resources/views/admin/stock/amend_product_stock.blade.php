@extends('admin.app')
@section('title', 'Amend Product Stock')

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
                            <h4 class="mb-0">Amend Product Stock</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Stock</a></li>
                                    <li class="breadcrumb-item active">Amend Product Stock</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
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
    
                                    
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="warehouse">Warehouse</label>
                                                <select class="form-control select2" id="warehouse" name="warehouse">
                                                    <option value="0">Select</option>
                                                    @foreach ($warehouses as $warehouse)
                                                        <option value="{{$warehouse['id']}}">{{$warehouse['warehouse_name']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-8"> 
                                            <div class="mb-3">
                                                <label for="product_search">Search Product</label>
                                                <select class="inner form-control select2" id="product_search" name='product_id'>
                                                    {{-- @foreach ($products as $product)
                                                        <option value="{{$product['id']}}">{{$product['product_name']}} - {{$product['product_code']}} - {{$product['prefered_code']}}</option>
                                                    @endforeach --}}
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="col-sm-6">
                                            <button class="btn btn-primary">Load Product Stock</button>
                                        </div> --}}
                                    </div>

                                    <form class="save-product-stock-form" action="{{route('amend.product.warehouse.stock.details')}}">
                                        @csrf
                                        <table class="table table-hover product-list">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Barcode (POS)</th>
                                                    <th>Cost Price</th>
                                                    <th>Sale Price</th>
                                                    <th>Available Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>

                                        
                                        <button type="submit" class="btn btn-primary" id="save-product-stock">Save Product Stock</button>
                                    </form>


                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                
            </div> <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')
<script>
    $(document).ready(function(){
        $(document).on('input', 'input[aria-controls="select2-product_search-results"]', function(e) {
            var code = $(this).val();            
            var warehouse_id = $('#warehouse').val();
            if(warehouse_id == '0'){
                alert("Select a warehouse first");
                return false;
            }
            if (code.length > 3) {
            console.log(code);
                $.ajax({
                    url: "{{route('search.warehouse.products')}}",
                    data: {
                        warehouse: warehouse_id,
                        term: code
                    },
                    success: function(r) {
                        $('#product_search').html(r);
                        $("#product_search").select2('open').val(null);
                    },
                    error: function(err) {
                        console.log(err)
                    }
                });
            }
                
        });

        
        $(document).on('change', '#product_search', function(e) {
            var variation = $('#product_search').val();            
            var warehouse_id = $('#warehouse').val();
            if(variation == "" || variation == null){
                return false;
            }
            $.ajax({
                url: "{{route('get.product.warehouse.stock.details')}}",
                data: {
                    warehouse: warehouse_id,
                    variation: variation
                },
                success: function(r) {
                    var load_new = true;
                    var data = "";
                    if($('.product-list').hasClass('product-loaded')){
                        load_new = prompt('A product is already loaded do you want to load a new product.');
                    }
                    if(load_new){
                        data += '<tr>';
                        data += '<td><input type="text" class="form-control" name="variation_name" value="' + r.variation_name + '"></td>';
                        data += '<td><input type="text" class="form-control" name="pos_code" value="' + r.pos_code + '"></td>';
                        data += '<td><input type="text" class="form-control" name="cost_price" value="' + r.cost_price + '"></td>';
                        data += '<td><input type="text" class="form-control" name="sale_price" value="' + r.sale_price + '"></td>';
                        data += '<td>';
                        if(r.stock == "" || r.stock == null){
                            data += '<input type="number" min="0" class="form-control" name="quantity" value="0">';
                        }else{
                            data += '<input type="number" min="0" class="form-control" name="quantity" value="' + r.stock.available_stock + '">';
                        }
                        data += '<input type="hidden" name="product_id" value="' + r.p_id + '">';
                        data += '<input type="hidden" name="variation_id" value="' + r.variation_id + '">';
                        data += '<input type="hidden" name="warehouse_id" value="' + warehouse_id + '">';
                        data += '</td>';
                        data += '</tr>';
                    }
                    
                    if(data == ""){
                        toastr.error("Product didn't Load");
                    }else{
                        $('.save-product-stock-form table tbody').html(data);
                    }
                },
                error: function(err) {
                    console.log(err)
                    var errors = err.responseJSON.errors.toArray(); 
                    errors.forEach(function($i, $k){
                        toastr.error($i);
                    });
                }
            });
        });

        $('#save-product-stock').click(function(e) {
            e.preventDefault();
            var form = $('.save-product-stock-form')[0];
            var data = new FormData(form);
            $.ajax({
                url: "{{route('amend.product.warehouse.stock.details')}}",
                type: 'POST',
                enctype: 'multipart/form-data',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                success: function(r) {
                    console.log(r);
                    display_response(r.status, r.msg)
                },
                error: function(err) {
                    display_laravel_errors(err);
                }
            });
        });
     
    });

    
</script>
@endsection