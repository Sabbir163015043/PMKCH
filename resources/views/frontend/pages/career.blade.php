@extends('frontend.layouts.master')

@section('content')

<section class="page-header section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-md-12 order-2 text-center">
					<h1 class="text-dark text-10"><strong>Careers</strong></h1>
					<span class="sub-title text-dark">We're always looking for rockstars</span>
				</div>
				<div class="col-md-12 order-1">
					<ul class="breadcrumb d-block text-center">
						<li><a href="#">Home</a></li>
						<li class="active">Careers</li>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<!-- End Page Header Section -->

	<section class="section-padding career-section bg-white">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-8">
					<h4 class="mt-2 mb-2">Current <strong>Openings</strong></h4>

					<div class="accordion accordion-modern accordion-modern-grey-scale-1 without-bg mt-4" id="accordion11">
                        @foreach ($careers as $key=> $career)
                            <div class="card card-default border-4 mb-2">
                                <div class="card-header border-0 bg-transparent">
                                    <h4 class="card-title mb-0 fs-5 fw-bold">
                                        <a class="accordion-toggle text-theme" data-bs-toggle="collapse" data-bs-parent="#accordion11" href="#collapse11One">
                                            {{$career->post_name}}
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse11One" class="collapse @if($key== 0)show @endif ">
                                    <div class="card-body">
                                        <p class="desc">{!!$career->details!!}</p>

                                        <ul class="list-inline mt-4 mb-3 text-secondary">
                                            <li class="list-inline-item">
                                                <strong>LOCATION:</strong>
                                                {{$career->location}}
                                            </li>
                                            <li class="list-inline-item ms-md-3">
                                                <strong>QUALIFICATION:</strong>
                                                {{$career->qualification}}
                                            </li>
                                        </ul>
                                        <a href="#" class="btn btn-new fs-6" data-bs-toggle="modal" data-bs-target="#apply-form">Apply</a>
                                    </div>
                                </div>
                            </div>

                        @endforeach
					</div>
				</div>
			</div>
		</div>
	</section>
    <div class="modal fade career-form" id="apply-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
			<div class="modal-content">
				<div class="modal-body">
					<div class="career-form-wrapper">
						<form action="#" class="career-form">
							<h3 class="form-title">application</h3>
							<div class="input-group">
								<label for="career-name">full name</label>
								<input id="career-name" name="career-name" type="text" placeholder="Full Name">
							</div>
							<div class="input-group">
								<label for="career-name">Post name</label>
								<input id="career-name" name="career-name" type="text" placeholder="Post name">
							</div>
							<div class="input-group">
								<label for="career-email">Email Address</label>
								<input id="career-email" name="career-email" type="email" placeholder="Email Address">
							</div>
							<div class="input-group">
								<label for="summary">summary</label>
								<textarea name="summary" id="summary" placeholder="Summary...." cols="30" rows="10"></textarea>
							</div>
							<div class="input-group">
								<label for="">resume</label>
								<input id="career-resume" type="file" name="files" accept=".jpg, .png, image/jpeg, image/png" multiple="">
							</div>
							<div class="input-group mb-0">
								<button type="submit" class="submit">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

@endsection
