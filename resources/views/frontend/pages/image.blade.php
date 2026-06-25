@extends('frontend.layouts.master')

@section('content')

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Photo Gallery</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Photo Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="photo-gallery-section py-md-5 py-4 overflow-hidden">
        <div class="container">
            <div id="gallery" class="final-tiles-gallery">
                <div class="ftg-filters">
                    <ul class="button-group filters-button-group">
                        <li class="filter-category-header me-2">Showing:</li>
                        @foreach ($imagecategorys as $key =>$category)
                        <li><a class="capsule-button" href="#ftg-set-overview{{$category->slug}}">{{$category->cat_name}}</a></li>
                        @endforeach
                    </ul>
                </div><!--filters-->
                <div class="ftg-items">
                    @foreach ($imagecategorys as $P_key =>$category)
						@php 
							$posts = App\Models\Admin\ImageGallery::where('cat_id',$category->id)->get();
						@endphp
                        @if($posts->count()>0)  
                            @foreach ($posts as $key =>$post)
                            <div class="tile ftg-set-overview{{$category->slug}}">
                                <a class="tile-inner" data-fancybox="gallery" href="{{asset($post->image)}}"
                                    title="Dhaka Virtual Tour">
                                    <span class="hoverimg"><em></em></span>
                                    <img width="550" height="300" class="item lazyload"
                                        data-src="{{asset($post->image)}}" />
                                </a>
                            </div>
                            @endforeach
                        @endif
				    @endforeach

                </div>
            </div>
        </div>
    </div>
    <!-- End Photo Gallery -->

@endsection