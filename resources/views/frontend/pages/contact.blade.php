@extends('frontend.layouts.master')

@section('content')


    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Contact Us</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="py-md-5 py-4 bg-light">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white border shadow-md h-100"
                        style="visibility: visible; animation-name: lightSpeedInLeft;">
                        <div class="text-center mb-3 text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="50" fill="currentColor">
                                <title>phone-incoming-outgoing</title>
                                <path
                                    d="M20 17.5V21C20 21.55 19.55 22 19 22C9.61 22 2 14.39 2 5C2 4.45 2.45 4 3 4H6.5C7.05 4 7.5 4.45 7.5 5C7.5 6.25 7.7 7.45 8.07 8.57C8.18 8.92 8.1 9.31 7.82 9.57L5.62 11.78C7.06 14.62 9.38 16.93 12.21 18.37L14.41 16.17C14.69 15.9 15.08 15.82 15.43 15.93C16.55 16.3 17.75 16.5 19 16.5C19.55 16.5 20 16.95 20 17.5M16 7.5H12.5L18 2L17 1L11.5 6.5V3H10V9H16V7.5M17 6V7.5H20.5L15 13L16 14L21.5 8.5V12H23V6H17Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="h5 mb-2 text-secondary fw-600">Call us</h4>
                        <p class="text-sm text-muted mb-1">
                            <a class="hov-text-secondary" href="tel: {{$website->phone}}">{{$website->phone}}</a>
                        </p>
                        <p class="text-sm text-muted mb-1">
                            <a class="hov-text-secondary" href="tel: {{$website->phone2}}">{{$website->phone2}}</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white border shadow-md h-100"
                        style="visibility: visible; animation-name: lightSpeedInLeft;">
                        <div class="text-center mb-3 text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="50" fill="currentColor">
                                <title>email-check</title>
                                <path
                                    d="M13 19C13 15.69 15.69 13 19 13C20.1 13 21.12 13.3 22 13.81V6C22 4.89 21.1 4 20 4H4C2.89 4 2 4.89 2 6V18C2 19.11 2.9 20 4 20H13.09C13.04 19.67 13 19.34 13 19M4 8V6L12 11L20 6V8L12 13L4 8M17.75 22.16L15 19.16L16.16 18L17.75 19.59L21.34 16L22.5 17.41L17.75 22.16">
                                </path>
                            </svg>
                        </div>
                        <h4 class="h5 mb-2 text-secondary fw-600">Email us</h4>
                        <p class="text-sm text-muted mb-1">
                            <a class="hov-text-primary" href="mailto: {{$website->email}}">{{$website->email}}</a>
                        </p>
                        <p class="text-sm text-muted mb-1">
                            <a class="hov-text-secondary" href="mailto: {{$website->email2}}">{{$website->email2}}</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white border shadow-md h-100"
                        style="visibility: visible; animation-name: lightSpeedInLeft;">
                        <div class="text-center mb-3 text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="50" fill="currentColor">
                                <title>office-building-marker-outline</title>
                                <path
                                    d="M15 9H17V11H15V9M17 5H15V7H17V5M11 15H13V13H11V15M13 5H11V7H13V5M11 11H13V9H11V11M9 5H7V7H9V5M9 9H7V11H9V9M14.55 21H13V17.5H11V21H5V3H19V11.03C19.71 11.09 20.39 11.31 21 11.63V1H3V23H15.91C15.5 22.44 15 21.76 14.55 21M7 19H9V17H7V19M9 13H7V15H9V13M22 16.5C22 19.1 18.5 23 18.5 23S15 19.1 15 16.5C15 14.6 16.6 13 18.5 13S22 14.6 22 16.5M19.7 16.6C19.7 16 19.1 15.4 18.5 15.4S17.3 15.9 17.3 16.6C17.3 17.2 17.8 17.8 18.5 17.8S19.8 17.2 19.7 16.6Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="h5 mb-2 text-secondary fw-600">Address</h4>
                        <p class="text-sm text-muted mb-1">{{$website->address}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="py-md-5 py-4 bg-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-12">
                    <div class="mx-auto" style="max-width: 700px;">
                        <h2 class="h2 section-title text-center fw-300 position-relative mb-0">Send us Query</h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="map-wrapper">
                        <iframe
                            src="{{$website->map}}"
                            width="600" height="320" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <form action="{{route('feadback')}}" method="POST" id="contactForm">
						@csrf
                        <!-- <input type="hidden" name="_token" value="A8xe2IGr5hr1ZJeSkGIAGaPxESuuw82DH35kowAG"
                            autocomplete="off"> -->
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                            </div>
                            <div class="col-12">
                                <input type="email" class="form-control" name="email" placeholder="Email">
                            </div>
                            <div class="col-12">
                                <input type="number" class="form-control" name="phone" placeholder="Phone" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" name="department" placeholder="department" required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control resize-none" placeholder="Message" rows="4"
                                    required></textarea>
                            </div>
                            <div class="col-12 text-center pt-2">
                                <button type="submit" class="btn btn-primary">Send Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Contact -->
    <!-- End Contact -->


@endsection