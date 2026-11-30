<?php 
    
?>

@extends('frontend.themes.'.$settings->active_theme.'.app')

{{-- Meta Details --}}
@section('title', 'Blog')
@section('page-description', $settings->meta_description)
@section('page-keywords', $settings->meta_keywords)
@section('page-author', $settings->web_name)
{{-- Meta Details --}}
@section('header-class', 'mb-0')

{{-- Main Content --}}
@section('main-content')
<div class="li-main-blog-page pt-60 pb-55">
    <div class="container">
        <div class="row">
            <!-- Begin Li's Main Content Area -->
            <div class="col-lg-12">
                <div class="row li-main-content">
                    @if (!empty($posts))
                        @foreach ($posts as $post)
                            <div class="col-lg-12">
                                <div class="li-blog-single-item pb-30 ">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-7">
                                            <div class="li-blog-banner">
                                                <a href="{{route('front.post', $post->slug)}}"><img class="img-full" src="/storage/{{$post->featured_image}}" alt=""></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-5">
                                            <div class="li-blog-content">
                                                <div class="li-blog-details">
                                                    <h3 class="li-blog-heading pt-xs-25 pt-sm-25"><a href="{{route('front.post', $post->slug)}}">{{$post->title}}</a></h3>
                                                    <div class="li-blog-meta">
                                                        <a class="author" href="#"><i class="fa fa-user"></i>{{$settings->web_name}}</a>
                                                        <a class="post-time" href="#"><i class="fa fa-calendar"></i>{{date('d m Y', strtotime($post->created_at))}}</a>
                                                    </div>
                                                    <p>{{$post->meta_description}}</p>
                                                    <a class="read-more" href="{{route('front.post', $post->slug)}}">Read More...</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    
                    @else
                    <div class="col-12">
                        <div class="alert alert-warning">No Blog posts yet.</div>
                    </div>
                    @endif
                </div>
                {{ $posts->links('frontend.themes.'.$settings->active_theme.'.layout-parts.pagination') }}
            </div>
            <!-- Li's Main Content Area End Here -->
        </div>
    </div>
</div>
@endsection
{{-- Main Content --}}