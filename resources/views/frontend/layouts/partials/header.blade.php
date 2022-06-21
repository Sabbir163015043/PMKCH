@php 
	$profiles = App\Models\Backend\Profile::orderBy('id','DESC')->limit(5)->get();
	$menu_categories = App\Models\Admin\Category::where('parent_cat', null)->orderBy('id', 'asc')->get();
@endphp

<!-- <div id="pre-load">
		<div id="loader" class="loader">
			<div class="loader-container">
				<div class="loader-icon"><img src="{{ URL::to($website->logo) }}" alt="Logo"></div>
			</div>
		</div>              
	</div> -->
	<!-- End Preloader -->

	<header class="header-section sticky-top">
		<div class="top">
			<div class="container">
				<div class="top-wrapper">
					<div class="left">
						<ul>
							<li><a href="tel: {{$website->phone}}"><i class='bx bx-phone-call bx-tada' ></i> {{$website->phone}}</a></li>
							<li><a href="mailto: {{$website->email}}"><i class='bx bx-envelope bx-tada' ></i> {{$website->email}}</a></li>
						</ul>
					</div>
					<!-- <div class="middle">
						<ul>
							<li><i class='bx bx-alarm bx-tada' ></i> Mon-Fri: 8am – 7pm</li>
						</ul>
					</div> -->
					<div class="right">
						<ul class="social">
							@php
								$social_icon = explode('|',$website->icon);
								$social_link = explode('|',$website->link);
							@endphp
							@foreach ($social_icon as $item=>$social_icon)
								<li><a href="@if (array_key_exists($item, $social_link)) {{ $social_link[$item]}} @endif"><span class="icon"><i class='bx bxl-{{ $social_icon }}'></i></span><span class="label">{{ $social_icon }}</span></a></li>
							@endforeach
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="bottom">
			<div class="container">
				<div class="bottom-wrapper">
					<div class="logo">
						<a href="{{route('home')}}"><img class="header-logo" width="350" height="auto" src="{{ URL::to($website->logo) }}" alt="Logo"></a>
					</div>
					<nav id="main-menu">
						<ul>
							<li><a href="{{route('home')}}">Home</a></li>
							<li><a href="{{route('about_us')}}">About Us </a></li>
							<li><a href="{{route('service')}}">Service </a></li>
							<li class="has-sub"><a href="#">Project</a>
								<ul>
									@foreach($menu_categories as $key=>$category)
										<li class="has-sub" ><a href="{{route('category-project',$category->id)}}">{{$category->cat_name}}</a>
											@php
												$sub_category = App\Models\Admin\Category::where('parent_cat',$category->id)->get();
											@endphp
											@if(count($sub_category) > 0)
												<ul>
													@foreach($sub_category as $key=>$sub_cat)
														<li><a href="{{route('category-project',$sub_cat->id)}}">{{$sub_cat->cat_name}}</a></li>
													@endforeach
												</ul>
											@endif
										</li>
									@endforeach
								</ul>
							</li>
							<li class="has-sub"><a href="#">Profile</a>
								<ul>
									@foreach($profiles as $key=>$profile)
										<li><a href="{{ route('profile-details',$profile->slug) }}">{{$profile->menu_name}}</a></li>
									@endforeach
								</ul>
							</li>
							<li><a href="{{route('team')}}">Teams</a></li>
							<li><a href="{{route('career')}}">Career</a></li>
							<li><a href="{{route('contact')}}">Contact</a></li>
						</ul>
					</nav>
				</div>
			</div>
		</div>
	</header>