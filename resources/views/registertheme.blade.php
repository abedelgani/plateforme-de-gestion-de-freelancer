<!DOCTYPE html>
<html lang="en">
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Work Zone - HTMl</title>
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
    @include('inc.guest.header')
    <!-- Menu End -->
    <!-- Main Start -->
    <main>
        <!-- Breadcrumb -->
        <section class="w-breadcrumb-area"
            style="
          background: url('{{ asset('mainassets/img/common/breadcrumb-bg.png') }}') no-repeat
            center center/cover;
        ">
            <div class="container">
                <div class="row">
                    <div class="col-auto">
                        <div class="position-relative z-2" data-aos="fade-up" data-aos-duration="1000"
                            data-aos-easing="linear">
                            <h2 class="section-title-light mb-2">Sign Up</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb w-breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Breadcrumb End -->

        <!-- Login Form -->
        <section class="py-110 bg-offWhite">
            <div class="container">
                <div class="mb-5">
                    <div class="row justify-content-center">
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-3">
                                <a href="#" class="w-form-btn">Freelancer</a>
                                <a href="#" class="w-form-btn-outline">Buyer</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-3 p-3">
                    <div class="row g-4">
                        <div class="col-lg-6 p-3 p-lg-5">
                            <div class="mb-40">
                                <h2 class="section-title mb-2">Créer un compte</h2>
                                <p class="section-desc">Bienvenue</p>
                            </div>
                            @yield('contenu')
                            <div class="mt-3">
                                <p class="text-center form-text">
                                    Already have an account ? <a href="/login"> Login </a>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="login-img">
                                <img src="{{ asset('mainassets/img/others/1.png') }}" class="img-fluid w-100"
                                    alt="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Login Form End -->
    </main>
    <!-- Maine End -->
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
</body>

</html>
