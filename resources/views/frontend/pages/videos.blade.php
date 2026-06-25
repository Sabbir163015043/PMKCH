@extends('frontend.layouts.master')

@section('content')

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Videos Gallery</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Videos Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->
     
    <div class="video-gallery-section py-md-5 py-4 bg-light">
        <div class="container">
            <div class="row g-3">
                 @foreach ($videos as $key=> $video)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="video-card">
                            <a class="video-link" data-fancybox="video-gallery"
                                href="{{$video->link}}">
                                <span class="video"></span><span class="hoverimg"><em></em></span>
                                <div class="ratio ratio-4x3">
                                    <img class="object-fit-cover" src="{{asset($video->image)}}" />
                                </div>
                            </a>
                        </div>
                    </div>
                 @endforeach
            </div>
             <div class="pt-md-5 pt-4">
                <nav>
                    @if ($videos->lastPage() > 1)
                    <ul class="pagination">
                        <li class="disabled"><span><i class="fas fa-angle-double-left"></i></span></li>
                        @if ($videos->currentPage() > 1)
                        <li ><a href="{{ $videos->url($videos->currentPage()-1) }}">Previous</a></li>
                        @endif
                        @for ($i = 1; $i <= $videos->lastPage(); $i++)
                        <li class="{{ ($videos->currentPage() == $i) ? ' active' : '' }} " ><a href="{{ $videos->url($i) }}">{{ $i }}</a></li>
                        @endfor
                        @if ($videos->currentPage() < $videos->lastPage())
                        <li><a href="{{ $videos->url($videos->currentPage()+1) }}">Next</a></li>
                        @endif 
                    </ul>
                    @endif
                </nav>
            </div>
        </div>
    </div>
    <!-- End Video Gallery -->

@endsection