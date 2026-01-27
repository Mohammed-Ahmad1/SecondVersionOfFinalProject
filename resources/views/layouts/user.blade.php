<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="pixel-plus">
    <meta name="description" content="Boimela - Books Library eCommerce Store">
    <title>@yield('title', 'Boimela - Books Library eCommerce Store')</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('user/assets/img/favicon.png') }}">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('user/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/color.css') }}">

    @stack('styles')
</head>
<body>

    <!-- Header Top Section -->
    @include('user.header-top-section')

    <!-- Navbar -->
    @include('user.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('user.footer')

    <!-- Scripts -->
    <script src="{{ asset('user/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/viewport.jquery.js') }}"></script>
    <script src="{{ asset('user/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/jquery.waypoints.js') }}"></script>
    <script src="{{ asset('user/assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/main.js') }}"></script>

    @stack('scripts')
</body>
</html>




{{-- add offacnvas here or treate it --}}