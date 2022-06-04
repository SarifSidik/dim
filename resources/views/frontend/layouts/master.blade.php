<!doctype html>
<html lang="en-US">

<head>
    <meta http-equiv="Content-Type" content="text/html charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/dimtitle.ico') }}" />
    <title>Daya Inovasi Mandiri</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/pe-icon-7-stroke.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/settings.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.transitions.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/prettyPhoto.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" type="text/css" media="all" />
    <link
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:200,200i,300,300i,400,400i,600,600i,700,700i,900,900i%7CRaleway:100,200,300,400,500,600,700,800,900%7CDroid+Serif:400,400italic,700"
        rel="stylesheet" />
    <style>
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        /* a.goog-te-menu-value>span {
            content: 'English' !important;
        } */

        .goog-te-gadget-icon {
            background-image: none !important;
        }

        body {
            top: 0px !important;
        }
    </style>
    <style>
        body {
            margin: 0;
        }

        .topnav {
            overflow: hidden;
            background-color: transparent;
            width: 100%;
        }

        .topnav a {
            float: left;
            display: block;
            color: rgb(27, 11, 250);
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 17px;
            border-bottom: 3px solid transparent;
        }

        .topnav a:hover {
            border-bottom: 3px solid red;
            color: rgb(10, 10, 10);
        }

        .topnav a.active {
            border-bottom: 3px solid red;
        }
    </style>
</head>

<body>

    <div class="noo-spinner">
        <div class="spinner">
            <div class="cube1"></div>
            <div class="cube2"></div>
        </div>
    </div>

    <div id="side-box-container" class="sidr right">
        <div class="sidr-inner">
            <a href="#" class="button-side-box-close pe-7s-close"></a>
            <div class="side-box-inner">
                <div class="widget">
                    <h3 class="widget-title">About Us</h3>
                    <p>
                        Daya Inovasi Mandiri (DIM).
                    </p>
                </div>
                <div class="widget">
                    <h3 class="widget-title">DIM Links</h3>
                    <ul>
                        <li><a href="/tentang-kami">About us</a></li>
                        <li><a href="/services">Services</a></li>
                        <li><a href="/berita">News</a></li>
                        <li><a href="/kontak">Contact Us</a></li>
                        <li><a href="/download-zip">Download Company Profiles</a></li>
                    </ul>
                </div>
            </div>
            <ul class="side-box-social-list">
                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
            </ul>
        </div>
    </div>
    <div class="site">

        @include('frontend.layouts.navbar')
        <div id="main">
            @yield('contents')
        </div>
        @include('frontend.layouts.footer')

    </div>
    <a id="backtotop" class="fa fa-angle-up circle" href="javascript:void(0)"></a>



    <!-- LOAD JQUERY LIBRARY -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-migrate.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/modernizr-2.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/packery-mode.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.justifiedGallery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.isotope.init.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.sidr.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.countTo.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.prettyPhoto.js') }}"></script>
    <script src="{{ asset('assets/js/headroom.min.js') }}"></script>
    <script src="{{ asset('assets/js/jQuery.headroom.js') }}"></script>
    <script src="{{ asset('assets/js/typed.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-progressbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>

    <script src="{{ asset('assets/js/jquery.themepunch.tools.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.themepunch.revolution.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.video.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.actions.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.navigation.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.migration.min.js') }}"></script>
    <script src="{{ asset('assets/js/extensions/revolution.extension.parallax.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA78PKMUtuLeCo-8LtsHSL2zX3SRBq-HWk&amp;sensor=false">
    </script>
    <script type="text/javascript">
        var comboGoogleTradutor = null; //Varialvel global

    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,id',
            layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL
        }, 'google_translate_element');

        comboGoogleTradutor = document.getElementById("google_translate_element").querySelector(".goog-te-combo");
    }

    function changeEvent(el) {
        if (el.fireEvent) {
            el.fireEvent('onchange');
        } else {
            var evObj = document.createEvent("HTMLEvents");

            evObj.initEvent("change", false, true);
            el.dispatchEvent(evObj);
        }
    }

    function chenglang(flag) {
        if (comboGoogleTradutor) {
            comboGoogleTradutor.value = flag;
            changeEvent(comboGoogleTradutor);//Dispara a troca
        }
    }
    </script>
    <script type="text/javascript"
        src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>
    <script>
        // When the user scrolls down 80px from the top of the document, resize the navbar's padding and the logo's font size
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
      if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
       $('header').css("opacity", 1);
      } else {
        $('header').css("opacity", 0.7);
      }
    }
    </script>
</body>

</html>