@extends('admin.app')

@section('title', 'Add Product')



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

                            <h4 class="mb-0">Add Product</h4>



                            <div class="page-title-right">

                                <ol class="breadcrumb m-0">

                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>

                                    <li class="breadcrumb-item active">Add Product</li>

                                </ol>

                            </div>



                        </div>

                    </div>

                </div>

                <!-- end page title -->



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

                    <form class="needs-validation pb-5" novalidate action="{{route('add.excel.product')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            

                            <div class="col-12">
                                <h4 class="card-title">Product Excel File</h4>
                                    <input type="file" name="excel_file" class="">
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <button class="btn btn-primary form-control mt-4" type="submit">Load Products</button>
                            </div>
                        </div>
                       
                    </form>

                    <form class="needs-validation mt-5" novalidate action="{{route('add.excel.variation')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            

                            <div class="col-12">
                                <h4 class="card-title">Variation Excel File</h4>
                                    <input type="file" name="excel_file" class="">
                            </div>

                        </div>
                        <div class="row"> 
                            <div class="col-lg-12">
                                <button class="btn btn-primary form-control mt-4" type="submit">Load Variations</button>
                            </div>
                        </div>
                       
                    </form>

                    </div> <!-- end col -->

                

                   

                </div>





                <div class="row">

                    <div class="col-lg-12">

                        

                    </div>

                </div>
  
            </div>

        </div>

        

    </div>

@endsection







@section('extra-scripts')
<script src="/assets/libs/jquery.repeater/jquery.repeater.min.js"></script>
<script src="/assets/js/pages/form-repeater.int.js"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>

    $(document).ready(function(){

        $("#product_description").summernote({

            placeholder: 'Product Description',

            tabsize: 2,

            height: 100

        });
    });

   
    $('#add_category').click(function(){ 
        var cat = window.prompt('Add category name');
        var slug = '';
        $.ajax({
            url: '{{route("createCatSlug")}}',
            data: {title: cat},
            success: function(result){
                if(result != false){
                    if(result == ''){
                        alert("Category Cannot be created");
                        return;
                    }
                    $.ajax({
                        url: "{{route('add.instant.category')}}",
                        data: {
                            category_name: cat,
                            slug: result
                        },
                        success: function(r){
                            if(r != false){
                                $('#categories').html(r);
                                $(".select2").select2(); 
                                console.log(r);
                            }
                        },
                        error: function(e){
                            console.log(e);
                        }
                    });
                    
                }
            }
        });
        
    });

    $('#add_brand').click(function(){ 
        var brand = window.prompt('Add Brand name');
        var slug = '';
        $.ajax({
            url: '{{route("createBrandSlug")}}',
            data: {title: brand},
            success: function(result){
                if(result != false){
                    if(result == ''){
                        alert("Brand Cannot be created");
                        return;
                    }
                    $.ajax({
                        url: "{{route('add.instant.brand')}}",
                        data: {
                            brand_name: brand,
                            slug: result
                        },
                        success: function(r){
                            if(r != false){
                                $('#brands').html(r);
                                $(".select2").select2(); 
                                console.log(r);
                            }
                        },
                        error: function(e){
                            console.log(e);
                        }
                    });
                    
                }
            }
        });
        
    });

    $('#add_type').click(function(){ 
        var type = window.prompt('Add type name');
        $.ajax({
            url: "{{route('add.instant.type')}}",
            data: {
                type_name: type,
                slug: result
            },
            success: function(r){
                if(r != false){
                    $('#types').html(r);
                    $(".select2").select2(); 
                    console.log(r);
                }
            },
            error: function(e){
                console.log(e);
                alert('Type cannot be added: '+ e)
            }
        });
    });

    $('#product_code').keyup(function(){
        $('#pos_code').val($('#product_code').val());
        setTimeout(function(){
            $.ajax({
                url: "{{route('check.pos.code')}}",
                data: {code: $('#product_code').val()},
                success: function(r){
                    if(r == 'false'){
                        $('#product_code').addClass('border border-danger');
                        $('#product_code').removeClass('border border-success');
                        $('.product-code-err').removeClass('text-sucess');
                        $('.product-code-err').addClass('text-danger');
                        $('.product-code-err').text('This Code is already in use!');
                    }else{
                        $('#product_code').removeClass('border border-danger');
                        $('#product_code').addClass('border border-success');
                        $('.product-code-err').removeClass('text-danger');
                        $('.product-code-err').addClass('text-success');
                        $('.product-code-err').text('This Code elligible for use!');

                    }
                },
                error: function(err){
                    console.log(err)
                }
            });
            $('.sale_price').val($('#sale_price').val());
        }, 800);
    });

    // $('#product_code').change(function(){

    //         setTimeout(function(){

    //             var code = $('#product_code').val();

    //             if(code == '' || code <= 0){

    //                 alert('No UPC code was entered');

    //             }else{

    //                 $.ajax({    

    //                     url: "{{route('scan.barcode')}}",

    //                     data: {code: code},

    //                     success: function(result){ 

    //                         var r = JSON.parse(result);

    //                         if(r.code == 'OK'){

    //                             if(r.total == 1){

    //                                 var item = r.items[0];

    //                                 $('#product_name').val(item.title);

    //                                 $('#product_description').text(item.description);

    //                                 $('.note-placeholder').hide();

    //                                 $(".note-editable").text(item.description);

    //                                 console.log(item);

    //                             }else{

    //                                 alert('No Product Was found Kindly enter data manually');

    //                             }

    //                         }else{

    //                             alert('No Product Was found Kindly enter data manually');

    //                             console.log(r);

    //                         }

                            

    //                     }

    //                 });

    //             }

    //             //console.log(code);

    //             }, 800);
    //     // }
        
    // });     

</script>

<style>
    #add_category{
        cursor: pointer;
    }
</style>

@endsection



