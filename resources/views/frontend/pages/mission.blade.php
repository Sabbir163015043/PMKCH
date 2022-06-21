@extends('frontend.layouts.master')

@section('content')
<section class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <ol class="breadcrumb darklinks">
                    <li> <a href="#"> Home </a> </li>
                    <li class="active"> <span>Mission & Vission</span> </li>
                </ol>
            </div>
        </div>
    </div>
</section>


<section class="main-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 ">
                <div class="details-content">
                    <div class="product-thumb">
                        <img class="img-fluid" src="{{asset($mission->image_two)}}" alt="">
                    </div>
                    <div class="item-content">
                        <h1 class="entry-title" style="text-align: center;">{{$mission->title}}</h1>
                        <p>{!!$mission->details!!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
