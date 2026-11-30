@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'About Us')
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
                <li><a href="{{route('homepage')}}">Home</a></li>
                <li class="active">About Us</li>
            </ul>
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}
@section('main-content')
<div class="about-us-wrapper pt-60 pb-40">
    <div class="container-fluid">
        <div class="row">
            <!-- About Text Start -->
            <div class="col-lg-8 col-md-7 col-sm-6 order-last order-lg-first">
                <div class="about-text-wrap">
                    <h2><span>We Provide Best!</span>Who we are?</h2>
                    <p>An award winning independent cycle retailer in Bermondsey London. We carry onsite same day repair and services works. We carry carefully selected cycles, electric cycles, bicycle accessories and parts from top brands. We are a bike exchange place where you can sell your bike to us for top dollars or part exchange with a new one. Southwark cycles combine experience of more than 50 years among our staff who have an extensive background in bicycle industry at various levels. We sell brand new as well as secondhand bicycles.
                        Let’s cycle by recycling.</p>
                </div>
            </div>
            <!-- About Text End -->
            <!-- About Image Start -->
            <div class="col-lg-4 col-md-5 col-sm-6">
                <div class="about-image-wrap">
                    <img class="img-full" src="/assets/frontend/themes/{{$settings->active_theme}}/images/product/large-size/13.jpg" alt="About Us" />
                </div>
            </div>
            <!-- About Image End -->
        </div>
    </div>
</div>
<!-- about wrapper end -->
<!-- Begin Counterup Area -->
<div class="counterup-area">
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            <div class="col-lg-3 col-md-6">
                <!-- Begin Limupa Counter Area -->
                <div class="limupa-counter white-smoke-bg">
                    <div class="container">
                        <div class="counter-img">
                            <img src="/assets/frontend/themes/{{$settings->active_theme}}/images/about-us/icon/1.png" alt="">
                        </div>
                        <div class="counter-info">
                            <div class="counter-number">
                                <h3 class="counter">2169</h3>
                            </div>
                            <div class="counter-text">
                                <span>HAPPY CUSTOMERS</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- limupa Counter Area End Here -->
            </div>
            <div class="col-lg-3 col-md-6">
                <!-- Begin limupa Counter Area -->
                <div class="limupa-counter gray-bg">
                    <div class="counter-img">
                        <img src="/assets/frontend/themes/{{$settings->active_theme}}/images/about-us/icon/2.png" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-number">
                            <h3 class="counter">869</h3>
                        </div>
                        <div class="counter-text">
                            <span>AWARDS WINNED</span>
                        </div>
                    </div>
                </div>
                <!-- limupa Counter Area End Here -->
            </div>
            <div class="col-lg-3 col-md-6">
                <!-- Begin limupa Counter Area -->
                <div class="limupa-counter white-smoke-bg">
                    <div class="counter-img">
                        <img src="/assets/frontend/themes/{{$settings->active_theme}}/images/about-us/icon/3.png" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-number">
                            <h3 class="counter">689</h3>
                        </div>
                        <div class="counter-text">
                            <span>HOURS WORKED</span>
                        </div>
                    </div>
                </div>
                <!-- limupa Counter Area End Here -->
            </div>
            <div class="col-lg-3 col-md-6">
                <!-- Begin limupa Counter Area -->
                <div class="limupa-counter gray-bg">
                    <div class="counter-img">
                        <img src="/assets/frontend/themes/{{$settings->active_theme}}/images/about-us/icon/4.png" alt="">
                    </div>
                    <div class="counter-info">
                        <div class="counter-number">
                            <h3 class="counter">2169</h3>
                        </div>
                        <div class="counter-text">
                            <span>COMPLETE PROJECTS</span>
                        </div>
                    </div>
                </div>
                <!-- limupa Counter Area End Here -->
            </div>
        </div>
    </div>
</div>

@endsection
{{-- Main Content --}}
