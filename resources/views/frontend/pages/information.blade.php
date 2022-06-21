@extends('frontend.layouts.master')

@section('content')
    <section class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="mb-0">স্বাস্থ্য তথ্য</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="main-content">
		<div class="tab-menu-wrapper">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<ul class="tab-menu owl-carousel my-lg-5 my-3">
							@foreach ($category as $key=>$category)
                                <li class="item text-center">
                                    <a class="" href="#">{{$category->cat_name}}</a>
                                </li>
                            @endforeach
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="content-wrapper">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="row m-0">
                            @foreach ($home_posts as $key=>$post)
                                <div class="col-lg-2 col-6">
                                    <div class="single-item mb-3">
                                        <div class="inner">
                                            <img src="{{asset($post->image)}}" alt="Image" class="img-fluid post-img">
                                            <div class="info-content">
                                                <h3>{{ $post->title }}</h3>
                                                <p class="content">{{$post->short_description}}</p>
                                                <a href="{{route('post.details',$post->slug)}}" class="t-btn">বিস্তারিত</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


@endsection
