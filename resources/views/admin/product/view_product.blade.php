<?php
    use App\Models\Category;
    use App\Models\Product;
    use App\Models\Brand;
    use App\Models\Settings;
    use App\Models\Gallery;
    use App\Models\Warehouse;
    use App\Models\Discounts;
?>
@extends('admin.app')
@section('title', 'Products')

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
                            <h4 class="mb-0">Products</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Products</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                
                <div class="row">
                    
                    @include('components.products-view-sidebar')

                    <div class="col-xl-9 col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div>
                                    <div class="row">
                                        <div class="col-md-6">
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
                                            <div>
                                                <h5>All Products</h5>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-inline float-md-end">
                                                <div class="search-box ms-2">
                                                    <div class="position-relative">
                                                        <form action="{{route('search.view.product')}}" method="get">
                                                            <input type="text" class="form-control bg-light border-light rounded" name="search_term" value="{{old('search_term')}}" placeholder="Search..."> <i class="mdi mdi-magnify search-icon"></i> 
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($all_products !== false && !empty($all_products['data']))
                                    <div class="row">
                                        @foreach ($all_products['data'] as $pr)
                                        <div class="col-xl-4 col-sm-6">
                                            <div class="product-box">
                                                <div class="product-img pt-4 px-4">
                                                    
                                                        <?php
                                                            $disc = Discounts::get_product_discounts($pr, $warehouse);
                                                            $discount_price = $pr['variations'][0]->sale_price;
                                                        if ($disc->count() > 0){
                                                            foreach ( $disc as $d){
                                                                if($d['discount_type'] == 'Fix'){
                                                                    $discount_price = $discount_price - $d['discount_amount'];
                                                                    echo '<div class="product-ribbon badge bg-success">'.$currency.$d['discount_amount'].'</div>';
                                                                }elseif($d['discount_type'] == 'Percentage'){
                                                                    $discount_price = $discount_price - ($discount_price * $d['discount_amount'] / 100);
                                                                    echo '<div class="product-ribbon badge bg-danger">'.$d['discount_amount'].'%</div>';
                                                                }

                                                            }
                                                        }
                                                        ?>
                                                    
                                                    

                                                    <div class="product-wishlist">
                                                        <a href="{{route('edit.product', $pr['id'])}}"> <i class="fa fa-edit"></i> </a>
                                                        <a class="delete-product" href="{{route('delete.product', $pr['id'])}}"> <i class="fa fa-trash"></i> </a>
                                                    </div> <img src="/storage/{{$pr['product_image']}}" alt="" class="img-fluid mx-auto d-block"></div>
                                                <div class="text-center product-content p-4">
                                                    <h5 class="mb-1"><a href="#" class="text-dark">{{$pr['product_name']}}</a></h5>
                                                    <p class="text-muted font-size-13">{{Product::get_product_categories_name($pr['id'])}}</p>

                                                    
                                                    <h5 class="mt-3 mb-0">
                                                        <?php
                                                        if($discount_price == $pr['variations'][0]->sale_price){
                                                            echo $currency.$pr['variations'][0]->sale_price;
                                                        }else{ ?>
                                                            <span class="text-muted me-2">
                                                                <del>{{$currency.$pr['variations'][0]->sale_price}}</del>
                                                            </span>
                                                            {{$currency.$discount_price}}
                                                        <?php } ?>      
                                                    </h5>
                                                    

                                                    <ul class="list-inline mb-0 text-muted product-color">
                                                        <li class="list-inline-item"> Colors : </li>
                                                        <li class="list-inline-item"> <i class="mdi mdi-circle text-danger"></i> </li>
                                                        <li class="list-inline-item"> <i class="mdi mdi-circle text-dark"></i> </li>
                                                        <li class="list-inline-item"> <i class="mdi mdi-circle text-light"></i> </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <!-- end row -->
                                        {{-- {{ $all_products->links('vendor.pagination.custom') }}     --}}


                                        @if ($all_products['last_page'] > 1)
                                        <div class="row mt-4">
                                            <div class="col-sm-6">
                                                <div>
                                                    <p class="mb-sm-0">Page {{$all_products['current_page']}} of {{$all_products['last_page']}}</p>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="float-sm-end">
                                                    <ul class="pagination pagination-rounded mb-sm-0">
                                                        
                                                        @if(empty($all_products['prev_page_url']))
                                                            <li class="page-item disabled"> <a href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></a> </li>
                                                        @else
                                                            <li class="page-item"> <a href="{{ $all_products['prev_page_url'] }}" class="page-link"><i class="mdi mdi-chevron-left"></i></a> </li>
                                                        @endif
                                                        @foreach ($all_products['links'] as $page)                    
                                                            @if($loop->index != '0' && $loop->index != array_key_last($all_products['links']))
                                                                @if ($page['active'])
                                                                    <li class="page-item active"> <a href="#" class="page-link">{{ $page['label'] }}</a> </li>
                                                                @else
                                                                    <li class="page-item"> <a href="{{ $page['url'] }}" class="page-link">{{ $page['label'] }}</a> </li>                
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                        @if (!empty($all_products['next_page_url']))
                                                            <li class="page-item"> <a href="{{ $all_products['next_page_url'] }}" class="page-link"><i class="mdi mdi-chevron-right"></i></a> </li>
                                                        @else
                                                            <li class="page-item disabled"> <a href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></a> </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                @else
                                <div class="row">
                                    <div class="col-12">
                                        Sorry Nothing was Found
                                    </div>
                                </div>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- container-fluid -->
        </div>
    </div>
@endsection



@section('extra-scripts')
<script>
    $('.delete-product').click(function(e){
    if(!confirm('Are you sure you want to delete the product?')){
        e.preventDefault();
    }
});
</script>
@endsection