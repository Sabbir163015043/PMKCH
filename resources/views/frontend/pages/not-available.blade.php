@extends('frontend.layouts.master')

@section('content')

    <div id="notfound">
        <div class="notfound">
            <div class="notfound-404">
                <h1> 503 </h1>
            </div>
            <h2>We are Sorry , <br>The Service is not Available</h2>
            <p>This Service is not Available at this momont .Please try again later .
                <a href="{{route('home')}}">Return to homepage</a>
            </p>
            <div class="notfound-social">
                @php
                    $social_icon = explode('|',$website->icon);
                    $social_link = explode('|',$website->link);
                @endphp
                @foreach ($social_icon as $item=>$social_icon)
                    <a href="@if (array_key_exists($item, $social_link)) {{ $social_link[$item]}} @endif"><i class="fab fa-{{ $social_icon }}"></i></a>
                @endforeach
            </div>
        </div>
    </div>

@endsection