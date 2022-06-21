@extends('frontend.layouts.master')

@section('content')

<section class="page-header section-padding bg-lite">
        <div class="container">
            <div class="row">
                <div class="col-md-12 order-2 text-center">
                    <h1 class="text-dark text-10"><strong>Motion Architect Projects</strong></h1>
                </div>
                <div class="col-md-12 order-1">
                    <ul class="breadcrumb d-block text-center">
                        <li><a href="#">Home</a></li>
                        <li class="active">{{$title}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End Page Header Section -->

    <section class="section-padding products-section bg-white">
        <div class="container">

            <div class="row">
                @foreach($projects as $key=>$project)
                    <div class="col-lg-4 col-6 mb-4">
                        <div class="single-product">
                            <figure>
                                <a href="{{ route('project-details',$project->slug) }}"><img src="{{ URL::to($project->image) }}"
                                        alt="Product Image"></a>
                                <figcaption>
                                    <h4 class="item-title">{{$project->title}}</h4>
                                    <p class="item-exerp">{{$project->short_description}}</p>
                                    <a class="item-link" href="{{ route('project-details',$project->slug) }}">Read More</a>
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection