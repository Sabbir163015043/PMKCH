@extends('frontend.layouts.master')

@section('content')
<section class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <ol class="breadcrumb darklinks">
                    <li> <a href="{{route('home')}}"> Home </a> </li>
                    <li class="active"> <span>Gallery</span> </li>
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
                <div id="gallery">
                    @foreach ($gallery as $item=>$gallery)
                    <a href="{{asset($gallery->image)}}" title="{{$gallery->title}}" data-lightbox="roadtrip">
                        <img alt="" src="{{asset($gallery->image)}}" />
                    </a>
                   @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
