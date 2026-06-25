<!DOCTYPE html>
<html lang="en">

	<head>
		@php
			$website = DB::table('websites')->latest()->first();
		@endphp
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="{{$website->description}}">
		<meta name="keywords" content="{{$website->meta_keyword}}">
		<title>{{ $website->title }}</title>
		<!-- Favicon -->
		<link rel="icon" href="{{ URL::to($website->favicon) }}" type="image/x-icon">
		@include('frontend.layouts.partials.styles')
		@yield('css')
	</head>

	<body style="background-image: url('{{ URL::to($website->image) }}');">
		@yield('content')
	</body>

</html>
