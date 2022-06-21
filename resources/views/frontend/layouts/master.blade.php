<!DOCTYPE html>
<html lang="en">

	<head>
		<meta name="csrf-token" content="{{ csrf_token() }}"/>
		@php
			$website = DB::table('websites')->latest()->first();
		@endphp

		<meta charset="utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="" />
		<meta name="keywords" content=" " />

		<title>{{ $website->title }}</title>
		<link rel="shortcut icon" href="{{ URL::to($website->favicon) }}" />

		@include('frontend.layouts.partials.styles')
		@yield('css')
	</head>

	<body class="duplex bg-lite">
		
		@include('frontend.layouts.partials.header')

		@yield('content')

		@include('frontend.layouts.partials.footer')

		@include('frontend.layouts.partials.scripts')

		@yield('js')
	</body>

</html>
