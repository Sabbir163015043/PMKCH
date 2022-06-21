    @php
        $recent_posts = App\Models\Admin\Post::orderBy('id','DESC')->limit(6)->get();
		$profiles = App\Models\Backend\Profile::orderBy('id','DESC')->limit(5)->get();
    @endphp
    <footer class="footer-section">
		<div class="footer-top">
			<div class="container">
				<div class="row">
					<div class="col-lg-3 col-md-4 col-sm-6">
						<div class="footer-widget">
							<div class="footer-logo"><a href="{{route('home')}}"><img loading="lazy" class="footer-logo" src="{{ URL::to($website->logo2) }}" alt="Logo"></a></div>
							<p class="footer-desc">{{$website->description}}</p>
						</div>
					</div>
					<div class="col-lg-2 col-md-3 col-6">
						<div class="footer-widget">
							<h4 class="footer-title">Company Profile</h4>
							<ul class="links">
							@foreach($profiles as $key=>$profile)
								<li><a href="#">{{$profile->menu_name}}</a></li>
							@endforeach
						</div>
					</div>
					<div class="col-lg-2 col-md-3 col-6">
						<div class="footer-widget">
							<h4 class="footer-title">Company</h4>
							<ul class="links">
								<li><a href="{{route('about_us')}}">About us</a></li>
								<li><a href="{{route('service')}}">Service</a></li>
								<li><a href="{{route('career')}}">Career</a></li>
								<li><a href="{{route('contact')}}">Contact</a></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-2 col-md-3 col-6">
						<div class="footer-widget">
							<h4 class="footer-title">Get in Touch</h4>
							<div class="footer-address">
                                <ul>
                                    <li>
                                        <div class="footer-address-icon">
                                            <i class="bi bi-telephone-forward-fill"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p><a href="tel:{{$website->phone2}}">{{$website->phone2}}</a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="footer-address-icon">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p><a href="mailto:{{$website->email2}}">{{$website->email2}}</a></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="footer-address-icon">
                                        	<i class="bi bi-geo-alt-fill"></i>
                                        </div>
                                        <div class="footer-address-info">
                                            <p>{{$website->address}}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
						</div>
					</div>
					<div class="col-lg-3 col-md-4 col-sm-6">
						<div class="footer-widget">
							<h4 class="footer-title">Recent Works</h4>
							<ul class="gallery">
								@foreach($recent_posts as $key=>$post)
									<li><a class="item" href="{{ URL::to($post->image) }}"><img loading="lazy" src="{{ URL::to($post->image) }}" alt="Image"></a></li>
								@endforeach
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<div class="container">
				<div class="row">
					<div class="col-md-6 text-md-start text-center">
						<p class="mb-0">© 2022 <a href="{{route('home')}}" class="fw-bold" >Motion Architect</a>. All rights reserved.</p>
					</div>
					<div class="col-md-6 text-md-end text-center">
						<p class="mb-0">Designed & Developed by <a class="fw-bold" href="https://www.facebook.com/sa.bbir.562/">Sabbir Hossain</a></p>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- End Footer Section -->

	


	<button class="scrollTop"><span><i class='bx bx-chevron-up' ></i></span></button>