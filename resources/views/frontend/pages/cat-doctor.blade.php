@extends('frontend.layouts.master')

@section('content')
    @php 
        $categories = App\Models\Admin\Category::where('parent_cat', null)->where('status',1)->orderBy('id', 'asc')->get();
    @endphp

    <div class="page-heading py-3" style="background-image: url({{ asset('frontend/assets/images/others/bg.jpg')}});">
        <div class="container">
            <h4 class="h4 mb-3 page-heading-title text-uppercase">OUR DOCTORS</h4>
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Doctors</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Heading -->

    <div class="doctor-section py-4">
        <div class="container">
            <form action="{{ route('search') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-5">
                        <select class="form-select" name="category" id="category_id">
                            <option value="{{ request('categorys') }}" selected>Select A Department</option>
                            @foreach ($categories as $key=> $category)
                            <option>{{$category->cat_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <div class="search-input">
                            <div class="input-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M11.5 21.75C5.85 21.75 1.25 17.15 1.25 11.5C1.25 5.85 5.85 1.25 11.5 1.25C17.15 1.25 21.75 5.85 21.75 11.5C21.75 17.15 17.15 21.75 11.5 21.75ZM11.5 2.75C6.67 2.75 2.75 6.68 2.75 11.5C2.75 16.32 6.67 20.25 11.5 20.25C16.33 20.25 20.25 16.32 20.25 11.5C20.25 6.68 16.33 2.75 11.5 2.75Z"
                                        fill="white" style="fill: var(--fillg);" />
                                    <path
                                        d="M21.9999 22.7499C21.8099 22.7499 21.6199 22.6799 21.4699 22.5299L19.4699 20.5299C19.1799 20.2399 19.1799 19.7599 19.4699 19.4699C19.7599 19.1799 20.2399 19.1799 20.5299 19.4699L22.5299 21.4699C22.8199 21.7599 22.8199 22.2399 22.5299 22.5299C22.3799 22.6799 22.1899 22.7499 21.9999 22.7499Z"
                                        fill="white" style="fill: var(--fillg);" />
                                </svg>
                            </div>
                            <input type="text" name="search" class="form-control" placeholder="Doctors Name">
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <button type="submit" class="btn search-button w-100">Search</button>
                    </div>
                </div>
            </form>
            <div class="pt-4">
                <div class="row g-sm-3 g-2">
                    @foreach ($doctors as $key=> $doctor)
                        <div class="col-xl-3 col-md-4 col-6">
                            <div class="doctor-card">
                                <a href="#" class="doctor-link" data-bs-toggle="modal" data-bs-target="#doctorModal_{{$key}}"></a>
                                <div class="doctor-image ratio" style="--bs-aspect-ratio: 120%;">
                                    <img class="object-fit-cover" src="{{asset($doctor->image)}}" alt="{{$doctor->name}}">
                                </div>
                                <div class="doctor-content">
                                    @php 
                                        $categorys = App\Models\Admin\Category::where('id',$doctor->cat_id)->latest()->first();
                                    @endphp
                                    <p class="doctor-designation">{{$categorys->cat_name}}</p>

                                    <h5 class="h6 doctor-name">{{$doctor->title}}</h5>
                                    <p class="mb-0 doctor-eduction"> {{$doctor->degree}}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-md-5 pt-4">
                    <nav>
                        @if ($doctors->lastPage() > 1)
                        <ul class="pagination">
                            <li class="disabled"><span><i class="fas fa-angle-double-left"></i></span></li>
                            @if ($doctors->currentPage() > 1)
                            <li ><a href="{{ $doctors->url($doctors->currentPage()-1) }}">Previous</a></li>
                            @endif
                            @for ($i = 1; $i <= $doctors->lastPage(); $i++)
                            <li class="{{ ($doctors->currentPage() == $i) ? ' active' : '' }} " ><a href="{{ $doctors->url($i) }}">{{ $i }}</a></li>
                            @endfor
                            @if ($doctors->currentPage() < $doctors->lastPage())
                            <li><a href="{{ $doctors->url($doctors->currentPage()+1) }}">Next</a></li>
                            @endif 
                        </ul>
                        @endif
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- End Doctors -->
    @foreach ($doctors as $key=> $doctor)
    <div class="fade modal" id="doctorModal_{{$key}}" tabindex="-1" aria-labelledby="doctorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn btn-modal btn-close" data-bs-dismiss="modal" id="closeSplashModal"
                        aria-label="Close" style="position: absolute; right: 0;"></button>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mb-2">
                                <img src="{{asset($doctor->image)}}" alt="{{$doctor->title}}">
                            </div>
                             @php 
                                $categorys = App\Models\Admin\Category::where('id',$doctor->cat_id)->latest()->first();
                            @endphp
                            <a class="btn btn-sm btn-primary d-inline-flex align-items-center" href="tel: +88{{$categorys->number}}">
                                <span class="material-symbols-outlined text-md me-2">call</span>Call for Serial : {{$categorys->number}}</a>
                        </div>
                        <div class="col-md-8">
                            <h3 class="h5 text-primary">{{$doctor->title}}</h3>
                            <p>
                                <strong>Specialty - </strong>{{$doctor->speciality}}
                                <br>
                                <strong>Degree - </strong>{{$doctor->degree}}
                            </p>
                            <div class="doctor-details text-xs">
                                
                                <p>{!! $doctor->details !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

@endsection
