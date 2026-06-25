@extends('frontend.layouts.master')

@section('content')

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">PMK Hospital News</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">PMK Hospital News</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="blog-section py-sm-5 py-4">
        <div class="container">
            <div class="text-center section-title">
                <h2 class="h3 title">PMK Hospital News</h2>
                <div class="line-border-center"></div>
            </div>
            <div class="pt-1">
                <div class="row g-4">
					@foreach ($blogs as $key=> $blog)
                    <div class="col-md-4 col-sm-6">
                        <div class="blog-card">
                            <figure class="blog-image ratio ratio-4x3 mb-0">
                                <img class="object-fit-cover" src="{{asset($blog->image)}}"
                                    alt="{{$blog->title}}​">
                            </figure>
                            <div class="blog-card-content">
                                <h3 class="h5 blog-card-title mb-3">
                                    <a href="{{ route('blog-details',$blog->slug) }}">{!! Str::limit($blog->title, 100) !!}​</a>
                                </h3>
                                <p class="text-dark mb-3">{!! Str::limit($blog->short_description, 200) !!} </p>
                                <a class="blog-card-link" href="{{ route('blog-details',$blog->slug) }}">
                                    Explore Now
                                    <svg width="1em" height="1em" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512" class="tile-arrow-right ml-2.5 rtl:mr-2.5 inline-block">
                                        <path
                                            d="M264.6 70.63l176 168c4.75 4.531 7.438 10.81 7.438 17.38s-2.688 12.84-7.438 17.38l-176 168c-9.594 9.125-24.78 8.781-33.94-.8125c-9.156-9.5-8.812-24.75 .8125-33.94l132.7-126.6H24.01c-13.25 0-24.01-10.76-24.01-24.01s10.76-23.99 24.01-23.99h340.1l-132.7-126.6C221.8 96.23 221.5 80.98 230.6 71.45C239.8 61.85 254.1 61.51 264.6 70.63z">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
					@endforeach
                </div>
                <div class="pt-md-5 pt-4">
                <nav>
                    @if ($blogs->lastPage() > 1)
                    <ul class="pagination">
                        <li class="disabled"><span><i class="fas fa-angle-double-left"></i></span></li>
                        @if ($blogs->currentPage() > 1)
                        <li ><a href="{{ $blogs->url($blogs->currentPage()-1) }}">Previous</a></li>
                        @endif
                        @for ($i = 1; $i <= $blogs->lastPage(); $i++)
                        <li class="{{ ($blogs->currentPage() == $i) ? ' active' : '' }} " ><a href="{{ $blogs->url($i) }}">{{ $i }}</a></li>
                        @endfor
                        @if ($blogs->currentPage() < $blogs->lastPage())
                        <li><a href="{{ $blogs->url($blogs->currentPage()+1) }}">Next</a></li>
                        @endif 
                    </ul>
                    @endif
                </nav>
            </div>
            </div>
        </div>
    </div>
    <!-- End Blogs -->

@endsection

