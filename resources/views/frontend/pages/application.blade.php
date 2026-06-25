@extends('frontend.layouts.master')

@section('content')


    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">Application Form</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Application Form</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->
<div class="application-section py-md-5 py-4">
        <div class="container">
            <p class="h5 text-center bg-primary py-3 fw-600">
                <span style="color: white;">Job Application </span>
            </p>

            <div id="loading-spinner" style="display: none; text-align: center; font-size: 24px;">
                <i class="fa fa-spinner fa-spin"></i> Submitting... please wait..
            </div>
            <div style="border: 1px solid Gainsboro; padding: 20px; border-radius: 5px;">
                <form name="bvForm" method="post" action="{{route('application.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="full_name">Full Name: <span class="required">*</span></label>
                                <input type="text" class="form-control" name="name" required maxlength="60">
                                <small class="form-text text-muted">Please enter your full name.</small>
                            </div>
                            <div class="form-group mb-3">
                                <label for="dob">Date of Birth: <span class="required">*</span></label>
                                <input type="date" class="form-control" name="date" id="dob" placeholder="DD/MM/YYYY"
                                    required>
                                <small class="form-text text-muted">Please enter your date of birth in the format
                                    (DD/MM/YYYY).</small>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">Email: <span class="required">*</span></label>
                                <input type="email" class="form-control" name="email" required maxlength="35">
                                <small class="form-text text-muted">Please enter your email.</small>
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobile_no">Mobile No: <span class="required">*</span></label>
                                <input type="tel" class="form-control" name="phone" required maxlength="12"
                                    pattern="[0-9]*">
                                <small class="form-text text-muted">Please enter a 11-digit mobile number.</small>
                            </div>
                            <div class="form-group mb-3">
                                <label for="subject">Application/Subject: <span class="required">*</span></label>
                                <input type="tel" class="form-control" name="subject" required maxlength="60">
                            </div>
                            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="dob">Current Organization:</label>
                                <input type="text" class="form-control" name="organization" maxlength="40">
                                <small class="form-text text-muted">Please enter your current organization name.</small>
                            </div>
                            <div class="form-group mb-3">
                                <label for="dob">Experience:</label>
                                <input type="text" class="form-control" name="experience" maxlength="20">
                                <small class="form-text text-muted">Please enter your experience.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label for="address">Address: <span class="required">*</span></label>
                                <textarea class="form-control" name="address" ng-model="bv.address" rows="6" required
                                    maxlength="120"></textarea>
                                <small class="form-text text-muted">Please enter your contact address.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label for="cv" class="required-label">Upload Your Updated CV / Resume: <span
                                        class="required">*</span>:</label>
                                <input type="file" class="form-control" id="cv" name="resume" accept=".pdf,.word"
                                    max="2097152" required>
                                <small class="form-text text-muted">Only PDF files up to 1MB are allowed.</small>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Submit Your Application</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <!-- End Application -->

@endsection