@php 
	$profiles = App\Models\Backend\Profile::orderBy('id','DESC')->limit(5)->get();
	$doctors_categories = App\Models\Admin\Category::where('parent_cat', null)->where('status',1)->orderBy('id', 'asc')->get();
@endphp
  	 <div class="header-top py-md-0 py-2">
        <div class="container">
            <div class="row g-1 align-items-center header-top-content">
                <div class="col-lg-6 col-sm-8">
                    <ul class="header-top-list flex-wrap">
                        <li class="me-3">
                            <a href="tel://+88{{$website->phone}}" class="header-top-link">
                                <span class="material-symbols-outlined text-md">settings_phone</span>
                                {{$website->phone}}
                            </a>
                        </li>
                        <li>
                            <a href="mailto://{{$website->email}}" class="header-top-link">
                                <span class="material-symbols-outlined text-md">mark_email_read</span>
                                {{$website->email}}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-4 d-lg-block d-none">
                    <ul class="text-center">
                        <li class="d-inline-flex gap-2 align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none">
                                <g clip-path="url(#clip0_4418_3876)">
                                    <path
                                        d="M15.7099 15.1798L12.6099 13.3298C12.0699 13.0098 11.6299 12.2398 11.6299 11.6098V7.50977"
                                        stroke="#fff" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M4 6C2.75 7.67 2 9.75 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2C10.57 2 9.2 2.3 7.97 2.85"
                                        stroke="#fff" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_4418_3876">
                                        <rect width="24" height="24" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                            {{$website->time}}
                        </li>
                    </ul>
                </div>
                <div class="col-md-3 d-md-block d-none">
                    <ul class="header-social">
						@php
							$social_icon = explode('|',$website->icon);
							$social_link = explode('|',$website->link);
						@endphp
						@foreach ($social_icon as $item=>$social_icon)
							<li class="social-item">
								<a class="social-link" href="@if (array_key_exists($item, $social_link)) {{ $social_link[$item]}} @endif" target="_blank" ><span class="icon"><i
											class="fab fa-{{ $social_icon }}"></i></span><span class="label"
										style="display: none; text-transform: capitalize; ">{{ $social_icon }}</span></a>
							</li>
						@endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header Top -->

    <header class="header">
        <div class="container h-100">
            <div class="d-flex align-items-center h-100 position-relative">
                <div class="flex-shrink-0 header-left">
                    <a href="{{route('home')}}" class="logo-link">
                        <img class="logo" src="{{ URL::to($website->logo) }}" height="45" alt="{{$website->title}}">
                    </a>
                </div>
                <div class="flex-grow-1 align-self-stretch header-nav-wrapper">
                    <nav class="header-nav d-lg-block d-none" id="header-nav">
                        <ul class="header-menu d-lg-flex justify-content-center">
                            <li class="menu-item">
                                <a href="{{route('home')}}" class="menu-link">Home</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('doctor')}}" class="menu-link">Doctors</a>
                                <ul class="submenu">
                                    <li class="submenu-item">
										@foreach($doctors_categories as $key=>$category)
                                        <a class="submenu-link" href="{{route('category-project',$category->id)}}">{{$category->cat_name}}</a>
										@endforeach
                                    </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('about_us')}}" class="menu-link">About</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('service')}}" class="menu-link">Service</a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">Gallery</a>
                                <ul class="submenu">
                                    <li class="submenu-item">
                                        <a class="submenu-link" href="{{route('image')}}">Photo Gallery</a>
                                        <a class="submenu-link" href="{{route('videos')}}">Video Gallery</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('career')}}" class="menu-link">Career</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('blog')}}" class="menu-link">News & Blogs</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{route('contact')}}" class="menu-link">Contact</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="flex-shrink-0 header-right align-self-stretch">
                    <div class="header-icons h-100">
                        <button type="button" class="btn btn-sm header-icon search-trigger h-100">
                            <!-- <svg width="19" height="19" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                fill="currentColor"> -->
                                <path
                                    d="M504.1 471l-134-134C399.1 301.5 415.1 256.8 415.1 208c0-114.9-93.13-208-208-208S-.0002 93.13-.0002 208S93.12 416 207.1 416c48.79 0 93.55-16.91 129-45.04l134 134C475.7 509.7 481.9 512 488 512s12.28-2.344 16.97-7.031C514.3 495.6 514.3 480.4 504.1 471zM48 208c0-88.22 71.78-160 160-160s160 71.78 160 160s-71.78 160-160 160S48 296.2 48 208z">
                                </path>
                            </svg>
                            <!-- <span class="ms-1 d-sm-inline-flex d-none">Search</span> -->
                        </button>
                        <div id="mobileNav"></div>
                    </div>
                </div>
            </div>
        </div>


        <div class="search-modal modal__content" style="display: none;">
            <div class="modal-overlay"></div>
            <div class="search-modal__content search-modal__content-bottom">
                <div class="search-modal__form">
                    <form action="#" method="GET" class="search search-modal__form">
                        <div class="field">
                            <input type="text" class="search__input form-control header__search_input" id="headerSearch"
                                name="query" placeholder="Search" autocorrect="off" autocomplete="off"
                                autocapitalize="off" spellcheck="false">
                            <label class="field__label" for="headerSearch">Search</label>
                            <button type="reset" class="btn reset__button hidden" aria-label="Clear search term">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="10" height="10"
                                    viewBox="0 0 768 768">
                                    <g id="icomoon-ignore"> </g>
                                    <path fill="currentColor"
                                        d="M655.499 167.165l-216.836 216.835 216.836 216.836-54.664 54.664-216.836-216.836-216.835 216.836-54.664-54.664 216.835-216.836-216.835-216.835 54.664-54.664 216.835 216.835 216.836-216.835z">
                                    </path>
                                </svg>
                            </button>
                            <button class="btn search__button" aria-label="Search">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    viewBox="0 0 640 640">
                                    <g id="icomoon-ignore"> </g>
                                    <path fill="currentColor"
                                        d="M404.926 446.51c-39.249 30.722-89.321 49.264-143.723 49.264-129.388 0-234.278-104.89-234.278-234.278s104.89-234.278 234.278-234.278c129.388 0 234.278 104.89 234.278 234.278 0 54.402-18.543 104.472-49.652 144.238l0.388-0.514 156.674 156.089-41.584 41.584-156.089-156.382zM261.43 437.14c97.041 0 175.71-78.667 175.71-175.71s-78.667-175.71-175.71-175.71v0c-97.041 0-175.71 78.667-175.71 175.71s78.667 175.71 175.71 175.71v0z">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
                <button type="button" class="btn search-modal__close-button modal__close-button" aria-label="Close">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 768 768">
                        <g id="icomoon-ignore"> </g>
                        <path fill="currentColor"
                            d="M768 77.314l-306.685 306.685 306.685 306.686-77.314 77.314-306.686-306.685-306.685 306.685-77.314-77.314 306.685-306.686-306.685-306.685 77.314-77.314 306.685 306.685 306.686-306.685z">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- End Search -->
    </header>
    <!-- End Header -->