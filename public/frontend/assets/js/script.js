$(document).ready(function(){

    //preloader
    $(window).on('load', function() {
        $("#pre-load").delay(1000).fadeOut(500);
    })

    $('#main-menu').meanmenu({
    	meanScreenWidth: "1024",
    	meanMenuContainer: '.header-section .bottom',
    	meanRevealPosition: "right",
    	meanMenuOpen: "<span></span>",
    	meanMenuClose: "<span></span>",
    	meanExpand: "",
    	meanContract: "",
    });

    $(".social li").hover(function(){
        $(this).find(".label").animate({
            width: "toggle"
        });
    });

	$('.arshigroup-slider').owlCarousel({
		items: 1,
		loop: true,
		autoplay: true,
		autoplayTimeout: 10000,
		smartSpeed: 700,
		nav: false,
		dots: true,
		navText: ['<i class="bi bi-chevron-left"></i>','<i class="bi bi-chevron-right"></i>']
	}); 

	$('.concern-carousel').owlCarousel({
		loop: true,
		autoplay: true,
		autoplayTimeout: 4000,
		smartSpeed: 700,
		nav: false,
		dots: true,
		responsive : {
		    0 : {
		    	items: 1
		    },
		    480 : {
		    	items: 1
		    },
		    768 : {
		    	items: 2
		    },
		    992 : {
		    	items: 3
		    }
		},
		navText: ['<i class="bi bi-chevron-left"></i>','<i class="bi bi-chevron-right"></i>']
	});
	$('.serv-carousel').owlCarousel({
		loop: true,
		autoplay: true,
		autoplayTimeout: 4000,
		smartSpeed: 700,
		nav: false,
		dots: true,
		responsive : {
		    0 : {
		    	items: 1
		    },
		    480 : {
		    	items: 1
		    },
		    768 : {
		    	items: 2
		    },
		    992 : {
		    	items: 3
		    }
		},
		navText: ['<i class="bi bi-chevron-left"></i>','<i class="bi bi-chevron-right"></i>']
	});

	$('.team-carousel').owlCarousel({
		loop: true,
		autoplay: true,
		autoplayTimeout: 4000,
		smartSpeed: 700,
		nav: false,
		dots: true,
		responsive: {
			0: {
				items: 1
			},
			480: {
				items: 1
			},
			575: {
				items: 2
			},
			991: {
				items: 4
			}
		}
	});

	$('.client-feedback-carousel, .interior-feedback-carousel').owlCarousel({
		loop: true,
		autoplay: true,
		autoplayTimeout: 4000,
		smartSpeed: 700,
		nav: false,
		dots: true,
		responsive: {
			0: {
				items: 1
			},
			575: {
				items: 2
			},
			991: {
				items: 2
			}
		}
	});

	$('.architect-slider').slick({
		dots: false,
		arrows: true,
		infinite: true,
		speed: 300,
		slidesToShow: 1,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 5000,
		prevArrow: '<button class="slide-arrow prev-arrow"><i class="bx bx-left-arrow-alt bx-fade-left"></i></button>',
		nextArrow: '<button class="slide-arrow next-arrow"><i class="bx bx-right-arrow-alt bx-fade-left"></i></button>',
	}).slickAnimation();

	$('.service-carousel').slick({
		dots: true,
		arrows: false,
		infinite: true,
		speed: 300,
		slidesToShow: 3,
		responsive: [
		    {
		      breakpoint: 1024,
		      settings: {
		        slidesToShow: 3
		      }
		    },
		    {
		      breakpoint: 600,
		      settings: {
		        slidesToShow: 2
		      }
		    },
		    {
		      breakpoint: 480,
		      settings: {
		        slidesToShow: 1
		      }
		    }
		  ],
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 8000,
	});

	$('.clients-carousel').slick({
		dots: true,
		rows: 2,
		arrows: false,
		infinite: true,
		speed: 300,
		slidesToShow: 4,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 2000,
	});

	$('.gallery-slider').slick({
		dots: true,
		arrows: false,
		infinite: true,
		speed: 400,
		slidesToShow: 1,
		autoplay: true,
		autoplaySpeed: 4000,
	});

	$('.video-gallery-carousel').slick({
		dots: true,
		arrows: false,
		infinite: true,
		speed: 400,
        slidesToShow: 4,
        slidesToScroll: 2,
		autoplay: true,
		autoplaySpeed: 4000,  
		responsive: [
		    {
		      breakpoint: 1024,
		      settings: {
		        slidesToShow: 4,
		        slidesToScroll: 2,
		      }
		    },
		    {
		      breakpoint: 600,
		      settings: {
		        slidesToShow: 3,
		        slidesToScroll: 1
		      }
		    },
		    {
		      breakpoint: 480,
		      settings: {
		        slidesToShow: 2,
		        slidesToScroll: 1
		      }
		    }
		  ]
	});

	$('.recent-works').slick({
		dots: true,
		arrows: false,
		infinite: true,
		speed: 400,
        slidesToShow: 3,
        slidesToScroll: 2,
		autoplay: true,
		autoplaySpeed: 4000,  
		responsive: [
		    {
		      breakpoint: 1200,
		      settings: {
		        slidesToShow: 3,
		        slidesToScroll: 2,
		      }
		    },
		    {
		      breakpoint: 1024,
		      settings: {
		        slidesToShow: 3,
		        slidesToScroll: 2,
		      }
		    },
		    {
		      breakpoint: 767,
		      settings: {
		        slidesToShow: 2,
		        slidesToScroll: 1
		      }
		    },
		    {
		      breakpoint: 575,
		      settings: {
		        slidesToShow: 1,
		        slidesToScroll: 1
		      }
		    }
		  ]
	});

	$('.architect-feedback-carousel').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 3000,
		dots: true,
		infinite: true,
		speed: 300,
		arrows: false,
		adaptiveHeight: true
	});

	$('.architect-clients-carousel').slick({
		slidesToShow: 8,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 2000,
		dots: false,
		infinite: true,
		speed: 300,
		arrows: false,
		adaptiveHeight: true,  
		responsive: [
			{
			  breakpoint: 1024,
			  settings: {
			    slidesToShow: 6,
			    slidesToScroll: 3,
			  }
			},
			{
			  breakpoint: 600,
			  settings: {
			    slidesToShow: 5,
			    slidesToScroll: 2
			  }
			},
			{
			  breakpoint: 480,
			  settings: {
			    slidesToShow: 3,
			    slidesToScroll: 1
			  }
			}
		]
	});

	$('.duplex-clients').slick({
		slidesToShow: 6,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 2000,
		dots: false,
		infinite: true,
		speed: 300,
		arrows: false,
		adaptiveHeight: true,  
		responsive: [
			{
			  breakpoint: 1024,
			  settings: {
			    slidesToShow: 5,
			    slidesToScroll: 3,
			  }
			},
			{
			  breakpoint: 600,
			  settings: {
			    slidesToShow: 4,
			    slidesToScroll: 2
			  }
			},
			{
			  breakpoint: 480,
			  settings: {
			    slidesToShow: 4,
			    slidesToScroll: 1
			  }
			}
		]
	});

	var containerEl = document.querySelector('.mix-filter');
	var mixer;

	if (containerEl) {
	    mixer = mixitup(containerEl, {
			load: {
		        filter: 'all'
		    }
	    });
	}

    $(window).on('scroll', function() {
            var scroll=$(window).scrollTop(); 
            if(scroll>=20) {
                $(".header-section .bottom").addClass("sticky");
                $(".scrollTop").fadeIn("100");
            }

            else {
                $(".header-section .bottom").removeClass("sticky");
                $(".scrollTop").fadeOut("100");
            }
        }
    );

    $(".scrollTop").click(function(){
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    });

	$('.video-btn').magnificPopup({
        type: 'iframe',
        mainClass: 'mfp-with-fade',
        removalDelay: 1000,
        midClick: true, 
        iframe: {
            markup: '<div class="mfp-iframe-scaler">'+ '<div class="mfp-close"></div>'+ '<iframe class="mfp-iframe" src="//about:blank" frameborder="0" allow="autoplay" allowfullscreen></iframe>'+ '</div>',
            patterns: {
                youtube: {
                    index: 'youtube.com/', 
                    id: 'v=', 
                    src: 'https://www.youtube.com/embed/%id%?autoplay=1'
                },
                vimeo: {
                    index: 'vimeo.com/',
                    id: '/',
                    src: 'https://player.vimeo.com/video/%id%?autoplay=1'
                },
                gmaps: {
                    index: '//maps.google.',
                    src: 'https:%id%&output=embed'
                }
            },
            srcAction: 'iframe_src',
        }
	});

	$('.image-link').magnificPopup({
	  type: 'image',
	  mainClass: 'mfp-with-zoom',
	  zoom: {
	    enabled: true,
	    duration: 300,
	    easing: 'ease-in-out',
	    opener: function(openerElement) {
	      return openerElement.is('img') ? openerElement : openerElement.find('img');
	    }
	  }

	});

	$('.mix-filter, .gallery').magnificPopup({
		type: 'image',
		delegate: 'a.item',
		gallery:{
			enabled:true
		}
	});

    $('.justify-gallery').justifiedGallery({
        rowHeight : 220,
        lastRow : 'nojustify',
        margins : 3
    });

    // Revolution Slider
	var RevSlider = function() {
	    "use strict";

	    // Revolution Slider
	    var handleRevSliderLayout3 = function() {
	        var tpj=jQuery,         
	        revapi9;
	        tpj(document).ready(function() {
	            if(tpj("#rev-slider3").revolution == undefined){
	                revslider_showDoubleJqueryError("#rev-slider3");
	            } else {
	                revapi9 = tpj("#rev-slider3").show().revolution({
	                    sliderType: "standard",
	                    jsFileLocation: "includes/rev-slider/js/",
	                    startwidth:1170,
	                    startheight:710,
	                    fullWidth:"on",
	                    dottedOverlay: "none",
	                    delay: 6000,
	                    navigation: {
	                        keyboardNavigation: "on",
	                        keyboard_direction: "horizontal",
	                        mouseScrollNavigation: "off",
	                        onHoverStop: "off",
	                        touch: {
	                            touchenabled: "on",
	                            swipe_threshold: 75,
	                            swipe_min_touches: 1,
	                            drag_block_vertical: false,
	                            swipe_direction: "horizontal"
	                        },
	                        arrows: {
	                            style: "gyges",
	                            enable: true,
	                            hide_onmobile: true,
	                            hide_under: 768,
	                            hide_onleave: true,
	                            tmp: '',
	                            left: {
	                                h_align: "left",
	                                v_align: "center",
	                                h_offset: 0,
	                                v_offset: 0
	                            },
	                            right: {
	                                h_align: "right",
	                                v_align: "center",
	                                h_offset: 0,
	                                v_offset: 0
	                            }
	                        },
	                        bullets: {
	                            enable: false,
	                        }
	                    },
	                    viewPort: {
	                        enable: true,
	                        outof: "pause",
	                        visible_area: "80%"
	                    },
	                    responsiveLevels: [1240,1024,778,480],
	                    gridwidth: [1240,1024,778,480],
	                    gridheight: [900,750,700,550],
	                    lazyType: "smart",
	                    parallax: {
	                        type: "scroll",
	                        origo: "enterpoint",
	                        speed: 400,
	                        levels: [5,10,15,20,25,30,35,40,45,50],
	                    },
	                    shadow: 0,
	                    spinner: "off",
	                    stopLoop: "off",
	                    stopAfterLoops: -1,
	                    stopAtSlide: -1,
	                    shuffle: "off",
	                    autoHeight: "off",
	                    fullScreenOffsetContainer: ".rev-slider-offset",
	                    hideThumbsOnMobile: "off",
	                    hideSliderAtLimit: 0,
	                    hideCaptionAtLimit: 0,
	                    hideAllCaptionAtLilmit: 0,
	                    debugMode: false,
	                    fallbacks: {
	                        simplifyAll: "off",
	                        nextSlideOnWindowFocus: "off",
	                        disableFocusListener: false,
	                    }
	                });
	            }
	        });
	    }
	    
	    return {
	        init: function() {
	            handleRevSliderLayout3(); // initial setup for revolution slider layout 3
	        }
	    }
	}();

	$(document).ready(function() {
	    RevSlider.init();
	});

	$('.duplex-testimonials').slick({
		slidesToShow: 1,
		dots: false,
		infinite: false,
		speed: 300,
		arrows: true,
		prevArrow: '<button class="slide-arrow prev-arrow"><i class="bi bi-arrow-left"></i></button>',
		nextArrow: '<button class="slide-arrow next-arrow"><i class="bi bi-arrow-right"></i></button>',
	});



    // Package Carousel
    $(".package-carousel").owlCarousel({
        autoplay: false,
        autoplayTimeout: 5000,
        smartSpeed: 600,
        nav: true,
        navText: ['<i class="bi bi-chevron-left"></i>','<i class="bi bi-chevron-right"></i>'],            
        loop: true,
        dots: false,
        responsive : {
            // breakpoint from 0 up
            0 : {
                items: 1
            },
            // breakpoint from 480 up
            576 : {
                items: 1
            },
            // breakpoint from 768 up
            768 : {
                items: 2
            }
        },
    });

    $(".event-carousel").owlCarousel({
        autoplay: true,
        autoplayTimeout: 5000,
        smartSpeed: 1000,
        center: true,
        nav: true,
        navText: ['<i class="bi bi-chevron-left"></i>','<i class="bi bi-chevron-right"></i>'],            
        loop: true,
        dots: false,
        responsive : {
            // breakpoint from 0 up
            0 : {
                items: 1
            },
            // breakpoint from 480 up
            768 : {
                items: 1,
                margin: 20
            },
            // breakpoint from 768 up
            992 : {
                items: 2,
                margin: 30
            }
        },
    });
});

