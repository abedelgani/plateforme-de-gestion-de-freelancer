<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Home One - Work Zone HTML</title>
    <!-- GLightBox -->
    <link rel="stylesheet" href="{{ asset('mainassets/css/glightbox.min.css') }}" />
    <!-- Aos -->
    <link rel="stylesheet" href="{{ asset('mainassets/css/aos.css') }}" />
    <!-- Nice Select -->
    <link rel="stylesheet" href="{{ asset('mainassets/css/nice-select.css') }}" />
    <!-- Quill CSS -->
    <link href="{{ asset('mainassets/css/quill.core.css') }}" rel="stylesheet" />
    <link href="{{ asset('mainassets/css/quill.snow.css') }}" rel="stylesheet" />
    <!-- Bootstrap CSS -->
    <link href="{{ asset('mainassets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <!-- Font-awesome CSS -->
    <link href="{{ asset('mainassets/css/font-awesome-all.min.css') }}" rel="stylesheet" />
    <!-- Swiper CSS -->
    <link href="{{ asset('mainassets/css/swiper-bundle.min.css') }}" rel="stylesheet" />
    <!-- Main CSS -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet" />
    <!-- Responsive CSS -->
    <link href="{{ asset('mainassets/css/resposive.css') }}" rel="stylesheet" />
</head>

<body>
    <!-- Menu Start -->
    @include('inc.guest.header');
    <!-- Menu End -->
    <!-- Main Start -->
    <main>
        <!-- Hero Start-->
      @include('inc.guest.hero')
        <!-- Hero End -->

        <!-- Featured Categories -->
        @include('inc.guest.featuredcategories')
        <!-- Featured Categories End -->
        <!-- Our Services -->
        @include('inc.guest.ourservices')
        <!-- Our Services -->

        <!-- Cta Start -->
        @include('inc.guest.cta')
        <!-- Cta End -->

        <!-- Recent Job -->
       @include('inc.guest.recent')
        <!-- Recent Job End -->

        <!-- Top Sellers -->
      {{--  @include('inc.guest.topsellers')  --}}
        <!-- Top Sellers End -->

        <!-- Core Cta -->
        @include('inc.guest.corecta')
        <!-- Core Cta End -->

        <!-- Testimonial -->
        @include('inc.guest.testimonial')
        <!-- Testimonial End -->

        <!-- Recent Viewed  -->
        @include('inc.guest.Recentviewed')
        <!-- Recent Viewed End -->
    </main>
    <!-- Main End -->

    <!-- Footer  -->
   @include('inc.guest.footer')
    <!-- Footer End -->

    <!-- Category Modal -->
    @include('inc.guest.categorymodal')
    <!-- Modal End -->
     <!-- Jquery -->
    <script src="{{ asset('mainassets/js/jquery.min.js') }}"></script>
    <!-- Migrate  -->
    <script src="{{ asset('mainassets/js/jquery-migrate.min.js') }}"></script>
    <!-- CounterUp  -->
    <script src="{{ asset('mainassets/js/jquery.counterup.min.js') }}"></script>
    <!-- Waypoint -->
    <script src="{{ asset('mainassets/js/waypoints.min.js') }}"></script>
    <!-- Nice Select -->
    <script src="{{ asset('mainassets/js/jquery.nice-select.min.js') }}"></script>
    <!-- Isotope -->
    <script src="{{ asset('mainassets/js/isotope.pkgd.min.js') }}"></script>
    <!-- ImgLoaded -->
    <script src="{{ asset('mainassets/js/imagesloaded.pkgd.min.js') }}"></script>
    <!-- AOS -->
    <script src="{{ asset('mainassets/js/aos.js') }}"></script>
    <!-- Quill Editor -->
    <script src="{{ asset('mainassets/js/quill.js') }}"></script>
    <!-- GLightBox -->
    <script src="{{ asset('mainassets/js/glightbox.min.js') }}"></script>
    <!-- Popper -->
    <script src="{{ asset('mainassets/js/popper.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('mainassets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Swiper -->
    <script src="{{ asset('mainassets/js/swiper-bundle.min.js') }}"></script>
    <!-- Main -->
    <script src="{{ asset('mainassets/js/main.js') }}"></script>



</html>
