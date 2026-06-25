@extends('frontend.layouts.master')

@section('content')


    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Career</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Career</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="career-section py-md-5 py-4 bg-light">
        <div class="container">
            <div class="text-center section-title">
                <h2 class="h3 title">WORK WITH US</h2>
                <h6 class="h6 title">Life at <span>{{$website->title}}</span></h6>
                <div class="line-border-center"></div>
            </div>
            <table class="table table-striped table-bordered align-middle text-xs">
                <thead>
                    <tr>
                        <th class="text-center" width="50">SL#</th>
                        <th>Position</th>
                        <th>Posted On</th>
                        <th>Deadline</th>
                        <th class="text-end" width="60">View</th>
                    </tr>
                </thead>
                <tbody>
					@foreach ($careers as $key =>$career)
                    <tr>
                        <td class="text-center">{{ $key+1 }}</td>
                        <td>{{$career->post_name}}</td>
                        <td>{{ \Carbon\Carbon::parse($career->created_at)->format('d-M-Y')}}</td>
                        <td>{{ \Carbon\Carbon::parse($career->deadline)->format('d-M-Y')}}</td>
                        <td><button type="button" class="btn btn-xs btn-primary px-3" data-bs-toggle="modal"
                                data-bs-target="#careerModal{{$career->slug}}">View</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @foreach ($careers as $key =>$career)
            <div class="fade modal" id="careerModal{{$career->slug}}" tabindex="-1" aria-labelledby="careerModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="h5 fw-600 text-primary mb-0">Job Details</h1>
                            <button type="button" class="btn btn-modal btn-close" data-bs-dismiss="modal"
                                id="closeSplashModal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img src="{{asset($career->image)}}" alt="Job">
                        </div>
                        <div class="modal-footer py-2 pe-2">
                            <button type="button" class="btn btn-xs btn-danger px-3" data-bs-dismiss="modal">Back</button>
                            <a href="{{route('application')}}" class="btn btn-primary btn-xs">Apply Online</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- End Career Modal -->
        </div>
    </div>
    <!-- End Career -->

@endsection
