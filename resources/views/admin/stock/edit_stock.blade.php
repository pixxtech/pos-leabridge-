<?php
use App\Models\Product;
?>
@extends('admin.app')
@section('title', 'Edit Stock')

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
                            <h4 class="mb-0">Edit Stock</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Stock</a></li>
                                    <li class="breadcrumb-item active">Edit Stock</li>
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

                                <form class="outer-repeater" method="post" action="{{route('edit.stock')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div data-repeater-list="outer-group" class="outer">
                                        <div data-repeater-item class="outer">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <div class="form-group product_search_group">
                                                            <label for="products_search"></label>
                                                            <input type="text" id="products_search" placeholder="Start Typing to search products" class="form-control">
                                                            <ul id="products_search_dropdown" style="display:none">
                                                                <li>Start Typing to Search</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="ref_num">Reference #: {{$stock['ref_num']}}</label>
                                                        <input type="hidden" name="stock_id" value="{{$stock['stock_id']}}">
                                                        <input type="hidden" name="ref_num" value="{{$stock['ref_num']}}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="order_date">Invoice Date:</label>
                                                        <input type="date" class="form-control" id="order_date" name="order_date" value="{{date('Y-m-d', strtotime($stock['order_date']))}}" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_order_no">Order #:</label>
                                                        <input type="text" class="form-control" id="stock_order_no" name="stock_order_no" value="{{$stock['stock_order_no']}}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_invoice_no">Invoice #:</label>
                                                        <input type="text" class="form-control" id="stock_invoice_no" name="stock_invoice_no" value="{{$stock['stock_invoice_no']}}" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="supplier_id">Suppliers</label>
                                                        <select class="form-control select2" id="supplier_id" name="supplier_id" required>
                                                            <option value="0">Select</option>
                                                            @foreach ($suppliers as $supplier)
                                                                <option value="{{$supplier['id']}}" {{($supplier['id'] == $stock['supplier_id']) ? 'selected' : ''}}>{{$supplier['supplier_name']}} - {{$supplier['supplier_code']}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                @if (!empty($warehouses))
                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="warehouse">Warehouse</label>
                                                        <select class="form-control select2" id="warehouse" name="warehouse">
                                                            <option value="0">Select</option>
                                                            @foreach ($warehouses as $warehouse)
                                                                <option value="{{$warehouse['id']}}" {{($warehouse['id'] == $stock['warehouse']) ? 'selected' : ''}}>{{$warehouse['warehouse_name']}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="col-sm-6 col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="order_document">Document</label><br>
                                                        <input type="file" id="order_document" name="order_document">
                                                        @if (!empty($stock['order_document']))
                                                            <span><a href="/storage/{{$stock['order_document']}}" target="_blank">Attached Documment</a> </span>
                                                        @else

                                                        @endif
                                                    </div>
                                                </div>



                                            </div>
                                            <table class="table table-hover order-list">
                                                <thead>
                                                    <tr>
                                                        <th>Product Code</th>
                                                        <th>Name</th>
                                                        <th>POS Code</th>
                                                        <th>Quantity</th>
                                                        <th>Condition</th>
                                                        <th>Unit Cost</th>
                                                        <th>Net Amount</th>
                                                        <th>T. Discount</th>
                                                        <th>Total Tax</th>
                                                        <th>SubTotal</th>
                                                        <th><i class="fa fa-trash"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($stock['stock_data'] as $sd )
                                                    <tr class='product product_{{$sd['product_id']}}' variation='{{$sd['variation_id']}}' product='{{$sd['product_id']}}' var='{{$sd['variation_id']}}' id='product_{{$sd['product_id']}}_{{$sd['variation_id']}}'>
                                                        <td>
                                                            <input type="hidden" name="product_stock_id[]" value="{{$sd['product_stock_id']}}">
                                                            <input type='text' class='form-control' name='product_sup_code[]' value='{{$sd['product_code']}}'>
                                                        </td>
                                                        <td>
                                                            {{$sd['variation_name']}}
                                                            <input type='hidden' name='products[]' value='{{$sd['product_id']}}'>
                                                            <input type='hidden' name='variations[]' value='{{$sd['variation_id']}}'>
                                                            <input type='hidden' name='product_type[]' value='{{$sd['product_type']}}'>
                                                        </td>
                                                        <td>{{$sd['pos_code']}}</td>
                                                        <td><input type='number' class='form-control calculate quantity' id='quantity_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='quantity[]' value='{{$sd['quantity']}}'></td>
                                                        <td>
                                                            <select class='form-control' id='condition_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='product_condition[]'>
                                                                <option value='1' {{$sd['product_condition'] == '1' ? 'selected' : ''}}>New</option>
                                                                <option value='2' {{$sd['product_condition'] == '2' ? 'selected' : ''}}>Old</option>
                                                            </select>
                                                        </td>


                                                        <td><input type='number' step='0.0001' class='form-control calculate cost' id='cost_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='cost[]' value='{{$sd['unit_price']}}'></td>
                                                        <td><span id='product_total_price_{{$sd['product_id']}}_{{$sd['variation_id']}}'></span></td>
                                                        <td><input type='number' step='0.0001' class='form-control calculate discount' id='discount_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='discount[]' value='{{$sd['discount_offered']}}'></td>
                                                        <td><input type='number' step='0.0001' class='form-control calculate tax' id='tax_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='tax[]' value='{{$sd['tax_paid']}}'></td>
                                                        <td><input type='hidden' class='sub_total_{{$sd['product_id']}}_{{$sd['variation_id']}}' name='sub_total[]' value=''> <b><span id='sub_total_{{$sd['product_id']}}_{{$sd['variation_id']}}'></span></b></td>
                                                        <td><span class='fa fa-trash text-danger delete' product='{{$sd['product_id']}}' variation='{{$sd['variation_id']}}' stock_id='{{$sd['product_stock_id']}}'></span></td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr><th colspan="4" class="text-right">Total</th>
                                                        <th id="total-qty">
                                                                0
                                                        </th>
                                                        <th id="total-cost">
                                                            0.00
                                                        </th>
                                                        <th id="total-discount">
                                                            0.00
                                                        </th>
                                                        <th id="total-tax">
                                                            0.00
                                                        </th>
                                                        <th id="total">
                                                            0.00
                                                        </th>
                                                        <th>
                                                            <input type="hidden" name="total_sub_total" value="" class="sub_total">
                                                            <input type="hidden" name="total_quantity" value="" class="total-qty">
                                                            <input type="hidden" name="total_discount" value="" class="total-discount">
                                                            <input type="hidden" name="total_tax" value="" class="total-tax">
                                                            <input type="hidden" name="grand_total" value="" class="total">
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>


                                            <button type="submit" class="btn btn-primary update_btn">Update</button>
                                        </div>
                                    </div>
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
    let typingTimer;
    $(document).ready(function(){
        $(document).on('input', '#products_search', function(){
            var input, filter, ul, li, a, i;
            {{-- input = document.getElementById('products_search');
            filter = input.value.toUpperCase();
            ul = document.getElementById("products_search_dropdown");
            li = ul.getElementsByTagName("li");
            for (i = 0; i < li.length; i++) {
                txtValue = li[i].textContent || li[i].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                li[i].style.display = "";
                } else {
                li[i].style.display = "none";
                }
            } --}}
        });

        $(document).on('input', '#products_search', function(){
            clearTimeout(typingTimer);
            var term = $(this).val();
            if (term.length > 3) {
                typingTimer = setTimeout(function(){
                    $.ajax({
                        url: "{{route('search.all.products')}}",
                        data: {
                            term: term,
                            basic: 1
                        },
                        success: function(r) {
                            console.log(r);
                            var data = '';
                            if(r == ''){
                                data += '<li>Not Items found</li>';
                            }else{
                                $.each(r, function(key, i){
                                    data += '<li data-product="' + i.p_id + '" data-variation="' + i.variation_id + '">'+ i.variation_name + '-' + i.prefered_code + '-' + i.pos_code +'</li>';
                                });
                            }
                            $('#products_search_dropdown').html(data);
                        },
                        error: function(err) {
                            console.log(err)
                        }
                    }).done(function(r){
                        $('#products_search_dropdown').show();
                    });
                }, 800);
            }
        });

        $(document).on('click', '#products_search_dropdown li', function(){
            var p_id = $(this).data('product');
            var variation = $(this).data('variation');

            console.log(p_id);
            console.log(variation);
            $.ajax({
                url: "{{route('add.stock.product')}}",
                //type: 'POST',
                data: {
                    product_id: p_id,
                    variation_id: variation,
                },
                success: function(result){
                    //console.log(result)
                    $('.order-list tbody').append(result);
                    calculate_all_stock();
                },
                error: function(error){
                    console.log(error);
                }

            });
            calculate_all_stock();
        });


        $('#products_search').blur(function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function(){
                $('#products_search_dropdown').hide();
            }, 1000);
        }).focus(function() {
            clearTimeout(typingTimer);
            $('#products_search_dropdown').show();
        });

        $(document).on('click', '.delete', function() {
            var p_id = $(this).attr('product');
            var v_id = $(this).attr('variation');
            $('#product_' + p_id + "_" + v_id).remove();
            calculate_all_stock();
        });
    });

    $(document).ready(function(){


        $(document).on('click', '.delete', async function(e){
            e.preventDefault();
            var stock_id = $(this).attr('stock_id');
            var p_id = $(this).attr('product');
            var v_id = $(this).attr('variation');
            if(stock_id == "" || stock_id == "0"){
                $('#product_' + p_id + "_" + v_id).remove();
                return ;
            }else{
                var confirm = window.confirm('This product will be deleted permanently from this invoice.')
                if(confirm){
                   await $.ajax({
                        url: "{{route('ajax.delete.stock')}}",
                        data: {
                            stock_id : stock_id
                        },
                        success: function(r){
                            console.log(r)
                            if(r){
                                $('#product_' + p_id + "_" + v_id).remove();
                                calculate_all_stock();
                                //$('.update_btn').click();
                            }

                        },
                        error: function(err){
                            console.log(err)
                        }
                    })
                }

            }

        });

        calculate_all_stock();





    });


</script>
<style>
    .product_search_group{
        position:relative;
    }
    .product_search_group ul{
        position:absolute;
        left:0;
        z-index:999;
        width:100%;
        background: #eee;
        border:1px solid #ccc;
        list-style:none;
        padding:0;
        max-height: 270px;
        overflow-x: hidden;
        overflow-y: scroll;
    }
    .product_search_group ul li{
        border-bottom:1px solid #ccc;
        padding:10px;
        cursor:pointer;
    }
    .product_search_group ul li:hover{
        background: #ccc;
    }
</style>
@endsection
