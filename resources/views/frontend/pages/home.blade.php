@extends('frontend.layouts.master')

@section('content')

<section class="rev_slider_wrapper fullwidthbanner-container rev-slider-section">
	    <div id="rev-slider3" class="rev_slider fullwidthabanner">
	        <ul>
                @foreach ($slider as $slider)
                    <li data-transition="random">
                        <!-- Main Image -->
                        <img src="{{ URL::to($slider->image) }}" alt="" data-bgposition="center center" data-no-retina>
                        <!-- Layers -->
                        <div class="sfb tp-caption tp-resizeme text-white font-family-heading text-shadow font-weight-600"
                            data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
                            data-y="['middle','middle','middle','middle']" data-voffset="['-52','-42','-32','-22']"
                            data-fontsize="['58','54','50','46']"
                            data-lineheight="['68','64','60','56']"
                            data-width="none"
                            data-height="none"
                            data-whitespace="nowrap"
                            data-transform_idle="o:1;" 
                            data-transform_in="o:0" 
                            data-transform_out="o:0" 
                            data-mask_in="x:0px;y:0px;"
                            data-mask_out="x:inherit;y:inherit;"
                            data-start="1500"
                            data-splitin="none"
                            data-splitout="none"
                            data-responsive_offset="on">
                            {{$slider->text}}
                        </div>
                        <div class="sfb tp-caption tp-resizeme text-white text-shadow"
                            data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
                            data-y="['middle','middle','middle','middle']" data-voffset="['66','76','86','96']"
                            data-fontsize="['18','16','16','16']"
                            data-lineheight="['30','30','30','28']"
                            data-width="none"
                            data-height="none"
                            data-whitespace="nowrap"
                            data-transform_idle="o:1;" 
                            data-transform_in="o:0" 
                            data-transform_out="o:0" 
                            data-start="1800"
                            data-splitin="none"
                            data-splitout="none"
                            data-responsive_offset="on"
                            data-lasttriggerstate="reset">
                            {{$slider->paragraph}}
                        </div>
                        <div class="sfb tp-caption"
                            data-x="['left','left','left','left']" data-hoffset="['30','30','30','30']"
                            data-y="['middle','middle','middle','middle']" data-voffset="['160','170','180','190']"
                            data-width="none"
                            data-height="none"
                            data-whitespace="nowrap"
                            data-transform_hover="o:1;rX:0;rY:0;rZ:0;z:0;s:300;e:Power1.easeInOut;"
                            data-style_hover="c:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);cursor:pointer;"
                            data-transform_idle="o:1;" 
                            data-transform_in="o:0" 
                            data-transform_out="o:0" 
                            data-mask_out="x:inherit;y:inherit;s:inherit;e:inherit;"
                            data-start="2100"
                            data-splitin="none"
                            data-splitout="none"
                            data-actions='[{"event":"click","action":"scrollbelow","offset":"20px"}]'
                            data-responsive="on">
                            <a href="{{route('contact')}}" class="duplex-primary-btn">Contact Us </a>
                        </div>
                    </li>
                @endforeach
	        </ul>
	        <div class="tp-bannertimer tp-bottom"></div>
	    </div>
	</section>
	<!-- End Rev Slider Section -->

	<section class="about-section section-padding bg-white">
		<div class="container">
			<div class="row align-items-center justify-content-center">
				<div class="col-lg-6 col-md-10 pe-lg-5">
					<div class="row">
						<div class="col-sm-6">
							<div class="single-feature-box">
                                <div class="icon">
									<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
										 viewBox="0 0 122.9 115.5" style="enable-background:new 0 0 122.9 115.5;" xml:space="preserve">
									<g>
										<path d="M36,68.8c0,0.8-0.7,1.4-1.4,1.4c-0.8,0-1.4-0.7-1.4-1.4V33.5H2.9v71.1h5c0.8,0,1.4,0.7,1.4,1.4c0,0.8-0.6,1.4-1.4,1.4H1.4
											c-0.8,0-1.4-0.7-1.4-1.4V32.7c0-0.6,0.2-1.1,0.6-1.5c0.4-0.4,0.9-0.6,1.5-0.6h31V2.5c0-0.7,0.3-1.3,0.7-1.8v0C34.3,0.3,35,0,35.7,0
											H87c0.7,0,1.3,0.3,1.8,0.7l0.1,0.1c0.4,0.4,0.6,1,0.6,1.7v28.1h31.2c0.6,0,1.1,0.2,1.5,0.6l0,0c0.4,0.4,0.6,0.9,0.6,1.5V106
											c0,0.8-0.7,1.4-1.4,1.4h-9.1c-0.8,0-1.4-0.7-1.4-1.4c0-0.8,0.7-1.4,1.4-1.4h7.7V33.5H89.5v34.9c0,0.8-0.7,1.4-1.4,1.4
											c-0.8,0-1.4-0.7-1.4-1.4V2.9H36V68.8L36,68.8z M97.2,68.5h15.9c0.1,0,0.2,0.1,0.2,0.2v4.7c0,0.1-0.1,0.2-0.2,0.2H97.2
											c-0.1,0-0.2-0.1-0.2-0.2v-4.7C96.9,68.6,97,68.5,97.2,68.5L97.2,68.5z M9.7,68.5h15.9c0.1,0,0.2,0.1,0.2,0.2v4.7
											c0,0.1-0.1,0.2-0.2,0.2H9.7c-0.1,0-0.2-0.1-0.2-0.2v-4.7C9.5,68.6,9.6,68.5,9.7,68.5L9.7,68.5z M42.5,8.5h37.7
											c0.6,0,1.2,0.5,1.2,1.1v12.3c0,0.6-0.5,1.1-1.2,1.1H42.5c-0.6,0-1.2-0.5-1.2-1.1V9.6C41.3,9,41.8,8.5,42.5,8.5L42.5,8.5z M97.4,105
											c-1.1-2.1-2.4-3.9-3.9-5.6c2.9,1.1,5.9,2.3,8.1,3.6c4,2.5,4.3,5.6,4.7,9.9H86.3c0,0,0-0.1,0-0.1l-0.4-3.1l1.4,1.2l7-6.1L97.4,105
											L97.4,105L97.4,105z M26.1,100.1l2.5,7.4l1.3-4.4l-0.6-0.7c-0.3-0.4-0.3-0.8-0.2-1.1c0.3-0.7,1-0.5,1.7-0.5c0.7,0,1.5-0.1,1.7,0.7
											c0.1,0.3,0,0.6-0.2,0.9l-0.6,0.7l1.3,4.4l2.3-7.4c0.3,0.3,0.8,0.6,1.3,0.8c-0.2,0.4-0.4,0.8-0.5,1.3c-0.4,1.1-0.6,2.4-0.8,3.8h0
											c0,0,0,0.1,0,0.1l-0.5,7.1H16.4c-1.1-0.1-1.7-0.7-1.8-1.6l0.4-3.9c0.1-1.4,0.5-2.5,1.1-3.3c0.4-0.6,0.9-1,1.5-1.3
											C19.5,101.9,24.4,101.6,26.1,100.1L26.1,100.1L26.1,100.1z M24.8,89.5c-0.3,0-0.4,0.1-0.6,0.2c-0.1,0.1-0.1,0.1-0.2,0.2
											c0,0.1-0.1,0.2-0.1,0.3c0,0.4,0.2,1,0.7,1.6l0,0l1.4,2.3c0.6,0.9,1.2,1.8,1.9,2.5c0.7,0.6,1.5,1.1,2.6,1.1c1.2,0,2.1-0.4,2.8-1.1
											c0.8-0.7,1.3-1.7,1.9-2.7l1.6-2.6c0.3-0.7,0.4-1.2,0.3-1.4c-0.1-0.1-0.3-0.2-0.8-0.1c-0.3,0.1-0.6,0-0.9-0.2l0.8-2.4
											c-2.9,0-4.9-0.5-7.3-2.1c-0.8-0.5-1-1.1-1.8-1c-0.6,0.1-1.1,0.4-1.5,0.8c-0.4,0.4-0.7,0.9-0.8,1.7l0.5,2.9
											C25.3,89.6,25.1,89.6,24.8,89.5L24.8,89.5L24.8,89.5z M37.5,88.8c0.3,0.1,0.6,0.3,0.8,0.6c0.2,0.5,0.2,1.2-0.3,2.2l0,0
											c0,0,0,0,0,0.1l-1.6,2.7c-0.6,1-1.3,2.1-2.1,2.9c-0.9,0.8-2,1.4-3.5,1.4c-1.4,0-2.5-0.5-3.3-1.3c-0.8-0.8-1.5-1.7-2-2.7l-1.4-2.3
											c-0.5-0.8-0.8-1.5-0.8-2.1c0-0.3,0-0.6,0.1-0.8c0.1-0.2,0.3-0.4,0.5-0.6c0.1-0.1,0.2-0.1,0.4-0.2c-0.1-1.2-0.1-2.7-0.1-3.9
											c0-0.3,0.1-0.6,0.2-0.9c0.4-1.3,1.3-2.3,2.4-3c0.4-0.3,0.8-0.5,1.3-0.6c2.7-1,6.3-0.4,8.3,1.6c0.8,0.8,1.3,2,1.4,3.5L37.5,88.8
											L37.5,88.8L37.5,88.8z M51.7,78.9c-0.3,0-0.6,0.1-0.7,0.2c-0.1,0.1-0.2,0.2-0.3,0.3c-0.1,0.1-0.1,0.3-0.1,0.5c0,0.6,0.3,1.4,1,2.4
											l0,0l0,0l2.1,3.4c0.8,1.3,1.7,2.7,2.8,3.7c1,0.9,2.3,1.6,4,1.6c1.8,0,3.1-0.7,4.2-1.7c1.1-1.1,2-2.5,2.9-3.9l2.4-3.9
											c0.5-1.1,0.6-1.8,0.5-2.1c-0.1-0.2-0.5-0.3-1.2-0.2c-0.1,0-0.1,0-0.2,0c-0.3,0-0.6-0.1-0.9-0.2l1.1-3.6c-4.3-0.1-7.3-0.8-10.8-3.1
											c-1.2-0.7-1.5-1.6-2.7-1.5C54.8,71,54,71.4,53.4,72c-0.6,0.6-1,1.4-1.3,2.5l0.8,4.3C52.5,79,52.1,79,51.7,78.9L51.7,78.9L51.7,78.9
											z M53.6,94.6l3.8,11.1l1.9-6.6l-0.9-1c-0.4-0.6-0.5-1.2-0.3-1.6c0.5-1,1.5-0.8,2.5-0.8c1,0,2.3-0.2,2.6,1.1c0.1,0.4,0,0.9-0.3,1.3
											l-0.9,1l1.9,6.6l3.4-11.1c2.5,2.2,8.8,2.7,11.5,4.2c0.7,0.4,1.4,0.9,2,1.6c0-0.1,0-0.2,0.1-0.2c0.3-0.6,0.9-0.5,1.5-0.5
											c0.6,0,1.4-0.1,1.6,0.7c0.1,0.3,0,0.5-0.2,0.8l-0.6,0.6l1.1,3.9l-1.4,1.2l0.5,6.3c-0.1,1.5-1,2.3-2.6,2.4H40.2
											c-1.6-0.1-2.5-1-2.6-2.4l0.6-7.4c0.2-2.1,0.7-3.7,1.7-5c0.6-0.8,1.4-1.4,2.3-1.9C44.8,97.3,51.2,96.8,53.6,94.6L53.6,94.6
											L53.6,94.6z M70.6,77.8c0.5,0.2,0.9,0.4,1.1,0.9c0.4,0.7,0.2,1.8-0.4,3.3l0,0c0,0,0,0.1,0,0.1l-2.4,4c-0.9,1.5-1.9,3.1-3.2,4.3
											c-1.3,1.2-3,2.1-5.2,2.1c-2.1,0-3.7-0.8-5-2c-1.2-1.1-2.2-2.6-3.1-4L50.3,83c-0.8-1.2-1.2-2.3-1.2-3.1c0-0.4,0.1-0.8,0.2-1.2
											c0.2-0.4,0.4-0.7,0.8-0.9c0.2-0.1,0.4-0.2,0.6-0.3c-0.1-1.8-0.2-4-0.1-5.9c0-0.5,0.1-0.9,0.3-1.4c0.5-1.9,1.9-3.5,3.6-4.5
											c0.6-0.4,1.2-0.7,1.9-0.9c4-1.5,9.4-0.7,12.3,2.4c1.2,1.3,1.9,2.9,2.1,5.2L70.6,77.8L70.6,77.8L70.6,77.8z M77.9,96.1l1.9-0.1
											l1.6,0c-1.8-5.6-1.2-10.7,3.1-15c0.7,2.4,2.4,4.3,5.2,5.8c1.3,1,2.6,2.2,3.9,3.6c0.2-0.9-0.6-2-1.7-3.2c0.9,0.5,1.8,1.1,2.4,2.4
											c0.7,1.5,0.7,2.7,0.5,4.3c-0.1,0.7-0.3,1.4-0.6,2.1h2.6c2.7-5.8,1-14.4-4.6-18.1c-1.7-1.1-2.9-1.1-4.9-1.1c-2.3,0-3.4,0.1-5.4,1.4
											c-2.9,1.9-4.7,5.2-5.4,9.8C76.4,90.3,76.3,94.3,77.9,96.1L77.9,96.1L77.9,96.1z M97.2,58.3h15.9c0.1,0,0.2,0.1,0.2,0.2v4.7
											c0,0.1-0.1,0.2-0.2,0.2H97.2c-0.1,0-0.2-0.1-0.2-0.2v-4.7C96.9,58.3,97,58.3,97.2,58.3L97.2,58.3z M97.2,48h15.9
											c0.1,0,0.2,0.1,0.2,0.2v4.7c0,0.1-0.1,0.2-0.2,0.2H97.2c-0.1,0-0.2-0.1-0.2-0.2v-4.7C96.9,48.1,97,48,97.2,48L97.2,48z M9.7,58.3
											h15.9c0.1,0,0.2,0.1,0.2,0.2v4.7c0,0.1-0.1,0.2-0.2,0.2H9.7c-0.1,0-0.2-0.1-0.2-0.2v-4.7C9.5,58.3,9.6,58.3,9.7,58.3L9.7,58.3z
											 M9.7,48h15.9c0.1,0,0.2,0.1,0.2,0.2v4.7c0,0.1-0.1,0.2-0.2,0.2H9.7c-0.1,0-0.2-0.1-0.2-0.2v-4.7C9.5,48.1,9.6,48,9.7,48L9.7,48z
											 M71.7,49.1h8.5c0.1,0,0.2,0.1,0.2,0.2v8.5c0,0.1-0.1,0.2-0.2,0.2h-8.5c-0.1,0-0.2-0.1-0.2-0.2v-8.5C71.4,49.2,71.5,49.1,71.7,49.1
											L71.7,49.1z M57.1,49.1h8.5c0.1,0,0.2,0.1,0.2,0.2v8.5c0,0.1-0.1,0.2-0.2,0.2h-8.5c-0.1,0-0.2-0.1-0.2-0.2v-8.5
											C56.8,49.2,57,49.1,57.1,49.1L57.1,49.1z M42.5,49.1H51c0.1,0,0.2,0.1,0.2,0.2v8.5c0,0.1-0.1,0.2-0.2,0.2h-8.5
											c-0.1,0-0.2-0.1-0.2-0.2v-8.5C42.3,49.2,42.4,49.1,42.5,49.1L42.5,49.1z M71.7,32.6h8.5c0.1,0,0.2,0.1,0.2,0.2v8.5
											c0,0.1-0.1,0.2-0.2,0.2h-8.5c-0.1,0-0.2-0.1-0.2-0.2v-8.5C71.4,32.7,71.5,32.6,71.7,32.6L71.7,32.6z M57.1,32.6h8.5
											c0.1,0,0.2,0.1,0.2,0.2v8.5c0,0.1-0.1,0.2-0.2,0.2h-8.5c-0.1,0-0.2-0.1-0.2-0.2v-8.5C56.8,32.7,57,32.6,57.1,32.6L57.1,32.6z
											 M42.5,32.6H51c0.1,0,0.2,0.1,0.2,0.2v8.5c0,0.1-0.1,0.2-0.2,0.2h-8.5c-0.1,0-0.2-0.1-0.2-0.2v-8.5C42.3,32.7,42.4,32.6,42.5,32.6
											L42.5,32.6z"/>
									</g>
									</svg>
                                </div>
                                <h4><a href="#">{{$about->title}}</a></h4>
                                <p>
                                {{$about->short_description}}
                                </p>
                            </div>
						</div>
						<div class="col-sm-6">
							<div class="single-feature-box responsive-margin p-0">
								<img src="{{ URL::to($about->image) }}" alt="About Image">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="single-feature-box responsive-margin-minus p-0">
								<img src="{{ URL::to($about->image_two) }}" alt="About Image">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="single-feature-box dark">
                                <div class="icon">
									<svg version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
										 viewBox="0 0 122.9 109.4" style="enable-background:new 0 0 122.9 109.4;" xml:space="preserve">
										<g>
											<path d="M112.3,107.5c0,1-0.8,1.8-1.8,1.8H11.9c-1,0-1.8-0.8-1.8-1.8V51.7c-2.1,0.8-4,0.8-5.6,0.3c-1.3-0.4-2.3-1.2-3.1-2.2
												c-0.8-1-1.3-2.2-1.4-3.5c-0.2-2,0.4-4.3,2.1-6.5l0,0c0.1-0.1,0.2-0.2,0.3-0.3L60,0.5c0.7-0.6,1.7-0.7,2.4-0.1l57.7,39l0,0
												c0.1,0.1,0.2,0.1,0.2,0.2c2.3,2.5,2.9,5.3,2.3,7.6c-0.3,1.2-0.8,2.2-1.6,3c-0.8,0.9-1.7,1.5-2.8,1.9c-1.8,0.6-3.8,0.6-6-0.4
												C112.3,67.4,112.3,91.9,112.3,107.5L112.3,107.5L112.3,107.5z M45.3,36.3h32.2V58H45.3V36.3L45.3,36.3L45.3,36.3z M56.3,42.2
												c0.9,0,1.7,0.8,1.7,1.7s-0.8,1.7-1.7,1.7s-1.7-0.8-1.7-1.7C54.6,43,55.3,42.2,56.3,42.2L56.3,42.2L56.3,42.2z M63.4,49.5l3.8-5.8
												l3.6,9.1H53.2v-1.1l1.4-0.1l1.4-3.4l1.1,2.5h2.1l1.8-4.7L63.4,49.5L63.4,49.5L63.4,49.5z M47.3,38.6h28.4v17.2H47.3V38.6L47.3,38.6
												z M60.9,74.7c0,0,0.1,0,0.1,0c2.2-1.7,5.3-1,6.8,2.6h0c-2.9,2.4-4.9,5.1-5.7,8H58L60.9,74.7L60.9,74.7L60.9,74.7z M75.3,81.4
												c0.3,3-2.7,5.6-5.4,4.8c-0.4,0.7-0.7,1.5-0.9,2.5c-0.5,2.3-0.4,1.6-0.1,3.9c0.3,3,0,5.1-2,5.9v1.2H27.7v-1.2
												c-1.5-0.5-2.2-2-1.9-4.4c0.5-4.6,0.2-6-1-7.7c-2,0.1-3.5-0.4-4.4-1.4c-1.9-2.1-1.3-5.1,1-6.6c0.5-0.3,1-0.5,1.7-0.7
												c5-1.1,7.7,4.1,9,8.1l13.1,0.3c0.9,0.1,1.5,0.5,1.8,1.1c0.3-0.5,0.9-0.9,1.6-1.1c4.1-0.2,7,0.4,10,0.4h3.5c0.7,0,1.1-0.3,1.2-0.9
												c0.9-2.7,4-8.1,7.3-8C72.7,77.6,74.8,79,75.3,81.4L75.3,81.4L75.3,81.4z M27.1,76.9L27.1,76.9c1.3-2.9,3.4-3.7,6.2-2.7l3,10.3h-3.3
												C31.6,81.5,30.6,78.3,27.1,76.9L27.1,76.9L27.1,76.9z M34.6,74.3C34.6,74.3,34.7,74.2,34.6,74.3c1.2-2.7,4.3-3.4,6.8-2.3
												c0,0,0,0,0,0L42,85.2h-4.3L34.6,74.3L34.6,74.3L34.6,74.3z M42.7,71.7c0.8-3.4,8.5-2.7,9.2-0.4c0.1,0-0.8,12.4-0.9,13.8h-1.1
												c-1.8,0-3.4,0-5.2,0h-1.4L42.7,71.7L42.7,71.7L42.7,71.7L42.7,71.7z M52.9,72.3C52.9,72.3,53,72.3,52.9,72.3
												c2.9-1.5,6.7-0.4,7.1,1.5l-0.2,0.1l-3,11.3h-4.5L52.9,72.3L52.9,72.3L52.9,72.3z M92.8,77.9v18.3h3.7c0.6,0,1,0.7,1,1.2
												s-0.5,1.2-1,1.2H86.3c-0.6,0-1-0.7-1-1.2s0.5-1.2,1-1.2H90V77.9H92.8L92.8,77.9z M86.1,64h10.6l3.1,12.3H83L86.1,64L86.1,64
												L86.1,64z M107.7,104.7V49.6c0-0.1,0-0.2,0-0.3L61.6,18.6l-47,30.7c0,0.2,0.1,0.3,0.1,0.5v55C45.7,104.7,76.7,104.7,107.7,104.7
												L107.7,104.7L107.7,104.7z"/>
										</g>
									</svg>
                                </div>
                                <h4><a href="#">{{$about->title_two}}</a></h4>
                                <p>
                                    {{$about->short_description_two}}
                                </p>
                            </div>
						</div>
					</div>	
				</div>
				<div class="col-lg-6 col-md-8 col-sm-10 mt-lg-0 mt-sm-5 mt-4">
					<h2 class="section-title text-center">{{$about->main_title}} <span>About Us</span></h2>
					<p class="desc mb-4">{!! Str::limit($about->long_description,2500) !!}</p> <br>
					
					<a href="{{route('about_us')}}" class="duplex-primary-btn">Read More</a>
				</div>
			</div>
			<div class="about-right-bottom">
	            <div class="about-bottom-img">
	                <img src="assets/images/gallery/about-bg.jpg" alt="">
	            </div>
	        </div>
		</div>
	</section>
	<!-- End About Section -->
	
	<section class="sister-concern-section section-padding bg-lite">
		<div class="container">
			<h2 class="section-title text-center">Our Services <span>Services</span></h2>
			<div class="concern-carousel owl-carousel">
                @foreach ($services as $key=> $service)
                    <div class="single-item">
                        <div class="single-concern">
                            <figure><a href="#"><img loading="lazy" src="{{asset($service->image)}}" alt="Sister Concern"></a></figure>
                            <h4 class="item-title"><a href="#">{{$service->title}}</a></h4>
                            <p class="exerp">{{$service->details}}</p>
                        </div>
                    </div>
                @endforeach                
			</div>
		</div>
	</section>
	
	<section class="service-section section-padding mt-sm-5 mt-4 bg-white">
		<div class="group">
			<div class="container">
				<h2 class="section-title text-center">Our Recent Project <span>Our Most Populer Project</span></h2>
				<div class="controls text-center">   
				<button type="button" class="control mixitup-control-active" data-filter="all">All Work</button>
					@foreach ($categorys as $key =>$category)
						<button type="button" class="control " data-filter=".cat_1{{$category->slug}}">{{$category->cat_name}}</button>
					@endforeach
				</div>
				<div class="row mix-filter">
					@foreach ($categorys as $P_key =>$category)
						@php 
							$posts = App\Models\Admin\Post::where('cat_id',$category->id)->limit(8)->get();
						@endphp
						@if($posts->count()>0)  
							@foreach ($posts as $key =>$post)
							<div class="col-lg-3 col-md-4 col-sm-6 mix p-1 cat_1{{$category->slug}}">
								<figure>
									<img src="{{asset($post->image)}}" alt="Service Image">
									<figcaption>
										<div class="feature-content">
											<h4>{{$post->title}}</h4>
											<p>{{$post->short_description}}</p>
										</div>
										<a href="#"><i class="bi bi-arrow-right"></i> <span>explore more</span> </a>
									</figcaption>
								</figure>
							</div>
							@endforeach 
						@endif                     
					@endforeach
				</div>
			</div>
		</div>
	</section>
    
	
	<!-- End Service Section -->

	
	<section class="client-feedback-section section-padding bg-lite">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 mb-lg-0 mb-4">
					<h2 class="section-title text-center">Our Clients Feadback <span>Testimonial</span></h2>
					<div class="client-feedback-carousel owl-carousel">
                        @foreach ($client_review as $key =>$review)
                            <div class="single-item">
                                <div class="testimonial-card">
                                    <div class="paragraph-text">
                                        <p class="desc">{{$review->description}}</p>
                                    </div>
                                    <div class="testimonial-author">
                                        <figure class="testimonial-image">
                                            <img src="{{asset($review->image)}}" alt="File not found">
                                        </figure>
                                        <div class="testimonial-text">
                                            <h5 class="testimonial-name">{{$review->title}}</h5>
                                            <span class="testimonial-bio">{{$review->address}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
					</div>
				</div>
				<div class="col-lg-5">
					<h2 class="section-title text-center">Our Clients <span>Clients</span></h2>
					<div class="clients-carousel">
                        @foreach ($client_image as $key =>$client)
                            <div class="single-item">
                                <div class="single-client">
                                    <img loading="lazy" src="{{asset($client->image)}}" alt="Client">
                                </div>
                            </div>
                        @endforeach
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Team Clients Section -->
	
	<section class="team-section section-padding bg-white">
		<div class="container">
			<h2 class="section-title text-center">Our Management <span>Team Member</span></h2>
			<div class="team-carousel owl-carousel">
                @foreach ($teams as $key =>$team)
                    <div class="single-item">
                        <div class="single-team">
                            <figure>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#quick-view"><img loading="lazy" src="{{asset($team->image)}}" alt="Team Member"></a>
                            </figure>
                            <h4 class="item-title"><a href="#" data-bs-toggle="modal" data-bs-target="#quick-view">{{$team->name}}</a></h4>
                            <p class="designation">{{$team->designation}}</p>
                            <p class="desc">{!! Str::limit($team->details,220) !!}</p>
                            <a href="#" class="view-btn" data-bs-toggle="modal" data-bs-target="#quick-view_{{$key}}">View Details</a>
                        </div>
                    </div>
                @endforeach
			</div>
		</div>
	</section>
	<!-- End Team Section -->

	<section class="section-padding bg-lite interior">
		<div class="video-gallery-section">
			<div class="container">
			<h2 class="section-title text-center">Video Gallery <span>Videos</span></h2>
				<p class="desc limit-width text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Deserunt
					dolor amet inventore eveniet autem sint explicabo, eum, similique magnam maiores molestias voluptatem,
					quae. Voluptatum consequuntur doloremque quod ipsum, rerum nesciunt.</p>
				<div class="video-gallery-carousel">
                    @foreach ($videos as $key =>$video)
                        <div class="single-item">
                            <div class="video-wrapper">
                                <a href="https://www.youtube.com/watch?v={{$video->link}}" class="block-link video-btn"></a>
                                <img loading="lazy" src="{{asset($video->image)}}" alt="Video">
                                <div class="contents">
                                    <h6 class="title">{{$video->title}}</h6>
                                    <div class="icon"><i class='bx bx-play bx-tada'></i></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
				</div>
			</div>
		</div>
	</section>
	
    @if($blogs->count() > 0)
        <section class="blog-section section-padding bg-lite">
            <div class="container">
                <h2 class="section-title text-center">Our Latest Blogs <span>Blogs</span></h2>
                <div class="row">
                    @foreach($blogs as $key=>$blog)
                        <div class="col-md-4">
                            <!-- Blog Post -->
                            <div class="blog-post">
                                
                                <!-- Img -->
                                <a href="{{ route('blog-details',$blog->slug) }}" class="post-img">
                                    <img src="{{ URL::to($blog->image) }}" alt="Blog Image">
                                </a>
                                
                                <!-- Content -->
                                <div class="post-content">
                                    <h3>{{$blog->title}}</h3>
                                    <p>{!! Str::limit($blog->short_description,100) !!} </p>
                                    <a href="{{ route('blog-details',$blog->slug) }}" class="read-more">Read More <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- Blog Post / End -->
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif 


	<section class="clients-section">
		<div class="container">
			<div class="duplex-clients">
                @foreach($partners as $key=>$partner)
                    <div class="single-client">
                        <img src="{{ URL::to($partner->image) }}" alt="Client Logo">
                    </div>
			    @endforeach	
			</div>
		</div>
	</section>

<!-- Modal -->
	@foreach($teams as $key=>$team)
		<!-- Modal -->
		<div class="modal fade" id="quick-view_{{$key}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<ul class="social">
							@php
							$social_icon = explode('|',$team->icon);
							$social_link = explode('|',$team->link);
							@endphp
							@foreach ($social_icon as $item=>$social_icon)
							<li><a href="@if (array_key_exists($item, $social_link)) {{ $social_link[$item]}} @endif">
								<span class="label">{{$social_icon}}</span><i class='bx bxl-{{ $social_icon }}' ></i></a></li>
							@endforeach
						</ul>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x"></i></button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-sm-4 mb-4">
								<figure>
									<img loading="lazy" src="{{ URL::to($team->image) }}" alt="Team Member">
								</figure>
							</div>
							<div class="col-sm-8">
								<h5 class="modal-title" id="exampleModalLabel">{{$team->name}}</h5>
								<p class="designation">{{$team->designation}}</p>
								<p class="desc">{!! $team->details !!}</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endforeach
@endsection
