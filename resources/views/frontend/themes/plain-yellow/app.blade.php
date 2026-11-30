@include('frontend.themes.'.$settings->active_theme.'.layout-parts.preloader')
<?php 
    use App\Models\Customer;

    use App\Models\User;

    use App\Models\Category;

    use App\Models\Brand;

    use App\Models\Product;

    use App\Models\Pages;

    use App\Models\WarehouseTimings;
    use App\Models\Settings;


?>

<!DOCTYPE html>

<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    



<head>

        <meta charset="utf-8">

        <meta http-equiv="x-ua-compatible" content="ie=edge">

        

        <!-- Meta Data -->        
        <meta http-equiv="Cache-control" content="public">
        <meta name="description" content="@yield('page-description')">

        <meta name="keywords" content="@yield('page-keywords')">

        <meta name="author" content="@yield('page-author')">

        <meta name="title" content="@yield('page-title') | {{$settings->web_name}}">

        <!-- Meta Data -->        

        <meta name="theme-color" content="#fed700">

        <title>@yield('title') | {{$settings->web_name}}</title>

        <meta name="description" content="">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="google-site-verification" content="{{$settings->google_verification}}" />

        <!-- Favicon -->

        @if(!empty($settings->favicon))

        <link rel="shortcut icon" type="image/x-icon" href="/storage/{{$settings->favicon}}">

        @else

        <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/favicon.png')}}">

        @endif

        <link href="/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <!-- Material Design Iconic Font-V2.2.0 -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/material-design-iconic-font.min.css')}}">

        <!-- Font Awesome -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/toastr.min.css')}}">



        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/font-awesome.min.css')}}">

        

        <!-- Font Awesome Stars-->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/fontawesome-stars.css')}}">

        <!-- Meanmenu CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/meanmenu.css')}}">

        <!-- owl carousel CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/owl.carousel.min.css')}}">

        <!-- Slick Carousel CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/slick.css')}}">

        <!-- Animate CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/animate.css')}}">

        <!-- Jquery-ui CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/jquery-ui.min.css')}}">

        <!-- Venobox CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/venobox.css')}}">

        <!-- Nice Select CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/nice-select.css')}}">

        <!-- Magnific Popup CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/magnific-popup.css')}}">

        <!-- Bootstrap V4.1.3 Fremwork CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/bootstrap.min.css')}}">

        <!-- Helper CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/helper.css')}}">

        <!-- Main Style CSS -->
        {{-- <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-new.css')}}"> --}}
        {{-- <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-css.css')}}">
        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-css-print.css')}}" media='print'>
        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-css-min-768.css')}}" media='(min-width:768px)'>
        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-css-min-992.css')}}" media='(min-width:992px)'>
        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/all-css-min-1200.css')}}" media='(min-width:1200px)'> --}}

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/style.css')}}">
        
        <!-- Responsive CSS -->

        <link rel="stylesheet" href="{{asset('assets/frontend/themes/'.$settings->active_theme.'/css/responsive.css')}}">

        <!-- Modernizr js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/vendor/modernizr-2.8.3.min.js')}}"></script>

    </head>

    <body>



        <div class="body-wrapper scrollbar-rail">

        <header>

            <!-- Begin Header Top Area -->

            <div class="header-top">

                <div class="container-fluid">

                    <div class="row">

                        <!-- Begin Header Top Left Area -->

                        <div class="col-lg-6 col-md-6">

                            <div class="header-top-left">
                                <div class="phone-wrap">
                                    <strong>Tel: &ensp;</strong><span>{{$settings->admin_phone}}</span>&ensp;&ensp;
                                    <strong>Address: &ensp;</strong><span>{{$settings->web_address}}</span>
                                </div>
                                
                            </div>

                        </div>

                        

                        <div class="col-lg-6 col-md-6">

                            <div class="header-top-right">

                                <ul class="ht-menu">

                                    @if (Customer::is_login())

                                    <li>

                                        <div class="ht-setting-trigger"><span>My Account</span></div>

                                        <div class="setting ht-setting">

                                            <ul class="ht-setting-list">

                                                <li><a href="{{route('front.profile')}}">Profile</a></li>

                                                <li><a href="{{route('front.cart')}}">Cart</a></li>

                                                <li><a href="#">Checkout</a></li>

                                                <li><a href="{{route('front.logout')}}">Logout</a></li>

                                            </ul>

                                        </div>

                                    </li>

                                    @else

                                    <li>

                                        <div class=''><span><a href="{{route('front.register')}}">Register</a></span></div>    

                                    </li>

                                    <li>

                                        <div class=''><span><a href="{{route('front.login')}}">Sign In</a></span></div>

                                    </li>

                                    @endif

                                </ul>

                            </div>

                        </div>

                        <!-- Header Top Right Area End Here -->

                    </div>

                </div>

            </div>

            <!-- Header Top Area End Here -->

            <!-- Begin Header Middle Area -->

            <div class="header-middle pl-sm-0 pr-sm-0 pl-xs-0 pr-xs-0">

                <div class="container-fluid">

                    <div class="row">

                        <!-- Begin Header Logo Area -->

                        <div class="col-lg-3">

                            <div class="logo pb-sm-30 pb-xs-30">

                                <a href="{{route('homepage')}}">

                                    @if (!empty($settings->frontend_logo))

                                    <img loading="lazy" src="/storage/{{$settings->frontend_logo}}" alt="">    

                                    @else

                                    <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/menu/logo/1.jpg')}}" alt="">

                                    @endif

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-9">

                            <!-- Begin Header Middle Searchbox Area -->

                            <form action="{{route('front.search')}}" class="hm-searchbox" method="GET">

                                <select class="nice-select select-search-category" name="category">

                                    <option value="0">All</option>
                                    @php
                                        $parent_cat = Category::get_front_parent_categories()
                                    @endphp
                                    @if ($parent_cat)
                                        
                                    @foreach ($parent_cat as $pc )

                                        <option value="{{$pc->category_id}}">{{$pc->category_name}}</option>

                                        @if (Category::get_front_child_count($pc->category_id) > 0)
                                            @php
                                                $child_cat = Category::get_front_child_categories($pc->category_id)    
                                            @endphp
                                            @if ($child_cat)
                                                @foreach ($child_cat as $cc )

                                                <option value="{{$cc->category_id}}">- {{$cc->category_name}}</option>

                                                @endforeach 
                                            @endif

                                        @endif

                                    @endforeach
                                    @endif
                                </select>

                                <input type="text" name="term" placeholder="Search your favourite Product ...">

                                <button class="li-btn" type="submit"><i class="fa fa-search"></i></button>

                            </form>

                            <!-- Header Middle Searchbox Area End Here -->

                            <!-- Begin Header Middle Right Area -->

                            <div class="header-middle-right">

                                <ul class="hm-menu">

                                    <!-- Begin Header Middle Wishlist Area -->

                                    <li class="hm-wishlist">

                                        <a href="#">

                                            <span class="cart-item-count wishlist-item-count">0</span>

                                            <i class="fa fa-heart-o"></i>

                                        </a>

                                    </li>
                                    @if(!empty(Session::get('product_cart')))

                                    <?php

                                        $cart_products = explode(',', Session::get('product_cart'));

                                        $product_quantity  = array_count_values($cart_products);

                                        foreach ($cart_products as $cp) {

                                            if (!empty($cp)){

                                                if(empty($p_data[$cp])){

                                                    $data = Product::get_product_details_by_variation_id($cp);

                                                    if($data != false){

                                                        $p_data[$cp] = $data;

                                                    }

                                                }

                                            }

                                        }

                                        $total_items = 0;

                                        $total_amount = 0;

                                        foreach ($p_data as $k => $p) {

                                            for ($i=0; $i < $product_quantity[$k]; $i++) { 

                                                $total_items++;

                                                $total_amount += $p->sale_price;

                                            }

                                        }

                                        ?>

                                        <li class="hm-minicart">

                                            <div class="hm-minicart-trigger">

                                                <span class="item-icon"></span>

                                                <span class="item-text">{{$settings->currency}} <span class="mini-cart-amount">{{$total_amount}}</span>

                                                    <span class="cart-item-count cart-items">{{$total_items}}</span>

                                                </span>

                                            </div>

                                            <div class="minicart">

                                            

                                                <ul class="minicart-product-list">

                                                    <?php

                                                        foreach ($p_data as $k => $p) {
                                                            
                                                            $brand_details = Brand::brand_details_by_id($p->brand);

                                                        ?>

                                                        <li class="product product-{{$p->variation_id}}" >

                                                            <a href="#" class="minicart-product-image">
                                                                
                                                                @if(empty($p->product_image) || $p->product_image == 'product/no-image.jpg')
                                                                    <img loading="lazy" src="/storage/product/thumb-.webp" alt="cart products">
                                                                @else
                                                                    <img loading="lazy" src="/storage/product/thumb-{{$p->product_slug}}.webp" alt="cart products">
                                                                @endif

                                                            </a>

                                                            <div class="minicart-product-details">

                                                                <h6><a href="#">{{$p->product_name}}</a></h6>

                                                                <span>{{$settings->currency}}<span class="price">{{$p->sale_price}}</span> x <span class="quantity">{{$product_quantity[$k]}}</span></span>

                                                            </div>

                                                            <button class="close" data_id='{{$p->variation_id}}'>

                                                                <i class="fa fa-close"></i>

                                                            </button>

                                                        </li>

                                                    <?php 

                                                        }

                                                    ?>

                                                </ul>

                                                

                                                <p class="minicart-total">SUBTOTAL: <span>{{$settings->currency}} <span class="mini-cart-amount">{{$total_amount}}</span></span></p>

                                                <div class="minicart-button">

                                                    <a href="{{route('front.cart')}}" class="li-button li-button-dark li-button-fullwidth li-button-sm">

                                                        <span>View Full Cart</span>

                                                    </a>

                                                    <a href="{{route('front.cart')}}" class="li-button li-button-fullwidth li-button-sm">

                                                        <span>Checkout</span>

                                                    </a>

                                                </div>

                                            </div>

                                        </li>

                                        @else

                                            <li class="hm-minicart">

                                                <div class="hm-minicart-trigger">

                                                    <span class="item-icon"></span>

                                                    <span class="item-text">{{$settings->currency}} <span class="mini-cart-amount">0.00</span>

                                                        <span class="cart-item-count cart-items">0</span>

                                                    </span>

                                                </div>

                                                <div class="minicart">

                                                    <ul class="minicart-product-list empty">

                                                        <li>

                                                            <div class="alert alert-warning">

                                                                No Product Added in the cart

                                                            </div>

                                                        </li>

                                                    </ul>

                                                    <p class="minicart-total">SUBTOTAL: <span>{{$settings->currency}} <span class="mini-cart-amount">0.00</span></span></p>

                                                    <div class="minicart-button">

                                                        <a href="{{route('front.cart')}}" class="li-button li-button-dark li-button-fullwidth li-button-sm">

                                                            <span>View Full Cart</span>

                                                        </a>

                                                        <a href="{{route('front.cart')}}" class="li-button li-button-fullwidth li-button-sm">

                                                            <span>Checkout</span>

                                                        </a>

                                                    </div>

                                                </div>

                                            </li>



                                            

                                        @endif



                                    

                                </ul>

                            </div>

                            <!-- Header Middle Right Area End Here -->

                        </div>

                        <!-- Header Middle Right Area End Here -->

                    </div>

                </div>

            </div>

            <!-- Header Middle Area End Here -->

            <!-- Begin Header Bottom Area -->

            <div class="header-bottom header-sticky stick d-none d-lg-block d-xl-block @yield('header-class')">

                <div class="container-fluid">

                    <div class="row">

                        <div class="col-lg-12">

                            <!-- Begin Header Bottom Menu Area -->

                            <div class="hb-menu hb-menu-2">

                                <nav>

                                    <ul>

                                        <li><a href="{{route('homepage')}}">Home</a></li>

                                        <li class="megamenu-holder has-child"><a href="javascript:void(0)">Brands</a>

                                            <ul class="megamenu hb-megamenu">

                                                <li><a href="#">All Brands</a>

                                                    <ul>

                                                        @php 

                                                            $brands = Brand::all_front_brands();

                                                        @endphp

                                                        @if (!empty($brands))

                                                            @foreach ($brands as $brand)

                                                                <li><a href="{{route('front.brand', $brand->slug)}}">{{$brand->brand_name}}</a></li>        

                                                            @endforeach    



                                                        @endif

                                                    </ul>

                                                </li>

                                            </ul>

                                        </li>

                                        <li class="megamenu-holder has-child"><a href="{{route('front.shop')}}">Shop</a>

                                            <ul class="megamenu hb-megamenu">

                                                <li><a href="#">Menu 1</a>

                                                    <ul>

                                                        <li><a href="#">Item 1</a></li>

                                                        <li><a href="#">Item 2</a></li>

                                                        <li><a href="#">Item 3</a></li>

                                                        <li><a href="#">Item 4</a></li>

                                                        <li><a href="#">Item 5</a></li>

                                                        <li><a href="#">Item 6</a></li>

                                                        <li><a href="#">Item 7</a></li>

                                                    </ul>

                                                </li>

                                                <li><a href="#">Menu 2</a>

                                                    <ul>

                                                        <li><a href="#">Item 1</a></li>

                                                        <li><a href="#">Item 2</a></li>

                                                        <li><a href="#">Item 3</a></li>

                                                        <li><a href="#">Item 4</a></li>

                                                        <li><a href="#">Item 5</a></li>

                                                        <li><a href="#">Item 6</a></li>

                                                        <li><a href="#">Item 7</a></li>

                                                    </ul>

                                                </li>

                                                <li><a href="#">Menu 3</a>

                                                    <ul>

                                                        <li><a href="#">Item 1</a></li>

                                                        <li><a href="#">Item 2</a></li>

                                                        <li><a href="#">Item 3</a></li>

                                                        <li><a href="#">Item 4</a></li>

                                                        <li><a href="#">Item 5</a></li>

                                                        <li><a href="#">Item 6</a></li>

                                                        <li><a href="#">Item 7</a></li>

                                                    </ul>

                                                </li>

                                                <li><a href="#">Menu 4</a>

                                                    <ul>

                                                        <li><a href="#">Item 1</a></li>

                                                        <li><a href="#">Item 2</a></li>

                                                        <li><a href="#">Item 3</a></li>

                                                        <li><a href="#">Item 4</a></li>

                                                        <li><a href="#">Item 5</a></li>

                                                        <li><a href="#">Item 6</a></li>

                                                        <li><a href="#">Item 7</a></li>

                                                    </ul>

                                                </li>

                                            </ul>

                                        </li>

                        
                                        <li class='megamenu-holder has-child'><a href="#">Services</a>
                                            <ul class="megamenu hb-megamenu">
                                                <li><a href="{{route('front.services')}}">Our Services</a></li>
                                                <li><a href="{{route('front.book.service')}}">Book A Service</a></li>
                                            </ul>
                                        </li>

                                        <li><a href="{{route('front.blog')}}">Blog</a></li>

                                        <li><a href="{{route('front.contact')}}">Contact Us</a></li>
                                        <li><a href="{{route('front.aboutus')}}">About Us</a></li>

                                        @php 
                                            $main_menu_pages = Pages::web_all_main_pages();
                                        @endphp

                                        @if(!empty($main_menu_pages))
                                            @foreach ($main_menu_pages as $mp)
                                                <li><a href="{{route('front.page', $mp['slug'])}}">{{$mp['title']}}</a></li>
                                            @endforeach

                                        @endif

                                        @if(User::is_login())

                                        <li><a href="{{route('admin.panel')}}">Admin Panel</a></li>    

                                        @endif

                                        

                                        

                                        <li class="hb-info f-right p-0 d-sm-none d-lg-block">

                                            

                                        </li>

                                    </ul>

                                </nav>

                            </div>

                            <!-- Header Bottom Menu Area End Here -->

                        </div>

                    </div>

                </div>

            </div>

            <!-- Header Bottom Area End Here -->

            <!-- Begin Mobile Menu Area -->

            <div class="mobile-menu-area d-lg-none d-xl-none col-12">

                <div class="container"> 

                    <div class="row">

                        <div class="mobile-menu">

                        </div>

                    </div>

                </div>

            </div>

            <!-- Mobile Menu Area End Here -->

        </header>

        @yield('breadcrumbs')

        <div class="conatiner">

            @if($errors->any())   

            <div class="alert alert-danger mt-3">

                @foreach ( $errors->all() as $i )

                    <li> {{$i}}</li>

                @endforeach    

            </div>

            @endif

            @if(session()->has('error'))   

            <div class="alert alert-danger mt-3">

                {{session('error')}}

            </div>

            @endif

            @if(session()->has('success'))   

            <div class="alert alert-success mt-3">

                {{session('success')}}

            </div>

            @endif

        </div>

        @yield('main-content')

        

        



        <div class="footer">

            <!-- Begin Footer Static Top Area -->

            <div class="footer-static-top">

                <div class="container-fluid">

                    <!-- Begin Footer Shipping Area -->

                    <div class="footer-shipping pt-60 pb-55 pb-xs-25">

                        <div class="row">

                            <!-- Begin Li's Shipping Inner Box Area -->

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">

                                <div class="li-shipping-inner-box">

                                    <div class="shipping-icon">

                                        <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/shipping-icon/1.png')}}" alt="Shipping Icon">

                                    </div>

                                    <div class="shipping-text">

                                        <h2>Free Delivery</h2>

                                        <p>And free returns. See checkout for delivery dates.</p>

                                    </div>

                                </div>

                            </div>

                            <!-- Li's Shipping Inner Box Area End Here -->

                            <!-- Begin Li's Shipping Inner Box Area -->

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">

                                <div class="li-shipping-inner-box">

                                    <div class="shipping-icon">

                                        <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/shipping-icon/2.png')}}" alt="Shipping Icon">

                                    </div>

                                    <div class="shipping-text">

                                        <h2>Safe Payment</h2>

                                        <p>Pay with the world's most popular and secure payment methods.</p>

                                    </div>

                                </div>

                            </div>

                            <!-- Li's Shipping Inner Box Area End Here -->

                            <!-- Begin Li's Shipping Inner Box Area -->

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">

                                <div class="li-shipping-inner-box">

                                    <div class="shipping-icon">

                                        <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/shipping-icon/3.png')}}" alt="Shipping Icon">

                                    </div>

                                    <div class="shipping-text">

                                        <h2>Shop with Confidence</h2>

                                        <p>Our Buyer Protection covers your purchasefrom click to delivery.</p>

                                    </div>

                                </div>

                            </div>

                            <!-- Li's Shipping Inner Box Area End Here -->

                            <!-- Begin Li's Shipping Inner Box Area -->

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">

                                <div class="li-shipping-inner-box">

                                    <div class="shipping-icon">

                                        <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/shipping-icon/4.png')}}" alt="Shipping Icon">

                                    </div>

                                    <div class="shipping-text">

                                        <h2>24/7 Help Center</h2>

                                        <p>Have a question? Call a Specialist or chat online.</p>

                                    </div>

                                </div>

                            </div>

                            <!-- Li's Shipping Inner Box Area End Here -->

                        </div>

                    </div>

                    <!-- Footer Shipping Area End Here -->

                </div>

            </div>

            <!-- Footer Static Top Area End Here -->

            <!-- Begin Footer Static Middle Area -->

            <div class="footer-static-middle">

                <div class="container-fluid">

                    <div class="footer-logo-wrap pt-50 pb-35">

                        <div class="row">

                            <!-- Begin Footer Logo Area -->

                            <div class="col-lg-3 col-md-3 col-sm-6">

                                <div class="footer-logo">

                                    @if (!empty($settings->frontend_logo))

                                    <img loading="lazy" src="/storage/{{$settings->frontend_logo}}" alt="">    

                                    @else

                                    <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/menu/logo/1.jpg')}}" alt="">

                                    @endif

                                    <p class="info">

                                        {{$settings->meta_description}}

                                    </p>

                                </div>

                                <ul class="des">

                                    <li>

                                        <span>Address: </span>

                                        {{$settings->web_address}}

                                    </li>

                                    <li>

                                        <span>Phone: </span>

                                        <a href="#">{{$settings->admin_phone}}</a>

                                    </li>

                                    <li>

                                        <span>Email: </span>

                                        <a href="mailto://{{$settings->admin_mail}}">{{$settings->admin_mail}}</a>

                                    </li>

                                </ul>

                            </div>

                            <!-- Footer Logo Area End Here -->

                            <!-- Begin Footer Block Area -->

                            <div class="col-lg-3 col-md-3 col-sm-6">

                                <div class="footer-block">

                                    @php
                                        $timings = WarehouseTimings::where('warehouse_id', Settings::active_warehouse())->first();
                                    @endphp
                                    <h3 class="footer-block-title">We Open at</h3>
                                    <table class="table-hover">
                                        <colgroup>
                                            <col colspan='2'>
                                        </colgroup>
                                        <tbody>
                                            <tr>
                                                <th style="padding:7px 30px 7px 0">Monday – Friday</th>
                                                <td style="padding:7px 30px 7px 0">{{date('h:i A', strtotime($timings->mon_opening)) .' — '. date('h:i A', strtotime($timings->mon_closing))}}</td>
                                            </tr>
                                            <tr>
                                                <th style="padding:7px 30px 7px 0">Saturday</th>
                                                <td style="padding:7px 30px 7px 0">{{date('h:i A', strtotime($timings->sat_opening)) .' — '. date('h:i A', strtotime($timings->sat_closing))}}</td>
                                            </tr>
                                            <tr>
                                                <th style="padding:7px 30px 7px 0">Sunday</th>
                                                <td style="padding:7px 30px 7px 0">{{date('h:i A', strtotime($timings->sun_opening)) .' — '. date('h:i A', strtotime($timings->sun_closing))}}</td>
                                            </tr>
                                            <tr>
                                                <th style="padding:7px 30px 7px 0">Bank Holiday</th>
                                                <td style="padding:7px 30px 7px 0">10:00 AM — 5:00 PM</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <!-- Footer Block Area End Here -->

                            <!-- Begin Footer Block Area -->

                            <div class="col-lg-3 col-md-3 col-sm-6">

                                <div class="footer-block">

                                    <h3 class="footer-block-title">Our company</h3>

                                    <ul>

                                        <li><a href="#">Delivery</a></li>

                                        <li><a href="#">Legal Notice</a></li>

                                        <li><a href="#">About us</a></li>

                                        <li><a href="#">Contact us</a></li>
                                        


                                    </ul>

                                </div>

                            </div>

                            <!-- Footer Block Area End Here -->

                            <!-- Begin Footer Block Area -->

                            <div class="col-lg-3 col-md-3">

                                <div class="footer-block">

                                    <h3 class="footer-block-title">Follow Us</h3>

                                    <ul class="social-link">

                                        @if(!empty($settings->twitter_link))

                                        <li class="twitter">

                                            <a href="{{$settings->twitter_link}}" data-toggle="tooltip" target="_blank" title="Twitter" rel="noreferrer">

                                                <i class="fa fa-twitter"></i>

                                            </a>

                                        </li>

                                        @endif

                                        <li class="rss">

                                            <a href="https://rss.com/" data-toggle="tooltip" target="_blank" title="RSS" rel="noreferrer">

                                                <i class="fa fa-rss"></i>

                                            </a>

                                        </li>

                                        @if(!empty($settings->facebook_link))

                                        <li class="facebook">

                                            <a href="{{$settings->facebook_link}}" data-toggle="tooltip" target="_blank" title="Facebook" rel="noreferrer">

                                                <i class="fa fa-facebook"></i>

                                            </a>

                                        </li>

                                        @endif

                                        @if(!empty($settings->youtube_link))

                                        <li class="youtube">

                                            <a href="{{$settings->youtube_link}}" data-toggle="tooltip" target="_blank" title="Youtube" rel="noreferrer">

                                                <i class="fa fa-youtube"></i>

                                            </a>

                                        </li>

                                        @endif

                                        @if(!empty($settings->instagram_link))

                                        <li class="instagram">

                                            <a href="{{$settings->instagram_link}}" data-toggle="tooltip" target="_blank" title="Instagram" rel="noreferrer">

                                                <i class="fa fa-instagram"></i>

                                            </a>

                                        </li>

                                        @endif

                                        @if(!empty($settings->tiktok_link))

                                        <li class="tiktok">

                                            <a href="{{$settings->tiktok_link}}" data-toggle="tooltip" target="_blank" title="TikTok" rel="noreferrer">

                                                <img loading="lazy" src="https://api.iconify.design/simple-icons/tiktok.svg" style="filter: invert(100%);"/>

                                            </a>

                                        </li>

                                        @endif

                                    </ul>

                                </div>

                                <!-- Begin Footer Newsletter Area -->

                                <div class="footer-newsletter">

                                    <h4>Sign up to newsletter</h4>

                                    <form action="#" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="footer-subscribe-form validate" target="_blank" novalidate>

                                       <div id="mc_embed_signup_scroll">

                                          <div id="mc-form" class="mc-form subscribe-form form-group" >

                                            <input id="mc-email" type="email" autocomplete="off" placeholder="Enter your email" />

                                            <button  class="btn" id="mc-submit">Subscribe</button>

                                          </div>

                                       </div>

                                    </form>

                                </div>

                                <!-- Footer Newsletter Area End Here -->

                            </div>

                            <!-- Footer Block Area End Here -->

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer Static Middle Area End Here -->

            <!-- Begin Footer Static Bottom Area -->

            <div class="footer-static-bottom pt-55 pb-55">

                <div class="container-fluid">

                    <div class="row">

                        <div class="col-lg-12">

                            <!-- Begin Footer Links Area -->

                            <div class="footer-links">

                                @php 
                                    $main_footer_pages = Pages::web_all_footer_pages();
                                @endphp

                                @if(!empty($main_footer_pages))
                                <ul>
                                    @foreach ($main_footer_pages as $fp)
                                        <li><a href="{{route('front.page', $fp['slug'])}}">{{$fp['title']}}</a></li>
                                    @endforeach
                                </ul>
                                @endif

                            </div>


                            <div class="copyright text-center">

                                <a href="#">

                                    <img loading="lazy" src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/images/payment/1.png')}}" alt="">

                                </a>

                            </div>

                            <div class="copyright text-center pt-25">

                                <span><a target="_blank" href="{{route('homepage')}}">&copy; {{$settings->web_name}}</a></span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer Static Bottom Area End Here -->

        </div>

        







        </div>

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/vendor/jquery-1.12.4.min.js')}}"></script>

        <!-- Popper js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/vendor/popper.min.js')}}"></script>

        <!-- Bootstrap V4.1.3 Fremwork js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/bootstrap.min.js')}}"></script>

        <!-- Meanmenu js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.meanmenu.min.js')}}"></script>

        <!-- Wow.min js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/wow.min.js')}}"></script>

        <!-- Slick Carousel js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/slick.min.js')}}"></script>

        <!-- Owl Carousel-2 js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/owl.carousel.min.js')}}"></script>

        <!-- Magnific popup js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.magnific-popup.min.js')}}"></script>

        <!-- Isotope js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/isotope.pkgd.min.js')}}"></script>

        <!-- Imagesloaded js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/imagesloaded.pkgd.min.js')}}"></script>

        <!-- Mixitup js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.mixitup.min.js')}}"></script>

        <!-- Countdown -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.countdown.min.js')}}"></script>

        <!-- Counterup -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.counterup.min.js')}}"></script>

        <!-- Waypoints -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/waypoints.min.js')}}"></script>

        <!-- Barrating -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.barrating.min.js')}}"></script>

        <!-- Jquery-ui -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery-ui.min.js')}}"></script>

        <!-- Venobox -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/venobox.min.js')}}"></script>

        <!-- Nice Select js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/jquery.nice-select.min.js')}}"></script>

        <!-- ScrollUp js -->

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/scrollUp.min.js')}}"></script>

        
        <script src="/assets/libs/select2/js/select2.min.js"></script>

        <!-- Main/Activator js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.min.js" integrity="sha512-TToQDr91fBeG4RE5RjMl/tqNAo35hSRR4cbIFasiV2AAMQ6yKXXYhdSdEpUcRE6bqsTiB+FPLPls4ZAFMoK5WA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.css" integrity="sha512-uq8QcHBpT8VQcWfwrVcH/n/B6ELDwKAdX4S/I3rYSwYldLVTs7iII2p6ieGCM13QTPEKZvItaNKBin9/3cjPAg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/toastr.min.js')}}"></script>



        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/main.js')}}"></script>


        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/js.js')}}"></script>
        <script src="{{asset('assets/frontend/themes/'.$settings->active_theme.'/js/zoomsl.min.js')}}"></script>

        <script src="https://gromo.github.io/jquery.scrollbar/jquery.scrollbar.js"></script>

        <script>
            $(document).ready(function(){
                $('.scrollbar-rail').scrollbar();
                //console.log('scrollbar');
            });
        </script>

        @yield('extra-scripts')


        <script>
            $(window).load(function () {
                console.log('Window Loaded')
                $('.preloader-container').hide();
            });
        </script>
    </body>



@include('frontend.themes.'.$settings->active_theme.'.layout-parts.addtocart')

</html> 