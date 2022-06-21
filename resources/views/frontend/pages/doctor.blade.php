@extends('frontend.layouts.master')

@section('content')
    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="mb-0">{{$about->title}}</h1>
                </div>
            </div>
        </div>
    </section>
     <section class="hero-section py-5" data-aos="zoom-in">
        <div class="container">
            <div class="row">
                {{-- <div class="col-lg-12">
                    <div class="content-wrap text-center">
                        <h2 class="title">{{$about->title}}</h2>
                    </div>
                </div> --}}
                <div class="col-lg-6">
                    <div class="content-wrap text-justify">
                        <p class="content"> {!! $about->long_description !!}</p>

                    </div>

                </div>
                <div class="col-lg-6">
                    <div class="right-area about_image">
                        <img src="{{ asset($about->image) }}" alt="Image" class="img-fluid" height="90%"  width="90%">
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
