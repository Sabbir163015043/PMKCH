@extends('frontend.layouts.master')

@section('content')

    <section class="page-header section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-md-12 order-2 text-center">
					<h1 class="text-dark text-10"><strong>Service In {{$website->title}}</strong></h1>
				</div>
				<div class="col-md-12 order-1">
					<ul class="breadcrumb d-block text-center">
						<li><a href="#">Home</a></li>
						<li class="active">Service List</li>
					</ul>
				</div>
			</div>
		</div>
	</section>

    <section class="service-section section-padding bg-white">
        <div class="container">
            <div class="row">
                @foreach ($services as $key=> $service)
                    <div class="col-lg-4 col-sm-6 p-2 ">
                        <div class="single-concern service">
                            <figure><a href="#"><img loading="lazy" class="service-image" src="{{asset($service->image)}}" alt="Sister Concern"></a></figure>                            
                            <h4 class="item-title"><a href="#">{{$service->title}}</a></h4>
                            <p class="exerp">{{$service->details}}</p>                     
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
