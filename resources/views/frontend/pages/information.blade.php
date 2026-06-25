@extends('frontend.layouts.master')

@section('content')
  <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Terms & Condition </h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="blog-section py-sm-5 py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="desc-box">
                        <p>
                            {!! $information->details !!}
                        </p>
                    </div>
                </div>                
            </div>
        </div>
    </div>

@endsection
