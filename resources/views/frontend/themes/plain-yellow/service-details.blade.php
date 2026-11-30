@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', $service->service_name)
@section('page-description', $service->meta_description)
@section('page-keywords', $service->meta_keywords.",".$service->service_name)
@section('page-author', $settings->web_name)
@section('page-author', $service->meta_title)
{{-- Meta Details --}}
@section('header-class', 'mb-0')


@section('breadcrumbs')
<div class="breadcrumb-area">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <ul>
                <li class="archive_type"><a href="#">Services</a></li>
                <li class="active">{{$service->service_name}}</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')

<div class="content-wraper">
    <div class="container-fluid">
        <div class="row single-product-area mt-30">
            <div class="col-lg-5 col-md-6">
               <!-- Product Details Left -->
                <div class="product-details-left">
                    <div class="product-details-images slider-navigation-1">
                        <div class="lg-image">
                            <a class="popup-img venobox vbox-item" href="/storage/{{$service->service_image}}" data-gall="myGallery">
                                <img src="/storage/{{$service->service_image}}" alt="{{$service->service_name}}">
                            </a>
                        </div>
                    </div>
                </div>
                <!--// Product Details Left -->
            </div>

            <div class="col-lg-7 col-md-6">
                <div class="product-details-view-content pt-20">
                    <div class="product-info">
                        <h2>{{$service->service_name}}</h2>
                        {{-- <span class="product-details-ref">
                            @foreach ( $data['categories'] as $c )
                                <span class="badge badge-light pt-1 pb-1 pl-1 pr-1 mr-2"><a href="{{route('front.category', $c->slug)}}">{{$c->category_name}}</a></span>
                            @endforeach
                        </span> --}}
                        <div class="rating-box pt-20">
                            <ul class="rating rating-with-review-item">
                                <li><i class="fa fa-star-o"></i></li>
                                <li><i class="fa fa-star-o"></i></li>
                                <li><i class="fa fa-star-o"></i></li>
                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                <li class="no-star"><i class="fa fa-star-o"></i></li>
                                {{-- <li class="review-item"><a href="#">Read Review</a></li>
                                <li class="review-item"><a href="#">Write Review</a></li> --}}
                            </ul>
                        </div>
                        <div class="price-box pt-20">
                            <span class="new-price new-price-2">{{$settings->currency.$service->service_price}}</span>
                        </div>
                        <div class="product-desc">
                            <p>
                                <span>{{$service->meta_description}}
                                </span>
                            </p>
                        </div>
                        <div class="product-additional-info pt-25">
                            {{-- <a class="wishlist-btn" href="wishlist.html"><i class="fa fa-heart-o"></i>Add to wishlist</a> --}}
                            <div class="product-social-sharing pt-25">
                                <ul>
                                    <li class="facebook"><a target='_blank' href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}"><i class="fa fa-facebook"></i>Facebook</a></li>
                                    <li class="twitter"><a target='_blank' href="https://twitter.com/intent/tweet?url={{url()->current()}}&text={{$service->service_name}}"><i class="fa fa-twitter"></i>Twitter</a></li>
                                    {{-- <li class="instagram"><a target='_blank' href="#"><i class="fa fa-instagram"></i>Instagram</a></li> --}}
                                    <li class="google-plus"><a target='_blank' href="https://pinterest.com/pin/create/button/?url={{url()->current()}}&media=&description={{$service->service_name}}"><i class="fa fa-pinterest"></i>Pinterest</a></li>
                                    <li class="bg-dark"><a target='_blank' href="mailto:info@example.com?&subject=&cc=&bcc=&body={{url()->current()}}%0A{{$service->service_name}}"><i class="fa fa-envelope"></i>Email</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="block-reassurance">
                            <ul>
                                <li>
                                    <div class="reassurance-item">
                                        <div class="reassurance-icon">
                                            <i class="fa fa-check-square-o"></i>
                                        </div>
                                        <p>Security policy</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="reassurance-item">
                                        <div class="reassurance-icon">
                                            <i class="fa fa-truck"></i>
                                        </div>
                                        <p>Delivery policy</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="reassurance-item">
                                        <div class="reassurance-icon">
                                            <i class="fa fa-exchange"></i>
                                        </div>
                                        <p> Return policy</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
<!-- content-wraper end -->
<!-- Begin Product Area -->
<div class="product-area pt-35">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="li-product-tab">
                    <ul class="nav li-product-menu">
                       <li><a class="active" data-toggle="tab" href="#description"><span>Description</span></a></li>
                    </ul>               
                </div>
                <!-- Begin Li's Tab Menu Content Area -->
            </div>
        </div>
        <div class="tab-content">
            <div id="description" class="tab-pane active show" role="tabpanel">
                <div class="product-description">
                    @php
                        echo $service->service_description;
                    @endphp                   
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Area End Here -->

@endsection
{{-- Main Content --}}

