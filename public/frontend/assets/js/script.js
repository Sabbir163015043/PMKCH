$(document).ready(function () {
    $(".carousel").not(".slick-initialized").each(function () {
        var $this = $(this);

        var slidesPerViewXs = $this.data("xs-items");
        var slidesPerViewSm = $this.data("sm-items");
        var slidesPerViewMd = $this.data("md-items");
        var slidesPerViewLg = $this.data("lg-items");
        var slidesPerViewXl = $this.data("xl-items");
        var slidesPerView = $this.data("items");

        var slidesCenterMode = $this.data("center");
        var slidesArrows = $this.data("arrows");
        var slidesDots = $this.data("dots");
        var slidesRows = $this.data("rows");
        var slidesAutoplay = $this.data("autoplay");
        var slidesFade = $this.data("fade");
        var asNavFor = $this.data("nav-for");
        var infinite = $this.data("infinite");
        var focusOnSelect = $this.data("focus-select");
        var adaptiveHeight = $this.data("auto-height");
        var centerPadding = $this.data("center-padding");


        var vertical = $this.data("vertical");
        var verticalXs = $this.data("vertical-xs");
        var verticalSm = $this.data("vertical-sm");
        var verticalMd = $this.data("vertical-md");
        var verticalLg = $this.data("vertical-lg");
        var verticalXl = $this.data("vertical-xl");

        var timeout = $this.data("timeout");
        timeout = !timeout ? 3000 : timeout;

        var slidescroll = $this.data("slidescroll");
        slidescroll = !slidescroll ? 1 : slidescroll;

        var variable_Width = $this.data("variable-width");
        variable_Width = !variable_Width ? false : variable_Width;

        slidesPerView = !slidesPerView ? 1 : slidesPerView;
        slidesPerViewXl = !slidesPerViewXl ? slidesPerView : slidesPerViewXl;
        slidesPerViewLg = !slidesPerViewLg ? slidesPerViewXl : slidesPerViewLg;
        slidesPerViewMd = !slidesPerViewMd ? slidesPerViewLg : slidesPerViewMd;
        slidesPerViewSm = !slidesPerViewSm ? slidesPerViewMd : slidesPerViewSm;
        slidesPerViewXs = !slidesPerViewXs ? slidesPerViewSm : slidesPerViewXs;


        vertical = !vertical ? false : vertical;
        verticalXl = (typeof verticalXl == 'undefined') ? vertical : verticalXl;
        verticalLg = (typeof verticalLg == 'undefined') ? verticalXl : verticalLg;
        verticalMd = (typeof verticalMd == 'undefined') ? verticalLg : verticalMd;
        verticalSm = (typeof verticalSm == 'undefined') ? verticalMd : verticalSm;
        verticalXs = (typeof verticalXs == 'undefined') ? verticalSm : verticalXs;


        slidesCenterMode = !slidesCenterMode ? false : slidesCenterMode;
        slidesArrows = !slidesArrows ? false : slidesArrows;
        slidesDots = !slidesDots ? false : slidesDots;
        slidesRows = !slidesRows ? 1 : slidesRows;
        slidesAutoplay = !slidesAutoplay ? false : slidesAutoplay;
        slidesFade = !slidesFade ? false : slidesFade;
        asNavFor = !asNavFor ? null : asNavFor;
        infinite = !infinite ? false : infinite;
        focusOnSelect = !focusOnSelect ? false : focusOnSelect;
        adaptiveHeight = !adaptiveHeight ? false : adaptiveHeight;


        var slidesRtl = ($("html").attr("dir") === "rtl" && !vertical) ? true : false;
        var slidesRtlXL = ($("html").attr("dir") === "rtl" && !verticalXl) ? true : false;
        var slidesRtlLg = ($("html").attr("dir") === "rtl" && !verticalLg) ? true : false;
        var slidesRtlMd = ($("html").attr("dir") === "rtl" && !verticalMd) ? true : false;
        var slidesRtlSm = ($("html").attr("dir") === "rtl" && !verticalSm) ? true : false;
        var slidesRtlXs = ($("html").attr("dir") === "rtl" && !verticalXs) ? true : false;

        $this.slick({
            slidesToShow: slidesPerView,
            autoplay: slidesAutoplay,
            dots: slidesDots,
            arrows: slidesArrows,
            infinite: infinite,
            vertical: vertical,
            rtl: slidesRtl,
            rows: slidesRows,
            centerPadding: centerPadding,
            centerMode: slidesCenterMode,
            fade: slidesFade,
            asNavFor: asNavFor,
            focusOnSelect: focusOnSelect,
            adaptiveHeight: adaptiveHeight,
            slidesToScroll: slidescroll,
            autoplaySpeed: timeout,
            variableWidth: variable_Width,
            cssEase: 'ease-in-out',
            prevArrow: `<button type="button" class="btn slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="9" height="10" viewBox="0 0 9 10" fill="none">
                        <path d="M9 7.68983L9 9.48305H7.42353L2.40675 4.46218V9.5L0 9.5L0 1.64416L1.37283 0.5L8.89836 0.5V2.82257L4.13568 2.82257L9 7.68983Z" fill="currentcolor"></path>
                        </svg></button>`,
            nextArrow: `<button type="button" class="btn slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="9" height="10" viewBox="0 0 11 11" fill="none">
                        <path d="M0 8.78757V10.9793H1.9268L8.05841 4.84267V11H11V1.39841L9.32209 0H0.124223V2.8387H5.94528L0 8.78757Z" fill="currentcolor"></path>
                        </svg></button>`,
            responsive: [{
                breakpoint: 1500,
                settings: {
                    slidesToShow: slidesPerViewXl,
                    vertical: verticalXl,
                    rtl: slidesRtlXL,
                },
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: slidesPerViewLg,
                    vertical: verticalLg,
                    rtl: slidesRtlLg,
                },
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: slidesPerViewMd,
                    vertical: verticalMd,
                    rtl: slidesRtlMd,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: slidesPerViewSm,
                    vertical: verticalSm,
                    rtl: slidesRtlSm,
                },
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: slidesPerViewXs,
                    vertical: verticalXs,
                    rtl: slidesRtlXs,
                },
            },
            ],
        });
    });

    let lastScrollTop = 0;
    $(window).scroll(function () {
        let currentScroll = $(this).scrollTop();

        if (currentScroll < 100) {
            $(".scrollTop").fadeOut();
            $(".header").removeClass("sticky");
        } else {
            $(".header").addClass("sticky");
            $(".scrollTop").fadeIn();
        }

        $(".search-modal").hide();
        $('.search-trigger').removeClass('active');

        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });

    $(".scrollTop").click(function (e) {
        e.preventDefault();
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    });

    $(document).on('click', '.search-modal__close-button', function () {
        $('.search-modal').hide();
        $('.search-trigger').removeClass('active');
    });
    $(document).on('click', '.search-trigger', function (e) {
        e.preventDefault();
        $('.search-modal').toggle();
        $('.header__search_input').focus();
        $('.search-trigger').toggleClass('active');
    });
    $(document).on('click', '.reset__button', function () {
        $('.header__search_input').focus();
        $('.reset__button').addClass('hidden');
    });

    $(document).on('click', '.modal-overlay', function (e) {
        $(".search-modal").hide();
        $('.search-trigger').removeClass('active');
    });

    $(document).on('keyup change', '.header__search_input', function () {
        var val = $(this).val();
        if (val == '') {
            $('.reset__button').addClass('hidden');
        } else {
            $('.reset__button').removeClass('hidden');
        }
    });

    // Mean Menu JS
    $('#header-nav').meanmenu({
        meanMenuOpen: `<svg version="1.1" xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 0 640 640">
                            <g id="icomoon-ignore"> </g>
                            <path fill="currentColor"
                                d="M0 96h640v64h-640v-64zM0 224h640v64h-640v-64zM0 352h640v64h-640v-64zM0 480h640v64h-640v-64z">
                            </path>
                        </svg>`,
        meanScreenWidth: '991',
        meanMenuContainer: '#mobileNav',
        meanContract: ''
    });

    $('.header-social li').hover(
        function () {
            $(this).find(".label").stop(true, true).animate({ width: "toggle" });
        }
    );

    // Counter / Funfact
    $('.start-count').each(function () {
        var $this = $(this);
        $this.data('target', parseInt($this.html(), 10));
        $this.data('counted', false);
        $this.html('0');
    });
});

$(window).on('load', function () {
    setTimeout(() => {
        $('.preloader').fadeOut();
    }, 500);
});


$(window).on('scroll', function () {
    var speed = 3000;
    $('.start-count').each(function () {
        var $this = $(this);
        if (!$this.data('counted') && $(window).scrollTop() + $(window).height() >= $this.offset().top) {
            $this.data('counted', true);
            $this.animate({
                dummy: 1
            }, {
                duration: speed,
                step: function (now) {
                    var $this = $(this);
                    var val = Math.round($this.data('target') * now);
                    $this.html(val);
                    if (0 < $this.parent('.value').length) {
                        $this.parent('.value').css('width', val + '%');
                    }
                }
            });
        }
    });
}).triggerHandler('scroll');