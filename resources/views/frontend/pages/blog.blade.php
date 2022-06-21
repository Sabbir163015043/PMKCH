@extends('frontend.layouts.master')

@section('content')

<section class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <ol class="breadcrumb darklinks">
                    <li> <a href="{{route('home')}}"> Home </a> </li>
                    <li class="active"> <span>products</span> </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="main-content">
    <a href="javascript: void()" class="sidebar-toggler"><i class="ri-function-line"></i></a>
    <div class="container">
        <div class="row">
           
            <div class="col-lg-12">
                <div class="row m-0 responsive">
                    @foreach ($home_posts as $item =>$post)
                    <div class="col-md-3 col-6">
                        <div class="single-product">
                            <div class="product-thumb">
                                <div class="img-wrapper">
                                    <img class="img-fluid" src="{{asset($post->image)}}" alt="">
                                </div>
                            </div>
                            <div class="product-content">
                                <div class="date">
                                    <span></i>{{$post->post_date}}</span>
                                </div>
                                <a href="{{ route('blog-details',$post->slug) }}"><h3 class="product-title">{{$post->title}}</h3></a>
                                <p class="product-exerp">
                                    {{$post->short_description}}
                                </p>
                                <a class="details" href="{{ route('blog-details',$post->slug) }}">read more...</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <span class="pagination-bar">
                {{$home_posts->links()}}
            </span>
        </div>
    </div>
</section>
@endsection

