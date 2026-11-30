<?php 
    use App\Models\Product;

    use App\Models\Brand;

    use App\Models\Stock;

    use App\Models\StockDetails;

?>

@extends('frontend.themes.'.$settings->active_theme.'.app')



{{-- Meta Details --}}

@section('title', $data['product']->product_name)

@section('page-description', $data['product']->meta_description)

@section('page-keywords', $data['product']->meta_keywords.",".$data['product']->product_name)

@section('page-author', $settings->web_name)

{{-- Meta Details --}}

@section('header-class', 'mb-0')





@section('breadcrumbs')

<div class="breadcrumb-area">

    <div class="container-fluid">

        <div class="breadcrumb-content">

            <ul>

                <li class="archive_type"><a href="#">Bikes</a></li>

                <li class="active">{{$data['product']->product_name}}</li>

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

                            <a class="popup-img venobox vbox-item" href="/storage/{{$data['product']->product_image}}" data-gall="myGallery">

                                <img src="/storage/{{$data['product']->product_image}}" alt="{{$data['product']->product_name}}">

                            </a>

                        </div>

                        @foreach ($data['gallery'] as $g)

                            <div class="lg-image">

                                <a class="popup-img venobox vbox-item" href="/storage/{{$g->image_link}}" data-gall="myGallery">

                                    <img src="/storage/{{$g->image_link}}" alt="{{$data['product']->product_name}}">

                                </a>

                            </div>

                        @endforeach

                    </div>

                    <div class="product-details-thumbs slider-thumbs-1 mt-3">                                        

                        <div class="sm-image p-3"><img src="/storage/product/thumb-{{$data['product']->product_slug}}.webp" alt="{{$data['product']->product_name}}"></div>

                        @foreach ($data['gallery'] as $n => $g)

                            <div class="sm-image p-3"><img src="/storage/thumbnails/{{$data['product']->product_slug.'-'.$n}}.webp" alt="{{$data['product']->product_name}}"></div>

                        @endforeach

                    </div>

                </div>

                <!--// Product Details Left -->

            </div>



            <div class="col-lg-7 col-md-6">

                <div class="product-details-view-content pt-20">

                    <div class="product-info">

                        <h2>{{$data['product']->product_name}}</h2>

                        <span class="product-details-ref">

                            @foreach ( $data['categories'] as $c )

                                <span class="badge badge-light pt-1 pb-1 pl-1 pr-1 mr-2"><a href="{{route('front.category', $c->slug)}}">{{$c->category_name}}</a></span>

                            @endforeach

                        </span>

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

                            @if (!empty($data['discount']))

                                @php

                                    $discounted_price = $data['variations'][0]->sale_price;

                                    foreach ($data['discount'] as $d) {

                                        if($d->discount_type == 'Percentage'){

                                            $discounted_price = $discounted_price - ($d->discount_amount * $discounted_price / 100);

                                        }elseif ($d->discount_type == 'Fix') {

                                            $discounted_price = $discounted_price - ($d->discount_amount);

                                        }

                                    }        

                                @endphp

                                @if($discounted_price != $data['variations'][0]->sale_price)
                                <del><span class="new-price new-price-2 mr-5">{{$settings->currency.$data['variations'][0]->sale_price}}</span></del>

                                <br>
                                @endif
                                <span class="new-price new-price-2 sale-price">{{$settings->currency.$discounted_price}}</span>

                            @else

                                <span class="new-price new-price-2 sale-price">{{$settings->currency.$data['variations'][0]->sale_price}}</span>

                            @endif

                        </div>

                        <div class="product-desc">

                            <p>

                                <span>{{$data['product']->meta_description}}

                                </span>

                            </p>

                        </div>

                        <div class="product-variants">

                            <div class="produt-variants-size">

                                <label>Variants</label>

                                <select class="nice-select" id="variation_id">

                                    @foreach ( $data['variations'] as $v )
                                    <option value="{{$v->variation_id}}">{{$v->variation_name}}</option>    
                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="single-add-to-cart mt-3">

                            @php 

                                $stock = StockDetails::check_warehouse_stock_by_product_id($data['variations'][0]->variation_id);

                            @endphp

                            @if($stock == '0')

                                <span class="badge badge-danger">Out of Stock</span>

                            @else

                                <span class="badge badge-success">In Stock</span>

                            <form class="cart-quantity">

                                <div class="quantity">

                                    <label>Quantity</label>

                                    <div class="cart-plus-minus">

                                        <input class="cart-plus-minus-box" value="1" name='quantity' id='single-product-quantity' type="text">

                                        <div class="dec qtybutton"><i class="fa fa-angle-down"></i></div>

                                        <div class="inc qtybutton"><i class="fa fa-angle-up"></i></div>

                                    </div>

                                </div>

                                <button class="add-to-cart" value="{{$data['variations'][0]->variation_id}}" type="submit">Add to cart</button>

                            </form>

                            @endif

                        </div>

                        <div class="product-additional-info pt-25">

                            {{-- <a class="wishlist-btn" href="wishlist.html"><i class="fa fa-heart-o"></i>Add to wishlist</a> --}}

                            <div class="product-social-sharing pt-25">

                                <ul>

                                    <li class="facebook"><a target='_blank' href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}"><i class="fa fa-facebook"></i>Facebook</a></li>
                                    <li class="twitter"><a target='_blank' href="https://twitter.com/intent/tweet?url={{url()->current()}}&text={{$data['product']->product_name}}"><i class="fa fa-twitter"></i>Twitter</a></li>
                                    {{-- <li class="instagram"><a target='_blank' href="#"><i class="fa fa-instagram"></i>Instagram</a></li> --}}
                                    <li class="google-plus"><a target='_blank' href="https://pinterest.com/pin/create/button/?url={{url()->current()}}&media=&description={{$data['product']->product_name}}"><i class="fa fa-pinterest"></i>Pinterest</a></li>
                                    <li class="bg-dark"><a target='_blank' href="mailto:info@example.com?&subject=&cc=&bcc=&body={{url()->current()}}%0A{{$data['product']->product_name}}"><i class="fa fa-envelope"></i>Email</a></li>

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

                       {{-- <li><a data-toggle="tab" href="#product-details"><span>Product Details</span></a></li> --}}

                       {{-- <li><a data-toggle="tab" href="#reviews"><span>Reviews</span></a></li> --}}

                    </ul>               

                </div>

            </div>

        </div>

        <div class="tab-content">

            <div id="description" class="tab-pane active show" role="tabpanel">

                <div class="product-description">
                    <div class="container">
                    @php

                        echo $data['product']->product_description

                    @endphp                   
                    </div>
                </div>

            </div>

            {{-- <div id="product-details" class="tab-pane" role="tabpanel">

                <div class="product-details-manufacturer">

                    <a href="#">

                        <img src="" alt="Product Manufacturer Image">

                    </a>

                    <p><span>Reference</span> demo_7</p>

                    <p><span>Reference</span> demo_7</p>

                </div>

            </div> --}}

            {{-- <div id="reviews" class="tab-pane" role="tabpanel">

                <div class="product-reviews">

                    <div class="product-details-comment-block">

                        <div class="comment-review">

                            <span>Grade</span>

                            <ul class="rating">

                                <li><i class="fa fa-star-o"></i></li>

                                <li><i class="fa fa-star-o"></i></li>

                                <li><i class="fa fa-star-o"></i></li>

                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                                <li class="no-star"><i class="fa fa-star-o"></i></li>

                            </ul>

                        </div>

                        <div class="comment-author-infos pt-25">

                            <span>HTML 5</span>

                            <em>01-12-18</em>

                        </div>

                        <div class="comment-details">

                            <h4 class="title-block">Demo</h4>

                            <p>Plaza</p>

                        </div>

                        <div class="review-btn">

                            <a class="review-links" href="#" data-toggle="modal" data-target="#mymodal">Write Your Review!</a>

                        </div>

                        <!-- Begin Quick View | Modal Area -->

                        <div class="modal fade modal-wrapper" id="mymodal" >

                            <div class="modal-dialog modal-dialog-centered" role="document">

                                <div class="modal-content">

                                    <div class="modal-body">

                                        <h3 class="review-page-title">Write Your Review</h3>

                                        <div class="modal-inner-area row">

                                            <div class="col-lg-6">

                                               <div class="li-review-product">

                                                   <img class="img-fluid" src="/storage/{{$data['product']->product_image}}" alt="{{$data['product']->product_name}}">

                                                   <div class="li-review-product-desc">

                                                       <p class="li-product-name">{{$data['product']->product_name}}</p>

                                                       <p>

                                                           <span>{{$data['product']->meta_description}}</span>

                                                       </p>

                                                   </div>

                                               </div>

                                            </div>

                                            <div class="col-lg-6">

                                                <div class="li-review-content">

                                                    <!-- Begin Feedback Area -->

                                                    <div class="feedback-area">

                                                        <div class="feedback">

                                                            <h3 class="feedback-title">Our Feedback</h3>

                                                            <form action="#" method="POST">

                                                                <p class="your-opinion">

                                                                    <label>Your Rating</label>

                                                                    <span>

                                                                        <select class="star-rating">

                                                                          <option value="1">1</option>

                                                                          <option value="2">2</option>

                                                                          <option value="3">3</option>

                                                                          <option value="4">4</option>

                                                                          <option value="5">5</option>

                                                                        </select>

                                                                    </span>

                                                                </p>

                                                                <p class="feedback-form">

                                                                    <label for="feedback">Your Review</label>

                                                                    <textarea id="feedback" name="comment" cols="45" rows="8" aria-required="true"></textarea>

                                                                </p>

                                                                <div class="feedback-input">

                                                                    <p class="feedback-form-author">

                                                                        <label for="author">Name<span class="required">*</span>

                                                                        </label>

                                                                        <input id="author" name="author" value="" size="30" aria-required="true" type="text">

                                                                    </p>

                                                                    <p class="feedback-form-author feedback-form-email">

                                                                        <label for="email">Email<span class="required">*</span>

                                                                        </label>

                                                                        <input id="email" name="email" value="" size="30" aria-required="true" type="text">

                                                                        <span class="required"><sub>*</sub> Required fields</span>

                                                                    </p>

                                                                    <div class="feedback-btn pb-15">

                                                                        <a href="#" class="close" data-dismiss="modal" aria-label="Close">Close</a>

                                                                        <a href="#">Submit</a>

                                                                    </div>

                                                                </div>

                                                            </form>

                                                        </div>

                                                    </div>

                                                    <!-- Feedback Area End Here -->

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>   

                        <!-- Quick View | Modal Area End Here -->

                    </div>

                </div>

            </div> --}}

        </div>

    </div>

