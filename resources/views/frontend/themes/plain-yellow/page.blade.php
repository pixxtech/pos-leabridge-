<?php 
    
?>

@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', $page->title)
@section('page-description', $page->meta_description)
@section('page-keywords', $page->meta_keywords)
@section('page-author', $settings->web_name)
@section('page-title', $page->meta_title)
{{-- Meta Details --}}
@section('header-class', 'mb-0')

{{-- Main Content --}}
@section('main-content')
@if($page->is_custom)
<div class="li-main-blog-page li-main-blog-details-page pb-60 pb-sm-45 pb-xs-45">
   
        @php
            echo $custom_content;
        @endphp
    @else    
<div class="li-main-blog-page li-main-blog-details-page pt-60 pb-60 pb-sm-45 pb-xs-45">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row li-main-content">
                    <div class="col-lg-12">
                        <div class="li-blog-single-item pb-30">
                            @if (!empty($page->featured_image))
                                <div class="li-blog-banner">
                                    <a href=""><img class="img-full img-thumbnail" style="max-height:400px;width:auto;height:auto;max-width:100%;margin:0 auto;" src="/storage/{{$page->featured_image}}" alt="{{$page->title}}"></a>
                                </div>    
                            @endif
                            
                            <div class="li-blog-content">
                                <div class="li-blog-details">
                                    <h3 class="li-blog-heading pt-25"><a href="#">{{$page->title}}</a></h3>
                                    <div class="li-blog-meta">
                                        <a class="author" href="#"><i class="fa fa-user"></i>{{$settings->web_name}}</a>
                                        <a class="post-time" href="#"><i class="fa fa-calendar"></i> {{date('d m Y', strtotime($page->created_at))}}</a>
                                    </div>
                                    <div class="post-content" style="">
                                        @php
                                            echo $page->description;
                                        @endphp
                                    </div>
                                    <br>
                                    <div class="li-tag-line">
                                    
                                    </div>
                                    <div class="li-blog-sharing text-center pt-30">
                                        <h4>share this post:</h4>
                                        <a target='_blank' href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}"><i class="fa fa-facebook"></i></a>
                                        <a target='_blank' href="https://twitter.com/intent/tweet?url={{url()->current()}}&text={{$page->title}}"><i class="fa fa-twitter"></i></a>
                                        <a target='_blank' href="https://pinterest.com/pin/create/button/?url={{url()->current()}}&media=&description={{$page->title}}"><i class="fa fa-pinterest"></i></a>
                                        <a target='_blank' href="mailto:info@example.com?&subject=&cc=&bcc=&body={{url()->current()}}%0A{{$page->title}}"><i class="fa fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif
</div>


@endsection
{{-- Main Content --}}

@section('extra-scripts')
<style>
    img + img {
        margin: 10px;
    }
</style>
@endsection