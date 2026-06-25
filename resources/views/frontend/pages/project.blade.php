@extends('frontend.layouts.master')

@section('content')
<section class="page-title-section" style="background-image: url({{ asset('frontend/assets/images/gallery/page-title.jpg')}});">
		<div class="container">
			<div class="contents-wrapper">
				<h1 class="page-title"> Our Beautiful Projects</h1>
				<p class="desc">Project : {{$title}}</p>
				<ul class="breadcrumb">
					<li><a href="{{route('home')}}">Home</a></li>
					<li>Projects</li>
				</ul>
			</div>
		</div>
	</section>
	<!-- End Page Title Section -->

	<section class="recent-works-section section-padding">
		<div class="container">
			<div class="row mix-filter">
						@foreach ($projects as $key =>$post)
							<div class="col-lg-4 col-md-4 col-sm-6 p-1 mix cat1">
								<div class="single-work wow animate__animated animate__fadeInUp">
									<img loading="lazy" src="{{asset($post->image)}}" alt="{{$post->title}}">
									<div class="contents">
										<h5 class="title">{{$post->title}}</h5>
									</div>
									<a href="{{asset($post->image)}}" class="block-link item"></a>
								</div>
							</div>
						@endforeach


			</div>
			<!-- <div class="text-center mt-4"><a href="gallery.html" class="primary-btn">View More</a></div> -->
		</div>
	</section>
@endsection