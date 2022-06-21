@extends('frontend.layouts.master')

@section('content')
<section class="page-header section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-md-12 order-2 text-center">
					<h1 class="text-dark text-10"><strong>Blog Details</strong></h1>
				</div>
				<div class="col-md-12 order-1">
					<ul class="breadcrumb d-block text-center">
						<li><a href="#">Home</a></li>
						<li class="active">{{$blog->title}}</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
<br><br>

    <div class="blog-single gray-bg">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-8 m-15px-tb">
                    <article class="article">
                        <div class="article-img">
                            <img src="{{asset($blog->image)}}" class="blog-image" title="" alt="">
                        </div>
                        @php
                            $user = DB::table('users')->where('id', $blog->user_id)->first();
                        @endphp
                        <div class="article-title">
                            <h2>{{$blog->title}}</h2>
                            <div class="media">
                                <div class="avatar">
                                    <img src="{{asset($user->image)}}" title="" alt="">
                                </div>
                                <div class="media-body">
                                    <label>{{ $user->name }}</label>
                                    <span>{{ \Carbon\Carbon::parse($blog->created_at)->format(' d M, y')}}</span>
                                </div>
                            </div>
                        </div>
                        <div class="article-content">
                            <p>{!! $blog->details !!}</p>
                        </div>
                    </article>
                    
                </div>
                <div class="col-lg-4 m-15px-tb blog-aside">
                   
                    <!-- Latest Post -->
                    <div class="widget widget-latest-post">
                        <div class="widget-title">
                            <h3>Latest Post</h3>
                        </div>
                        <div class="widget-body">
                            @foreach ($recent as $item =>$recent)
                            @php
                                $user = DB::table('users')->where('id', $recent->user_id)->first();
                            @endphp
                                <div class="latest-post-aside media d-flex">
                                    <div class="lpa-left media-body">
                                        <div class="lpa-title">
                                            <h5><a href="{{ route('blog-details',$recent->slug) }}">{{$recent->title}}</a></h5>
                                        </div>
                                        <div class="lpa-meta">
                                            <a class="name" href="#">
                                                {{$user->name}}
                                            </a>
                                            <a class="date" href="#">
                                            {{ \Carbon\Carbon::parse($recent->created_at)->format(' d M, y')}}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="lpa-right">
                                        <a href="#">
                                            <img src="{{asset($recent->image)}}" title="" alt="">
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
