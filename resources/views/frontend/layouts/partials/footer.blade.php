    @php        
		$informations = App\Models\Information::orderBy('id','DESC')->limit(4)->get();
    @endphp
    
    <footer class="footer-section">
        <div class="container">
            <div class="footer-middle">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <h3 class="h5 widget-title">Contact us</h3>
                        <div class="textwidget">
                            <ul class="footer-contact-list">
                                <li>
                                    <span class="footer-contact-icon">
                                        <i class="fa fa-map-marker-alt"></i>
                                    </span>
                                    <div class="flex-grow-1">
                                        {{$website->address}}
                                    </div>
                                </li>
                                <li>
                                    <span class="footer-contact-icon">
                                        <i class="far fa-envelope"></i>
                                    </span>
                                    <a href="mailto://{{$website->email2}}">{{$website->email2}}</a>
                                </li>
                                <li style="padding-left: 45px;">
                                    <a href="#" target="_blank" title="Contact Centre">
                                        <img src="{{ URL::to($website->logo2) }}"
                                            width="100" height="37">
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6">
                        <h3 class="h5 widget-title">Terms & Condition</h3>
                        <ul class="footer-links">
                            @foreach ($informations as $key=> $information)
                            <li><a class="footer-link" href="{{ route('condition',$information->slug) }}">{{$information->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6">
                        <h3 class="h5 widget-title">Sister Concern</h3>
                        <ul class="footer-links">
                            <li><a class="footer-link" href="#">Palli Mongal Karmosuchi</a></li>
                            <li><a class="footer-link" href="#">PMK Nursing Collage</a></li>
                            <li><a class="footer-link" href="#">Mamata Palli Resort</a></li>
                            <li><a class="footer-link" href="#">PMK Tissue Lab</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <h3 class="h5 widget-title">Useful Link</h3>
                        <ul class="footer-links">
                            <li><a class="footer-link" href="{{route('career')}}">Career</a></li>
                            <li><a class="footer-link" href="{{route('doctor')}}">Doctor List</a></li>
                            <li><a class="footer-link" href="{{route('image')}}">Image Gallery</a></li>
                            <li><a class="footer-link" href="{{route('videos')}}">Video Gallery</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row g-2 align-items-center">
                    <div class="col-md-8">
                        <p class="mb-0 text-md-start text-center">Copyright © 2025 PMK Hospital, All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->


 <button class="scrollTop hov-shadow-md" type="button"><i class="fas fa-arrow-up"></i></button>
