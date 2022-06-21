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
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="widget">
                        <h3 class="widget-title">category</h3>
                        <ul class="category">
                            @foreach($category as $key=>$category)
                            <li><a href="{{route('category-product',['id'=>$category->id])}}">{{$category->cat_name}}</a></li>
                             @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="row m-0">
                 @foreach ($posts as $item =>$post)
                    <div class="col-md-4">
                        <div class="product-item" data-aos="flip-up">
                            <div class="product-image">
                                <img src="{{asset($post->image)}}" alt="">
                            </div>
                            <div class="product-bottom">
                                <a href="{{ route('product-details',$post->slug) }}"><h4 class="title">{{$post->title}}</h4></a>
                                <a class="details" href="{{ route('product-details',$post->slug) }}">view details <span class="flaticon-arrow-pointing-to-right"></span></a>
                            </div>
                        </div>
                    </div>
                   @endforeach
                </div>
            </div>
            <span class="pagination-bar">
                {{$posts->links()}}
            </span>
        </div>
    </div>
</section>

@endsection