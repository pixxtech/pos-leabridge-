<?php 

    use App\Models\Customer;

    use App\Models\User;

    use App\Models\Category;

    use App\Models\Product;

    use App\Models\Brand;

    use App\Models\StockDetails;

//    use Image;
?>



@extends('frontend.themes.'.$settings->active_theme.'.app')



{{-- Meta Details --}}

@section('title', 'Home')

@section('page-description', $settings->meta_description)

@section('page-keywords', $settings->meta_keywords)

@section('page-author', $settings->web_name)

{{-- Meta Details --}}

@section('header-class', 'mb-0')



{{-- Main Content --}}

@section('main-content')

    <div class="slider-area slider-area-3">

    <div class="slider-active owl-carousel">

        @foreach ($slides as $s)

        <div class="single-slide align-center-left animation-style-0{{mt_rand(1,2)}} bg" style="background-image:url('/storage/{{$s->slider_image}}')!important;">

            <div class="slider-progress"></div>

            <div class="slider-content">

                <h5>@php echo $s->slider_subheading @endphp</h5>

                <h2>@php echo $s->slider_heading @endphp</h2>

                <h3>@php echo $s->slider_tag @endphp</h3>

                <div class="default-btn slide-btn">

                    <a class="links" href="{{$s->slider_button_link}}">{{$s->slider_button}}</a>

                </div>

            </div>

        </div>    

        @endforeach

    </div>

</div>



<div class="slider-with-banner">

    <div class="container-fluid">

        <div class="row">

            <!-- Begin Li Banner Area -->

            <div class="col-md-6 text-center mt-30">

                <div class="li-banner banner-image">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/3_1.webp" alt="Sports Bikes">

                        <div class="banner-text text-center">

                            <h3>Sports Bikes</h3>

                            <button class="btn banner-btn">Shop Now</button>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <div class="col-md-6 text-center mt-30">

                <div class="li-banner banner-image">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/3_2.webp" alt="Electric Bikes">

                        <div class="banner-text text-center">

                            <h3>Electric Bikes</h3>

                            <button class="btn banner-btn">Shop Now</button>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Li Banner Area End Here -->

        </div>

        <div class="row">

            <div class="col-md-6 text-center mt-30">

                <div class="li-banner banner-image">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/3_3.webp" alt="Road Bikes">

                        <div class="banner-text text-center">

                            <h3>Road Bikes</h3>

                            <button class="btn banner-btn">Shop Now</button>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <div class="col-md-6 text-center mt-30">

                <div class="li-banner banner-image">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/3_4.webp" alt="Mountain Bikes">

                        <div class="banner-text text-center">

                            <h3>Mountain Bikes</h3>

                            <button class="btn banner-btn">Shop Now</button>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Li Banner Area End Here -->

        </div>

    </div>

</div>





<div class="li-static-banner pt-30 ">

    <div class="container-fluid">

        <div class="row">

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-30">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_4.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-30">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_1.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-3">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_2.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

        </div>

        <div class="row">

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-3">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_3.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-3">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_4.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

            <!-- Begin Single Banner Area -->

            <div class="col-lg-4 col-md-4 text-center">

                <div class="single-banner banner-image mb-3">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/1_5.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Shop Now</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <!-- Single Banner Area End Here -->

        </div>

    </div>

</div>





