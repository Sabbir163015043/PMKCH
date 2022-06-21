@extends('frontend.layouts.master')

@section('content')

<section class="page-header section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-md-12 order-2 text-center">
					<h1 class="text-dark text-10"><strong>Profile Details</strong></h1>
				</div>
				<div class="col-md-12 order-1">
					<ul class="breadcrumb d-block text-center">
						<li><a href="#">Home</a></li>
						<li class="active">{{$profile->menu_name}}</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
<br><br>


<div class="blog-single gray-bg">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-12 m-15px-tb">
                    <article class="article">
                        <div class="article-img">
                            <img src="{{ URL::to($profile->image) }}" class="profile-image" title="" alt="">
                        </div>
                        <div class="article-title">
                            <h2 class="text-center">{{$profile->title}}</h2>                           
                        </div>
                        <div class="article-content">
                            <p>{!! $profile->details !!}</p>
                        </div>
                    </article>                    
                </div>
            </div>
        </div>
    </div>
@endsection