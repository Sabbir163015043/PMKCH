@extends('frontend.layouts.master')

@section('content')

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">About Us</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="about-section py-md-5 py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="section-title mb-3">
                        <h2 class="h3 title">{{$about->title}}</h2>
                        <div class="small-line-border-2"><br></div>
                    </div>
                    <div class="description">
                        <p class="text-justify">
							{!! $about->details !!}
						</p>
                    </div>
                    <div style="color: #aaa;">
                        <hr>
                    </div>
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link about-link active" id="pills-mission-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-mission" type="button" role="tab" aria-controls="pills-mission"
                                aria-selected="true">Mission</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link about-link" id="pills-vision-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-vision" type="button" role="tab" aria-controls="pills-vision"
                                aria-selected="false">Vision</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-mission" role="tabpanel"
                            aria-labelledby="pills-mission-tab" tabindex="0">
                            <p>
                                {{$about->mission}}
                            </p>
                        </div>
                        <div class="tab-pane fade" id="pills-vision" role="tabpanel" aria-labelledby="pills-vision-tab"
                            tabindex="0">
                            <p>{{$about->vision}}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ URL::to($about->image_2) }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->

    <div class="message-section py-md-5 py-4 bg-light">
        <div class="container">
            <div class="text-center section-title">
                <h2 class="h3 title">Director Message</h2>
                <div class="line-border-center"></div>
            </div>
            <div class="carousel director-carousel" data-items="2" data-xl-items="2" data-lg-items="1" data-md-items="1"
                data-sm-items="1" data-xs-items="1" data-arrows="true" data-dots="false" data-infinite="true">
				@foreach ($directors as $key=> $director)
					<div>
						<div class="director-card">
							<div class="director-meta">
								<div class="director-image">
									<img src="{{asset($director->image)}}" alt="{{$director->name}}">
								</div>
								<div class="director-content">
									<h5 class="mb-0 director-name">{{$director->name}}</h5>
									<div class="director-designation">{{$director->designation}}</div>
									<div class="director-link"><a href="">Know About-{{$director->name}}</a></div>
								</div>
							</div>
							<div class="director-message">
								<p>{!! Str::limit($director->details, 1500) !!}</p>
							</div>
						</div>
					</div>
				@endforeach
            </div>
        </div>
    </div>
    <!-- End Director Message -->

    <div class="fact-section py-md-5 py-4" style="background-image: url({{ asset('frontend/assets/images/others/bg001.jpg')}});">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-3 col-sm-6 col-xs-6 counter-col text-center">
                    <img src="{{ asset('frontend/assets/images/icons/count-dept.png')}}">
                    <div class="count">
                        <div class="start-count ff-p">{{$about->t_department}}</div>
                        <h4 class="h5">Departments</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6 counter-col text-center">
                    <img src="{{ asset('frontend/assets/images/icons/count-doc.png')}}">
                    <div class="count">
                        <div class="start-count ff-p">{{$about->t_doctors}}</div>
                        <h4 class="h5">Expert Doctors</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6 counter-col text-center">
                    <img src="{{ asset('frontend/assets/images/icons/count-nurse.png')}}">
                    <div class="count">
                        <div class="start-count ff-p">{{$about->t_nurse}}</div>
                        <h4 class="h5">Trained Nurse</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6 counter-col text-center border-none">
                    <img src="{{ asset('frontend/assets/images/icons/count-pat.png')}}">
                    <div class="count">
                        <div class="start-count ff-p">{{$about->t_patient}}</div>
                        <h4 class="h5">happy patient</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection