@extends('frontend.layouts.master')

@section('content')

    <section class="page-header section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-md-12 order-2 text-center">
					<h1 class="text-dark text-10"><strong>Team In {{$website->title}}</strong></h1>
				</div>
				<div class="col-md-12 order-1">
					<ul class="breadcrumb d-block text-center">
						<li><a href="#">Home</a></li>
						<li class="active">Team Member </li>
					</ul>
				</div>
			</div>
		</div>
	</section>

    <section class="team-section section-padding bg-white">
		<div class="container">
			<div class="team-carousel owl-carousel">
                @foreach ($teams as $key =>$team)
                    <div class="single-item">
                        <div class="single-team">
                            <figure>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"><img loading="lazy" src="{{asset($team->image)}}" alt="Team Member"></a>
                            </figure>
                            <h4 class="item-title"><a href="#" data-bs-toggle="modal" data-bs-target="#quick-view">{{$team->name}}</a></h4>
                            <p class="designation">{{$team->designation}}</p>
                            <p class="desc">{!! Str::limit($team->details,220) !!}</p>
                            <a href="#" class="view-btn" data-bs-toggle="modal" data-bs-target="#quick-view_{{$key}}">View Details</a>
                        </div>
                    </div>
                @endforeach
			</div>
		</div>
	</section>

<!-- Modal -->
@foreach($teams as $key=>$team)
		<!-- Modal -->
		<div class="modal fade" id="quick-view_{{$key}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<ul class="social">
							@php
							$social_icon = explode('|',$team->icon);
							$social_link = explode('|',$team->link);
							@endphp
							@foreach ($social_icon as $item=>$social_icon)
							<li><a href="@if (array_key_exists($item, $social_link)) {{ $social_link[$item]}} @endif">
								<span class="label">{{$social_icon}}</span><i class='bx bxl-{{ $social_icon }}' ></i></a></li>
							@endforeach
						</ul>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x"></i></button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-sm-4 mb-4">
								<figure>
									<img loading="lazy" src="{{ URL::to($team->image) }}" alt="Team Member">
								</figure>
							</div>
							<div class="col-sm-8">
								<h5 class="modal-title" id="exampleModalLabel">{{$team->name}}</h5>
								<p class="designation">{{$team->designation}}</p>
								<p class="desc">{!! $team->details !!}</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endforeach

@endsection