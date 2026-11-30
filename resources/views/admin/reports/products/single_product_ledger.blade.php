@extends('admin.app')
@section('title', 'Product Ledger Report')

@section('navbar')
 @include('components.admin-nav')
@endsection


@section('content')
<div class="main-content">
    
            <div class="page-content">
                <div class="container-fluid">
    
                    <!-- start page title -->
                    <div class="row no-print">
                        <div class="col-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">Product Ledger Report</h4>
    
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Stocks</a></li>
                                        <li class="breadcrumb-item active">Product Ledger Report</li>
                                    </ol>
                                </div>
    
                            </div>
                        </div>
                    </div>
                        
                    <div class="row no-print">  
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h3>Search</h3>
                                    <form method="post" action="{{route('reports.single.product.ledger')}}">
                                        @csrf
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
                                            <div class="col-sm-3 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Start Date</label>
                                                    <input type="date" class="form-control" name="start_date" value="{{(old('start_date')) ? old('start_date') : ''}}" placeholder="Select Start Date">
                                                </div>
                                            </div>
                                            <div class="col-sm-3 col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">End date</label>
                                                    <input type="date" class="form-control" name="end_date" value="{{(old('end_date')) ? old('end_date') : ''}}" placeholder="Select End Date">
                                                </div>
                                            </div>
                                            <div class="col-12"> 
                                                <div class="mb-3">
                                                    <div class="form-group product_search_group">
                                                        <label for="products_search"></label>
                                                        <input type="hidden" id="product" name="product" value="">
                                                        <input type="hidden" id="variation" name="variation" value="">
                                                        <input type="text" id="products_search" placeholder="Start Typing to search products" class="form-control">
                                                        <ul id="products_search_dropdown" style="display:none">
                                                            <li>Start Typing to Search</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <button type="submit" class='btn btn-success'>Load Leadger</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> 
                    </div>

                    <div class="row">  
                        <div class="col-xl-12">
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
                            @if (!empty($product))
                                <div id="all-printable">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title text-center extra-print-header">Ledger Report</h4>
                                            <h4 class="card-title extra-print-header">Item Name: {{$product['variation_name']}}</h4>
                                            <h4 class="card-title extra-print-header">{{date('d/m/Y', strtotime($start))}} - {{date('d/m/Y', strtotime($end))}}</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="product-data mb-3">
                                                <div class="row">
                                                    <div class="col-sm-6 col-md-4 col-lg-3">
                                                        <a class="image-popup-no-margins" href="/storage/{{$product['product_image']}}">
                                                            <img class="img-fluid img-thumbnail" alt="" src="{{url('/')}}/storage/{{$product['product_image']}}">
                                                        </a>
                                                    </div>
                                                    <div class="col-sm-6 col-md-8 col-lg-9 extra-print-top">
                                                        <h5 class="extra-print-child">Opening Stock: {{$opening_stock}}</h5>
                                                        <h5 class="extra-print-child">Avg Cost Price: {{$avg_cost_price}}</h5>
                                                        <h5 class="extra-print-child">Avg Sale Price: {{$avg_sale_price}}</h5>
                                                        <h5 class="extra-print-child">Stock in Hand: {{$current_stock}}</h5>
                                                        <h5 class="extra-print-child">Amount of Stock in Hand: {{$current_stock * $product['sale_price']}}</h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <h4>Stock Details</h4>
                                            <table id="datatable-buttons" class="custom-excel mt-3 table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Particular</th>
                                                        <th>Quantity</th>
                                                        <th>Debit</th>
                                                        <th>Credit</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $total_quantity = 0;
                                                        $total_debit = 0;
                                                        $total_credit = 0;
                                                    @endphp
                                                    @foreach ($purchased as $ps)
                                                        @php
                                                            $total_quantity += $ps->quantity;
                                                            $total_debit += ($ps->quantity * $product['sale_price']);
                                                        @endphp
                                                        <tr>
                                                            <td class="align-middle">{{date('d/m/Y',strtotime($ps->order_date))}}</td>
                                                            <td class="align-middle">
                                                                Purchased
                                                            </td>
                                                            <td class="align-middle">{{$ps->quantity}}</td>
                                                            <td class="align-middle">{{$ps->quantity * $product['sale_price']}}</td>
                                                            <td class="align-middle"></td>
                                                        </tr>
                                                    @endforeach
                                                    @foreach ($sold as $ss)
                                                        @php
                                                            $total_quantity = $total_quantity - $ss->quantity;
                                                            $total_credit += ($ss->quantity * $product['sale_price']);
                                                        @endphp
                                                        <tr>
                                                            <td class="align-middle">{{date('d/m/Y',strtotime($ss->sold_date))}}</td>
                                                            <td class="align-middle">
                                                                Sale
                                                            </td>
                                                            <td class="align-middle">-{{$ss->quantity}}</td>
                                                            <td class="align-middle"></td>
                                                            <td class="align-middle">{{$ss->quantity * $product['sale_price']}}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="align-middle"></td>
                                                        <th class="align-middle"></th>
                                                        <th class="align-middle">Total</th>
                                                        <th class="align-middle">{{$total_debit}}</th>
                                                        <th class="align-middle">{{$total_credit}}</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="align-middle"></td>
                                                        <th class="align-middle">
                                                            Stock in Hand
                                                        </th>
                                                        <th class="align-middle">{{$total_quantity}}</th>
                                                        <th class="align-middle">Amount of Stock in Hand</th>
                                                        <th class="align-middle">{{$total_debit - $total_credit}}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div> 
                    </div>
                    
                    
                </div>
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
        let typingTimer;
        $(document).ready(function(){
            $("#datatable").DataTable({
                lengthChange:!1,
                "searching": false,
                "paging":   false,
                //"ordering": false,
                //"aaSorting": [[ 0, "asc" ]]
                "aoColumns": [{
                    "sType": 'asc',
                    "bSortable": true
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                }]
            }),
            $("#datatable-buttons").DataTable({
                
                "searching": false,
                "paging":   false,
                "aoColumns": [{
                    "sType": 'asc',
                    "bSortable": true
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                },
                {
                    "bSortable": false
                }],
                lengthChange:!1,
                buttons:[  
            
                {
                extend: 'print',
                text: 'Print',
                autoPrint: false,
                customize: function ( win ) {
                    $(win.document.body)
                        .css( 'font-size', '10pt' )
                        .prepend(
                            '<img src="{{url('/')}}/storage/{{$settings->admin_logo_dark}}" style="opacity:0.1; position:fixed; top:50%; left:50%; width:70%; transform: translate(-50%, -50%);" />'
                        );
                    var new_data = $('#all-printable').html();
                    $(win.document.body).html(new_data);
                    $(win.document.body).find( 'table' )
                        .addClass( 'compact' ).removeClass('nowrap') 
                        .css( {'font-size': 'inherit', 'width' : '100%', 'border-color':'#000'} );

                    $(win.document.body).find( 'table thead' )
                        .addClass( 'alert-info' ).css({'border-color':'#000'});

                    $(win.document.body).find( '.dt-buttons, .dataTables_info' ).hide();

                }
            },
            {
                text: 'Excel',
                extend: 'excelHtml5',
                customize: function ( xlsx ){
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var extra_top_rows = $('.extra-print-top');
                    var extra_bottom_rows = $('.extra-print-bottom');
                    var header_text = '';
                    $('.extra-print-header').each(function(){
                        header_text += $(this).text()+" ";
                    });
                    var all_rows = $('.custom-excel tr');
                    
                    var current_index = 1;
                    var all_xml_rows = '';

                    var clRow = $('row', sheet);
                    function nextChar(c) {
                        return String.fromCharCode(c.charCodeAt(0) + 1);
                    }

                    function CreateTableRow(index,row) {
                        var row_character = 'A';
                        var design = row.attr('xl_design');
                        if(design == '' || design == null){
                            design = '0';
                        }
                        var columns = row.find('td');
                        if(columns.length == 0){
                            columns = row.find('th');
                        }
                        msg='<row r="'+index+'">'
                        columns.each(function(){
                            msg += '<c t="inlineStr" r="' + row_character + index + '" s="'+design+'">';
                            msg += '<is>';
                            msg += '<t>'+$(this).text()+'</t>';
                            msg += '</is>';
                            msg += '</c>';
                            row_character = nextChar(row_character);
                        });
                        msg += '</row>';
                        return msg;
                    }

                    function Headerrow(index,text) {
                        msg='<row r="'+index+'">'
                        var design = '17';
                        msg += '<c t="inlineStr" r="A'+index+'" s="'+design+'">';
                        msg += '<is>';
                        msg +=  '<t>'+text+'</t>';
                        msg+=  '</is>';
                        msg+='</c>';
                        msg += '</row>';
                        return msg;
                    }
                    function Addrow(index,data) {
                        var row_character = 'A';
                        msg='<row r="'+index+'">'
                        for(i=0;i<data.length;i++){
                            var value = data[i].v;
                            var design = data[i].d;
                            if(design == '' || design == null){
                                design = '0';
                            }
                            msg += '<c t="inlineStr" r="' + row_character + index + '" s="'+design+'">';
                            msg += '<is>';
                            msg +=  '<t>'+value+'</t>';
                            msg+=  '</is>';
                            msg+='</c>';
                            row_character = nextChar(row_character);
                        }
                        msg += '</row>';
                        return msg;
                    }
                    all_xml_rows += Headerrow(current_index,header_text);
                    current_index++;

                    extra_top_rows.each(function(){
                        var childs = $(this).find('.extra-print-child');
                        if(childs.length > 0){
                            var xml_childs = [];
                            childs.each(function(){
                                var data = {
                                    v: $(this).text(),
                                    d: $(this).attr('xl_design')
                                }
                                xml_childs.push(data);
                            });
                            all_xml_rows += Addrow(current_index, xml_childs);
                            current_index++;
                        }
                        
                    });

                    all_rows.each(function(){
                        all_xml_rows += CreateTableRow(current_index, $(this));
                        current_index++;
                    });
                    extra_bottom_rows.each(function(){
                        var childs = $(this).find('.extra-print-child');
                        var xml_childs = [];
                        childs.each(function(){
                            var data = {
                                v: $(this).text(),
                                d: $(this).attr('xl_design')
                            }
                            xml_childs.push(data);
                        });
                        all_xml_rows += Addrow(current_index, xml_childs);
                        current_index++;
                    });
                    sheet.childNodes[0].childNodes[1].innerHTML = all_xml_rows;
                }
            } 
            ],
                "pageLength": 50,
                fixedColumns: true
            }).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
            $(".dataTables_length select").addClass("form-select form-select-sm");
            $('.selectpicker').selectpicker();
        });

        $(document).on('input', '.bootstrap-select input[aria-label="Search"]', function(e) {
            var code = $(this).val();            
            var warehouse_id = $('#warehouse').val();
            if(warehouse_id == '0'){
                alert("Select a warehouse first");
                return false;
            }
            if (code.length >= 3) {
                $.ajax({
                    url: "{{route('search.warehouse.products')}}",
                    data: {
                        warehouse: warehouse_id,
                        term: code
                    },
                    success: function(r) {
                        $('#product_search').html(r);
                        $('#product_search').selectpicker('refresh');
                    },
                    error: function(err) {
                        console.log(err)
                    }
                });
            }
                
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
            var title = $(this).text();
            $('#products_search').val(title);
            $('#product').val(p_id);
            $('#variation').val(variation);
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