@extends('frontend.layouts.master')

@section('content')
<section class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 text-center">
                <ol class="breadcrumb darklinks">
                    <li> <a href="{{route('home')}}"> Home </a> </li>
                    <li class="active"> <span>{{$factory->name}}</span> </li>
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
                        <img class="img-fluid" src="{{asset($factory->image)}}" alt="">
                    </div>
                    <div class="item-content">
                        <h1 class="entry-title" style="text-align: center;">{{$factory->name}}</h1>
                        <p>{!!$factory->details!!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
