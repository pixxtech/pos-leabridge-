@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Services')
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
                <li class="active">Services</li>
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
            <div class="col-lg-12">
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
                            <span>Showing Services</span>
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

                <div class="shop-products-wrapper">
                    <div class="tab-content">
                        <div id="grid-view" class="tab-pane fade active show" role="tabpanel">
                            <div class="product-area shop-product-area">
                                <div class="row">
                                    @if ($services->count() > 0)
                                        @foreach ($services as $service)
                                        <div class="col-lg-2 col-md-3 col-sm-4 mt-40 product" data-name="{{$service->service_name}}" data-price="{{$service->service_price}}">
                                            <div class="single-product-wrap">
                                                <div class="product-image">
                                                    <a href="{{route('front.service', $service->slug)}}">
                                                        @if(!empty($service->service_image))
                                                            <img src="/storage/{{$service->service_image}}" alt="{{$service->service_name}}">
                                                        @else
                                                            <img src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/product/large-size/1.jpg')}}" alt="">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="product_desc">
                                                    <div class="product_desc_info">
                                                        <div class="product-review">
                                                            <h5 class="manufacturer">
                                                                    <a href="#">{{$settings->web_name}}</a>    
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
                                                        <h4><a class="product_name" href="{{route('front.service', $service->slug)}}">{{$service->service_name}}</a></h4>
                                                        <div class="price-box">
                                                            <span class="new-price">{{$settings->currency.$service->service_price}}</span>
                                                        </div>
                                                    </div>
                                                    <div class="add-actions">
                                                        <ul class="add-actions-link">
                                                            <li class="btn service-btn"><a href="{{route('front.service', $service->slug)}}">Read More</a></li>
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
                       
                        {{ $services->links('frontend.themes.'.$settings->active_theme.'.layout-parts.pagination') }}  

                    </div>
                </div>
                <!-- shop-products-wrapper end -->
            </div>
        </div>
    </div>
</div>

@endsection
{{-- Main Content --}}