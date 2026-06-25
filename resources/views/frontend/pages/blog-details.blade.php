@extends('frontend.layouts.master')

@section('content')

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">{{$blog->title}}</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('blog')}}">News & Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">News & Blog Details</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="blog-section py-sm-5 py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-9">
                    <div class="pb-3">
                        <img class="rounded-lg" src="{{asset($blog->image)}}" style="max-height: 400px;"
                            alt="{{$blog->title}}">
                    </div>
                    <h1 class="h3">{{$blog->title}}
                    </h1>
                    <div class="d-flex gap-2 flex-wrap pb-3">
                        <p class="mb-0 text-sm">
                            <span class="text-muted me-1">
                                <svg aria-hidden="true" viewBox="0 0 640 512" width="14" height="14"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                    <path
                                        d="M497.941 225.941L286.059 14.059A48 48 0 0 0 252.118 0H48C21.49 0 0 21.49 0 48v204.118a48 48 0 0 0 14.059 33.941l211.882 211.882c18.744 18.745 49.136 18.746 67.882 0l204.118-204.118c18.745-18.745 18.745-49.137 0-67.882zM112 160c-26.51 0-48-21.49-48-48s21.49-48 48-48 48 21.49 48 48-21.49 48-48 48zm513.941 133.823L421.823 497.941c-18.745 18.745-49.137 18.745-67.882 0l-.36-.36L527.64 323.522c16.999-16.999 26.36-39.6 26.36-63.64s-9.362-46.641-26.36-63.64L331.397 0h48.721a48 48 0 0 1 33.941 14.059l211.882 211.882c18.745 18.745 18.745 49.137 0 67.882z">
                                    </path>
                                </svg>
                            </span>
                            {{$blog->type}}
                        </p>
                        <p class="mb-0 text-sm">
                            <span class="text-muted me-1">
                                <svg aria-hidden="true" viewBox="0 0 448 512" width="14" height="12"
                                    xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                    <path
                                        d="M12 192h424c6.6 0 12 5.4 12 12v260c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V204c0-6.6 5.4-12 12-12zm436-44v-36c0-26.5-21.5-48-48-48h-48V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H160V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H48C21.5 64 0 85.5 0 112v36c0 6.6 5.4 12 12 12h424c6.6 0 12-5.4 12-12z">
                                    </path>
                                </svg>
                            </span>
                            {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y')}}
                        </p>
                    </div>
                    <div class="desc-box">
                        <p>{{$blog->details}}
                        </p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <aside>                        
                        <div class="mb-">
                            <h4 class="h6 text-uppercase text-dark mb-1">Recent Posts</h4>
                            <div class="small-line-border-2"><br></div>
                            <ul class="list-unstyled">
							  @foreach ($recent as $key=> $blog)
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <div class="flex-shink-0">
                                        <a href="{{ route('blog-details',$blog->slug) }}">
                                            <div class="ratio ratio-4x3" style="width: 80px;">
                                                <img class="object-fit-cover" src="{{asset($blog->image)}}"
                                                    alt="{{$blog->title}}">
                                            </div>
                                        </a>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-400 text-sm mb-1 text-truncate-2"><a href="{{ route('blog-details',$blog->slug) }}">{{$blog->title}}</a></h6>
                                        <div class="text-xs d-flex align-items-center">
                                            <span
                                                class="material-symbols-outlined me-2 text-base">calendar_month</span><span>
													 {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y')}}
                                                </span>
                                        </div>
                                    </div>
                                </li>
							 @endforeach
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
    <!-- End Blogs -->

@endsection