</div>

<!-- Product Area End Here -->
<div class="product-area pt-35 pb-35">

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-12">
                <div id="wpac-comment"></div>
                <script type="text/javascript">
                wpac_init = window.wpac_init || [];
                wpac_init.push({widget: 'Comment', id: 32437});
                (function() {
                    if ('WIDGETPACK_LOADED' in window) return;
                    WIDGETPACK_LOADED = true;
                    var mc = document.createElement('script');
                    mc.type = 'text/javascript';
                    mc.async = true;
                    mc.src = 'https://embed.widgetpack.com/widget.js';
                    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(mc, s.nextSibling);
                })();
                </script>
                {{-- <a href="https://widgetpack.com" class="wpac-cr">Comments System WIDGET PACK</a> --}}
            </div>
        </div>
    </div>
</div>
<!-- Begin Li's Laptop Product Area -->

<section class="product-area li-laptop-product pt-30 pb-50">

    <div class="container-fluid">

        <div class="row">

            <!-- Begin Li's Section Area -->

            <div class="col-lg-12">

                <div class="li-section-title">

                    <h2>

                        <span>You might be interested in:</span>

                    </h2>

                </div>

                <div class="row">

                    @php

                        $similar = Product::web_all_products_by_category_id($data['categories'][0]->category_id, 5);

                        // echo "<pre>";
                        //     print_r($similar);

                    @endphp

                    @if($similar != false)



                        @foreach ($similar as $s)

                        @php

                            $b = Brand::brand_details_by_id($s->brand);

                        @endphp

                        <div class="col-sm-4 col-md-3">

                            <div class="single-product-wrap">

                                <div class="product-image">

                                    <a href="{{route('front.product', [$b->slug, $s->product_slug])}}">

                                        <img src="/storage/{{$s->product_image}}" alt="{{$s->product_name}}">

                                    </a>

                                    {{-- <span class="sticker">New</span> --}}

                                </div>

                                <div class="product_desc">

                                    <div class="product_desc_info">

                                        <div class="product-review">

                                            <h5 class="manufacturer">

                                                <a href="{{route('front.brand', $b->slug)}}">{{$b->brand_name}}</a>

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

                                        <h4><a class="product_name" href="{{route('front.product', [$b->slug, $s->product_slug])}}">{{$s->product_name}}</a></h4>

                                        <div class="price-box">

                                            <span class="new-price">{{$settings->currency.$s->variations[0]->sale_price}}</span>

                                        </div>

                                    </div>

                                    <div class="add-actions">

                                        <ul class="add-actions-link">

                                            @php 

                                                $stock = StockDetails::check_warehouse_stock_by_product_id($s->variations[0]->variation_id);

                                            @endphp

                                            @if($stock == '0')

                                                <li class="add-cart text-danger">Out of Stock</li>

                                            @else

                                                <li class="add-cart active"><a href="#" data_id='{{$s->variations[0]->variation_id}}'>Add to cart</a></li>

                                            @endif

                                           

                                            {{-- <li><a href="#" title="quick view" class="quick-view-btn" data-toggle="modal" data-target="#exampleModalCenter"><i class="fa fa-eye"></i></a></li>

                                            <li><a class="links-details" href="wishlist.html"><i class="fa fa-heart-o"></i></a></li> --}}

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

    </div>

</section>



@endsection

{{-- Main Content --}}

@section('extra-scripts')

<script>
$("#variation_id").change(function(){
    //console.log('working');
    var var_id = $("#variation_id").val();

    $.ajax({
        url: '{{route("get.product.variation")}}',
        data: {
            variation_id: var_id
        },
        success: function(r){
            console.log(r)
            $('.single-add-to-cart .add-to-cart').val(r.variation_id);
            $('.sale-price').text('{{$settings->currency}}'+r.sale_price);

        },
        error: function(err){
            console.log(err)
        }
    })
})

//$(document).ready(function(){
    $('table').addClass('table table-striped table-bordered');
    $('table').attr('style','');
    $('table td').attr('width','').attr('valign','').attr('style','');
//})

$(document).ready(function(){
    $('.popup-img img').imagezoomsl({
        zoomrange: [2,2]
    })
})
</script>




@endsection 
