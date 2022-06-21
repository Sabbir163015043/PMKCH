@extends('frontend.layouts.master')

@section('content')

<section class="page-header section-padding bg-lite">
        <div class="container">
            <div class="row">
                <div class="col-md-12 order-2 text-center">
                    <h1 class="text-dark text-10"><strong>Get in Touch</strong></h1>
                </div>
                <div class="col-md-12 order-1">
                    <ul class="breadcrumb d-block text-center">
                        <li><a href="#">Home</a></li>
                        <li class="active">Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End Page Header Section -->

    <section class="section-padding contact-section-2 bg-white">
        <div class="container">
            <div class="card shadow-sm border-light">
                <div class="row mx-0">
                    <div class="col-lg-6 px-0">
                        <div class="maps-wrapper">
                            <iframe
                                src="{{$website->google_map}}"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-6 px-0">
                        <div class="contact-info">
                            <div class="p-10 p-md-11 p-lg-14">
                                <div class="d-flex flex-row">
                                    <div>
                                        <div class="icon me-4">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </div>
                                    </div>
                                    <div class="align-self-start justify-content-start">
                                        <h5 class="mb-1">Address</h5>
                                        <address>{{$website->address}}</address>
                                    </div>
                                </div>
                                <!--/div -->
                                <div class="d-flex flex-row">
                                    <div>
                                        <div class="icon me-4">
                                            <i class='bx bx-phone-call'></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Phone</h5>
                                        <p>{{$website->phone}} <br>{{$website->phone2}} </p>
                                    </div>
                                </div>
                                <!--/div -->
                                <div class="d-flex flex-row">
                                    <div>
                                        <div class="icon me-4">
                                            <i class='bx bx-envelope'></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">E-mail</h5>
                                        <p class="mb-0"><a href="mailto:{{$website->email}}"
                                                class="link-body">{{$website->email}}</a></p>
                                        <p class="mb-0"><a href="mailto:{{$website->email2}}"
                                                class="link-body">{{$website->email2}}</a></p>
                                    </div>
                                </div>
                                <!--/div -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row section-padding pb-0 mt-4">
                <div class="col-lg-10 offset-lg-1 col-xl-8 offset-xl-2">
                    <h2 class="display-4 mb-3 text-center section-title">Drop Us a Line <span>Contact Us</span></h2>
                    <p class="desc mb-5 text-center">Reach out to us from our contact form and we will get back to
                        you shortly.</p>
                    <form class="contact-form needs-validation" method="post" action="{{route('feadback')}}"
                        novalidate="">
                        @csrf
                        <div class="messages"></div>
                        <div class="row gx-4">
                            <div class="col-md-6">
                                <div class="form-floating mb-4">
                                    <input id="form_name" type="text" name="name" class="form-control"
                                        placeholder="Your Name" required="">
                                    <label for="form_name">Name *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-md-6">
                                <div class="form-floating mb-4">
                                    <input id="Email" type="email" name="email" class="form-control"
                                        placeholder="Email Address" required="">
                                    <label for="Email">Email Address *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-md-6">
                                <div class="form-floating mb-4">
                                    <input id="Phone" type="number" name="phone" class="form-control"
                                        placeholder="jane.doe@example.com" required="">
                                    <label for="Phone">Phone Number *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-md-6">
                                <div class="form-floating mb-4">
                                    <input id="address" type="text" name="address" class="form-control"
                                        placeholder="Address" required="">
                                    <label for="address">Address *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-md-6">
                                <div class="form-select-wrapper mb-4">
                                    <select class="form-select" id="form-select" name="department" required="">
                                        <option selected="" disabled="" value="">Service type</option>
                                        <option value="Architect">Architect</option>
                                        <option value="Interior">Interior</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-md-6">
                                <div class="form-floating mb-4">
                                    <input id="company" type="text" name="company" class="form-control"
                                        placeholder="Company Name" required="">
                                    <label for="company">Company Name *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-12">
                                <div class="form-floating mb-4">
                                    <textarea id="form_message" name="message" class="form-control"
                                        placeholder="Your message" style="height: 150px" required=""></textarea>
                                    <label for="form_message">Message *</label>
                                </div>
                            </div>
                            <!-- /column -->
                            <div class="col-12 text-center">
                                <button type="submit" class="btn primary-btn px-sm-4"
                                    >Book Now</button>
                            </div>
                            <!-- /column -->
                        </div>
                        <!-- /.row -->
                    </form>
                    <!-- /form -->
                </div>
                <!-- /column -->
            </div>
        </div>
    </section>

@endsection