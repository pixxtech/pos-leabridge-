<?php 
    use App\Models\Product;
    use App\Models\Brand;
    use App\Models\Category;
    use App\Models\StockDetails;
?>
@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Shop')
@section('page-description', $settings->meta_description)
@section('page-keywords', $settings->meta_keywords)
@section('page-author', $settings->web_name)
{{-- Meta Details --}}
@section('header-class', 'mb-0')


@section('breadcrumbs')
<div class="breadcrumb-area">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <ul>
                <li class="archive_type"><a href="#">Home</a></li>
                <li class="active">Shop</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')

<div class="content-wraper pt-60 pb-60 pt-sm-30">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10 col-md-9 col-sm-7 order-1 order-lg-2">
                <!-- shop-top-bar start -->
                <div class="shop-top-bar mt-0">
                    <div class="shop-bar-inner">
                        <div class="product-view-mode">
                            <!-- shop-item-filter-list start -->
                            <ul class="nav shop-item-filter-list" role="tablist">
                                <li class="active" role="presentation"><a aria-selected="true" class="active show" data-toggle="tab" role="tab" aria-controls="grid-view" href="#grid-view"><i class="fa fa-th"></i></a></li>
                            </ul>
                            <!-- shop-item-filter-list end -->
                        </div>
                        <div class="toolbar-amount">
                            <span>Showing 1 to 9 of 15</span>
                        </div>
                    </div>
                    <!-- product-select-box start -->
                    <div class="product-select-box">
                        <div class="product-select-box">
                            <div class="product-short">
                                <p>Sort By:</p>
                                <select class="nice-select">
                                    <option  data-sort="name:asc">Name (A - Z)</option>
                                    <option  data-sort="name:desc">Name (Z - A)</option>
                                    <option  data-sort="price:asc">Price (Low &gt; High)</option>
                                    <option  data-sort="price:desc">Price (High &gt; Low)</option>
                                    {{-- <option  data-sort="price:desc">Rating (Lowest)</option> --}}
                                    {{-- <option  data-sort="price:asc">Model (A - Z)</option>
                                    <option  data-sort="price:asc">Model (Z - A)</option> --}}
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- product-select-box end -->
                </div>
                <!-- shop-top-bar end -->
                <!-- shop-products-wrapper start -->
                <div class="shop-products-wrapper">
                    <div class="tab-content">
                        <div id="grid-view" class="tab-pane fade active show" role="tabpanel">
                            <div class="product-area shop-product-area">
                                <div class="row">
                                    @if ($products->count() > 0)
                                        @foreach ($products as $product)
                                        @php
                                            $brand_details = Brand::brand_details_by_id($product->brand);
                                        @endphp
                                        <div class="col-lg-2 col-md-3 col-sm-4 mt-40 product" data-name="{{$product->product_name}}" data-price="{{$product->variations[0]->sale_price}}">
                                            <div class="single-product-wrap">
                                                <div class="product-image">
                                                    <a href="{{route('front.product', ['brand_slug' => $brand_details->slug, 'product_slug' => $product->product_slug])}}">
                                                        @if(!empty($product->product_image))
                                                            <img src="/storage/{{$product->product_image}}" alt="{{$product->product_name}}">
                                                        @else
                                                            <img src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/product/large-size/1.jpg')}}" alt="">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="product_desc">
                                                    <div class="product_desc_info">
                                                        <div class="product-review">
                                                            <h5 class="manufacturer">
                                                                @if (!empty($brand_details))
                                                                    <a href="{{route('front.brand', $brand_details->slug)}}">{{$brand_details->brand_name}}</a>    
                                                                @endif
                                                                
                                                            </h5>
                                                            <div class="rating-box">
                                                                <ul class="rating">
                                                                    <li><i class="fa fa-star-o"></i></li>
                                                                    <li><i class="fa fa-star-o"></i></li>
                                                                    <li><i class="fa fa-star-o"></i></li>
                                                                    <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                                    <li class="no-star"><i class="fa fa-star-o"></i></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <h4><a class="product_name" href="{{route('front.product', ['brand_slug' => $brand_details->slug, 'product_slug' => $product->product_slug])}}">{{$product->product_name}}</a></h4>
                                                        <div class="price-box">
                                                            <span class="new-price">{{$settings->currency.$product->variations[0]->sale_price}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="add-actions">
                                                        <ul class="add-actions-link">
                                                            @php 
                                                                $stock = StockDetails::check_warehouse_stock_by_product_id($product->variations[0]->variation_id);
                                                            @endphp
                                                            
                                                            @if($stock == '0')
                                                                <li class="add-cart text-danger text-center">Out of Stock</li>
                                                            @else
                                                                <li class="add-cart active"><a href="#" data_id='{{$product->variations[0]->variation_id}}'>Add to cart</a></li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                       
                        {{ $products->links('frontend.themes.'.$settings->active_theme.'.layout-parts.pagination') }}  

                    </div>
                </div>
                <!-- shop-products-wrapper end -->
            </div>
            <div class="col-lg-2 col-md-3 col-md-5 order-2 order-lg-1">
                <!--sidebar-categores-box start  -->
                <div class="sidebar-categores-box mt-sm-30 mt-xs-30">
                    <div class="sidebar-title">
                        <h2>Categories</h2>
                    </div>
                    <!-- category-sub-menu start -->
                    <div class="category-sub-menu">
                        <ul>
                            @foreach (Category::get_parent_categories() as $pc )
                                @php
                                    $child_count = Category::get_child_count($pc->category_id);
                                @endphp
                                @if($child_count > 0)
                                    <li class="has-sub "><a href="{{route('front.category', $pc->slug)}}">{{$pc->category_name}}</a>
                                        <ul>
                                            @foreach (Category::get_child_categories($pc->category_id) as $cc )
                                                <li><a href="{{route('front.category', $cc->slug)}}">{{$cc->category_name}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                <li class=""><a href="{{route('front.category', $pc->slug)}}">{{$pc->category_name}}</a></li>
                                @endif        
                            @endforeach
                        </ul>
                    </div>
                    <!-- category-sub-menu end -->
                </div>

                <div class="sidebar-categores-box mt-sm-30 mt-xs-30">
                    <div class="sidebar-title">
                        <h2>Brands</h2>
                    </div>
                    <!-- category-sub-menu start -->
                    <div class="category-sub-menu">
                        <ul>
                            @php
                                $all_brands = Brand::all();
                            @endphp
                            @if($all_brands->count() > 0)
                                @foreach ( $all_brands as $br )
                                    <li class=""><a href="{{route('front.brand', $br->slug)}}">{{$br->brand_name}}</a></li>
                                @endforeach
                            @endif   
                        </ul>
                    </div>
                    <!-- category-sub-menu end -->
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
{{-- Main Content --}}