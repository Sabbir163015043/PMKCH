
    <script type="text/javascript" src="{{ asset('frontend/assets/js/plugin.js')}}"></script>
    <script type="text/javascript" src="{{ asset('frontend/assets/js/jquery.meanmenu.js')}}"></script>
    <script type="text/javascript" src="{{ asset('frontend/assets/js/jquery.finaltilesgallery.js')}}"></script>
    <script type='text/javascript' src="{{ asset('frontend/assets/js/ug-theme-tiles.js')}}"></script>
    <script type="text/javascript" src="{{ asset('frontend/assets/js/script.js')}}"></script>
    <script type="text/javascript">
        const $carousel = $('.hero-carousel');

        $carousel.on('init', function (event, slick) {
            // Animate first active slide
            let $title = $(slick.$slides[0]).find('.hero-title');
            $title.addClass('animate__animated animate__lightSpeedInLeft');
            let $text = $(slick.$slides[0]).find('p');
            $text.addClass('animate__animated animate__lightSpeedInRight');
            let $button = $(slick.$slides[0]).find('a');
            $button.addClass('animate__animated animate__flipInX');
        });

        $carousel.on('afterChange', function (event, slick, currentSlide) {
            // Remove animations from all slides
            $('.hero-title, .video-content p, .video-content a').removeClass('animate__animated animate__lightSpeedInLeft animate__lightSpeedInRight animate__flipInX');

            // Add animation only to current slide
            let $title = $(slick.$slides[currentSlide]).find('.hero-title');
            $title.addClass('animate__animated animate__lightSpeedInLeft');
            let $text = $(slick.$slides[currentSlide]).find('p');
            $text.addClass('animate__animated animate__lightSpeedInRight');
            let $button = $(slick.$slides[currentSlide]).find('a');
            $button.addClass('animate__animated animate__flipInX');
        });

        $('.final-tiles-gallery').finalTilesGallery({
            margin: 1
        });

        $(document).ready(function () {
            // Check if splash should be hidden
            var splashKey = 'splashScreenHiddenUntil';
            var now = Date.now();
            var hiddenUntil = localStorage.getItem(splashKey);
            if (!hiddenUntil || now > parseInt(hiddenUntil)) {
                setTimeout(() => {
                    $('#splashScreen').modal('show');
                }, 3000);
                setTimeout(() => {
                    $('#splashScreen').modal('hide');
                }, 50000);
            }

            function hideSplashForHour() {
                var hideUntil = Date.now() + 60 * 60 * 1000;
                localStorage.setItem(splashKey, hideUntil);
                $('#splashScreen').modal('hide');
            }
            // $('#closeSplashModal').on('click', hideSplashForHour);
            // $('.modal-overlay').on('click', hideSplashForHour);
        });
    </script>