<div class="featured-pro-with-banner pt-30 mt-10">

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-3 text-center">

                <div class="single-banner featured-banner banner-image">

                    <a class="stretched-link" href="{{route('homepage')}}">

                        <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/featured-banner.webp" alt="">

                        <div class="hidden-text banner-text text-center">

                            <h3>Best Prices</h3>

                        </div>

                        <span class="out-border"></span>

                    </a>

                </div>

            </div>

            <div class="col-lg-9">

                <div class="featured-product  pt-xs-30">

                    <div class="li-section-title">

                        <h2>

                            <span>Featured Products</span>

                        </h2>

                    </div>

                    <div class="row">

                        <div class="featured-product-active owl-carousel">

                            @php

                                $product_1 = Product::get_featured_products('0', '2');

                            @endphp

                            @if ($product_1 != false)

                            <div class="featured-product-bundle">

                                @foreach ($product_1 as $pr)

                                    @php

                                        $brand = Brand::brand_details_by_id($pr['brand']);

                                    @endphp

                                <div class="featured-pro-wrapper mb-30 mb-sm-25">

                                    <div class="product-img">

                                        <a href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">

                                            <img style="width:150px;height:150px;max-width:100%;" loading="lazy" alt="{{$pr['product_name']}}" src="/storage/{{$pr['product_image']}}">

                                        </a>

                                    </div>

                                    <div class="featured-pro-content">

                                        <div class="product-review">

                                            <h5 class="manufacturer">

                                               



                                                <a href="{{route('front.brand', $brand['slug'])}}">{{$brand['brand_name']}}</a>

                                            </h5>

                                        </div>

                                        <div class="rating-box">

                                            <ul class="rating">

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                            </ul>

                                        </div>

                                        <h4><a class="featured-product-name" href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">{{$pr['product_name']}}</a></h4>

                                        <div class="featured-price-box">

                                            <span class="new-price new-price-2">{{$settings->currency.$pr['variations'][0]->sale_price}}</span>

                                            {{-- <span class="old-price">$77.22</span>

                                            <span class="discount-percentage">-7%</span> --}}

                                        </div>

                                        <div class="featured-product-action">

                                            <ul class="add-actions-link">

                                                @php 

                                                    $stock = StockDetails::check_warehouse_stock_by_product_id($pr['variations'][0]->variation_id);

                                                @endphp

                                                

                                                @if($stock == '0')

                                                    <li class="add-cart text-danger text-center">Out of Stock</li>

                                                @else

                                                    <li class="add-cart active"><a href="#" data_id='{{$pr['variations'][0]->variation_id}}'>Add to cart</a></li>

                                                @endif

                                            </ul>

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                                

                            </div>

                            @endif

                            

                            @php

                                $product_2 = Product::get_featured_products('2', '2');

                            @endphp

                            @if ($product_2 != false)

                            <div class="featured-product-bundle">

                                @foreach ($product_2 as $pr)

                                @php

                                    $brand = Brand::brand_details_by_id($pr['brand']);

                                @endphp

                                <div class="featured-pro-wrapper mb-30 mb-sm-25">

                                    <div class="product-img">

                                        <a href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">

                                            <img style="width:150px;height:150px;max-width:100%;" loading="lazy" alt="{{$pr['product_name']}}" src="/storage/{{$pr['product_image']}}">

                                        </a>

                                    </div>

                                    <div class="featured-pro-content">

                                        <div class="product-review">

                                            <h5 class="manufacturer">

                                                <a href="{{route('front.brand', $brand['slug'])}}">{{$brand['brand_name']}}</a>

                                            </h5>

                                        </div>

                                        <div class="rating-box">

                                            <ul class="rating">

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                            </ul>

                                        </div>

                                        <h4><a class="featured-product-name" href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">{{$pr['product_name']}}</a></h4>

                                        <div class="featured-price-box">

                                            <span class="new-price new-price-2">{{$settings->currency.$pr['variations'][0]->sale_price}}</span>

                                        </div>

                                        <div class="featured-product-action">

                                            <ul class="add-actions-link">

                                                @php 

                                                    $stock = StockDetails::check_warehouse_stock_by_product_id($pr['variations'][0]->variation_id);

                                                @endphp

                                                @if($stock == '0')

                                                    <li class="add-cart text-danger text-center">Out of Stock</li>

                                                @else

                                                    <li class="add-cart active"><a href="#" data_id='{{$pr['variations'][0]->variation_id}}'>Add to cart</a></li>

                                                @endif

                                            </ul>

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                                

                            </div>

                            @endif



                            @php

                                $product_3 = Product::get_featured_products('4', '2');

                            @endphp

                            @if ($product_3 != false)

                            <div class="featured-product-bundle">

                                @foreach ($product_3 as $pr)

                                @php

                                    $brand = Brand::brand_details_by_id($pr['brand']);

                                @endphp

                                <div class="featured-pro-wrapper mb-30 mb-sm-25">

                                    <div class="product-img">

                                        <a href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">

                                            <img loading="lazy" alt="{{$pr['product_name']}}" src="/storage/{{$pr['product_image']}}">

                                        </a>

                                    </div>

                                    <div class="featured-pro-content">

                                        <div class="product-review">

                                            <h5 class="manufacturer">

                                                



                                                <a href="{{route('front.brand', $brand['slug'])}}">{{$brand['brand_name']}}</a>

                                            </h5>

                                        </div>

                                        <div class="rating-box">

                                            <ul class="rating">

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                            </ul>

                                        </div>

                                        <h4><a class="featured-product-name" href="{{route('front.product', [$brand->slug, $pr['product_slug']])}}">{{$pr['product_name']}}</a></h4>

                                        <div class="featured-price-box">

                                            <span class="new-price new-price-2">{{$settings->currency.$pr['variations'][0]->sale_price}}</span>

                                            {{-- <span class="old-price">$77.22</span>

                                            <span class="discount-percentage">-7%</span> --}}

                                        </div>

                                        <div class="featured-product-action">

                                            <ul class="add-actions-link">

                                                @php 

                                                    $stock = StockDetails::check_warehouse_stock_by_product_id($pr['variations'][0]->variation_id);

                                                @endphp

                                                @if($stock == '0')

                                                    <li class="add-cart text-danger text-center">Out of Stock</li>

                                                @else

                                                    <li class="add-cart active"><a href="#" data_id='{{$pr['variations'][0]->variation_id}}'>Add to cart</a></li>

                                                @endif

                                                

                                            </ul>

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                                

                            </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <!-- Featured Product Area End Here -->

        </div>

    </div>

</div>









<section class="product-area li-laptop-product pt-0 pb-20">

    <div class="container-fluid">

        <div class="row">

            <!-- Begin Li's Section Area -->

            <div class="col-lg-12">

                <div class="row">

                    <div class="product-active owl-carousel">

                        <div class="col-lg-12">

                            <div class="single-banner banner-image">

                                <a class="stretched-link" href="{{route('homepage')}}">

                                    <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/2_1.webp" alt="">

                                    <div class="banner-text text-center">

                                        <h3>Bike Accessories</h3>

                                        <button class="btn banner-btn">Shop Now</button>

                                    </div>

                                    <span class="out-border"></span>

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-12">

                            <div class="single-banner banner-image">

                                <a class="stretched-link" href="{{route('homepage')}}">

                                    <img loading="lazy" src="/assets/frontend/themes/{{$settings->active_theme}}/images/banner/2_2.webp" alt="">

                                    <div class="banner-text text-center">

                                        <h3>Bike Services</h3>

                                        <button class="btn banner-btn">Shop Now</button>

                                    </div>

                                    <span class="out-border"></span>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Li's Section Area End Here -->

        </div>

    </div>

</section>





@endsection

{{-- Main Content --}}
@section('extra-scripts')

@endsection