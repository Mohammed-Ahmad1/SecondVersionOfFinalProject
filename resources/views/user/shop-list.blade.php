@extends('layouts.user')

@section('content')

<body>
    <!-- Cursor follower -->
    <div class="cursor-follower"></div>

    <!-- Preloader start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner"></div>
            <div class="txt-loading">
                <span data-text-preloader="R" class="letters-loading">R</span>
                <span data-text-preloader="E" class="letters-loading">E</span>
                <span data-text-preloader="A" class="letters-loading">A</span>
                <span data-text-preloader="D" class="letters-loading">D</span>
                <span data-text-preloader="I" class="letters-loading">I</span>
                <span data-text-preloader="F" class="letters-loading">F</span>
                <span data-text-preloader="Y" class="letters-loading">Y</span>
            </div>
            <p class="text-center">Loading</p>
        </div>


        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back To Top start -->
    <button id="back-top" class="back-to-top">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    <!-- Offcanvas Area start  -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{ route('user.home') }}">
                                <img src="assets/img/logo/logo.svg" alt="logo-img">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">
                        Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper the is erat, a
                        feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="{{ route('user.shop-list') }}">Main Street, Melbourne, Australia</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:info@example.com"><span
                                            class="mailto:info@example.com">info@example.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="{{ route('user.shop-list') }}">Mod-friday, 09am -05pm</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+11002345909">+11002345909</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">
                            <a href="{{ route('user.contact') }}" class="theme-btn text-center">
                                Get A Quote <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                        <div class="social-icon d-flex align-items-center">
                            <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://x.com/"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                            <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

  

    <!-- Sidebar Area Here -->
    <div id="targetElement" class="side_bar slideInRight side_bar_hidden">
        <div class="side_bar_overlay"></div>
        <div class="cart-title mb-50">
            <h4>Log in</h4>
        </div>
        <div class="login-sidebar">
            <form action="#" id="contact-form" method="POST">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="form-clt">
                            <span>Username or email address *</span>
                            <input type="text" name="name15" id="name15" placeholder="">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-clt">
                            <span>Password *</span>
                            <input id="password" type="password" placeholder="">
                            <div class="icon"><i class="fa-regular fa-eye"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button class="theme-btn" type="submit"><span>Log In</span></button>
                    </div>
                    <div class="col-lg-12">
                        <div class="from-cheak-items">
                            <div class="form-check d-flex gap-2 from-customradio">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1">
                                <label class="form-check-label" for="flexRadioDefault1">
                                    Remember Me
                                </label>
                            </div>
                            <p>Forgot Password?</p>
                        </div>
                    </div>
                </div>
            </form>
            <p class="text">Or login with</p>
            <div class="social-item">
                <a href="#" class="facebook-text"><img src="assets/img/facebook.png" alt="img">FACEBOOK</a>
                <a href="#" class="facebook-text google-text"><img src="assets/img/google.png" alt="img">Google</a>
            </div>
            <div class="user-icon-box">
                <img src="assets/img/user.png" alt="img">
                <p>No account yet?</p>
                <a href="account.html">Create an Account</a>
            </div>
        </div>
        <button id="closeButton" class="x-mark-icon"><i class="fas fa-times"></i></button>
    </div>

    <!-- Breadcumb Section Start -->
    <div class="breadcrumb-wrapper bg-cover section-padding"
        style="background-image: url(assets/img/hero/breadcrumb-bg.jpg);">
        <div class="container">
            <div class="page-heading">
                <h1>Shop List</h1>
                <div class="page-header">
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                        <li>
                            <a href="{{ route('user.home') }}">
                                Home
                            </a>
                        </li>
                        <li>
                            <i class="fa-solid fa-chevron-right"></i>
                        </li>
                        <li>
                            Shop List
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Section Start -->
    <section class="shop-section fix section-padding pb-0">
        <div class="container">
            <div class="shop-default-wrapper">
                <div class="row g-4">
                    <div class="col-xl-12">
                        <div class="woocommerce-notices-wrapper wow fadeInUp" data-wow-delay=".3s">
                            <div class="form-clt">
                                <div class="nice-select" tabindex="0">
                                    <span class="current">
                                        Default Sorting
                                    </span>
                                    <ul class="list">
                                        <li data-value="1" class="option selected focus">
                                            Default sorting
                                        </li>
                                        <li data-value="1" class="option">
                                            Sort by popularity
                                        </li>
                                        <li data-value="1" class="option">
                                            Sort by average rating
                                        </li>
                                        <li data-value="1" class="option">
                                            Sort by latest
                                        </li>
                                    </ul>
                                </div>
                                <div class="icon active">
                                    <a href="{{ route('user.shop-list') }}"><i class="fas fa-list"></i></a>
                                </div>
                                <div class="icon-2">
                                    <a href="{{ route('user.shop') }}"><i class="fa-sharp fa-regular fa-grid-2"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 wow fadeInUp" data-wow-delay=".3s">
                                <div class="shop-list-items">
                                    <div class="shop-list-thumb">
                                        <img src="assets/img/shop-list/01.png" alt="img">
                                    </div>
                                    <div class="shop-list-content">
                                        <h3><a href="{{ route('user.shop-details') }}">Castle In The Sky</a></h3>
                                        <h5>$16.00</h5>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                        <p>
                                            Vestibulum consectetur fringilla tellus, et pulvinar massa tempus nec. Fusce
                                            nibh nibh, consectetur vitae felis quis, sagittis ullamcorper enim. Nullam
                                            maximus vehicula justo, vel vestibulum turpis dictum at. Nam sed laoreet
                                            sem. Aliquam urna massa,
                                        </p>
                                        <div class="shop-btn">
                                            <a href="{{ route('user.shop-details') }}" class="theme-btn"> Add To Cart</a>
                                            <ul class="shop-icon d-flex justify-content-center align-items-center">
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}"><i class="far fa-heart"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}">
                                                        <img class="icon" src="assets/img/icon/shuffle.svg"
                                                            alt="svg-icon">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-details') }}"><i class="far fa-eye"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="shop-list-items">
                                    <div class="shop-list-thumb">
                                        <img src="assets/img/shop-list/02.png" alt="img">
                                        <ul class="post-box">
                                            <li>
                                                Hot
                                            </li>
                                            <li>
                                                -30%
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="shop-list-content">
                                        <h3><a href="{{ route('user.shop-details') }}">Simple things you to Save to Book</a></h3>
                                        <h5>$30.00</h5>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                        <p>
                                            Vestibulum consectetur fringilla tellus, et pulvinar massa tempus nec. Fusce
                                            nibh nibh, consectetur vitae felis quis, sagittis ullamcorper enim. Nullam
                                            maximus vehicula justo, vel vestibulum turpis dictum at. Nam sed laoreet
                                            sem. Aliquam urna massa,
                                        </p>
                                        <div class="shop-btn">
                                            <a href="{{ route('user.shop-details') }}" class="theme-btn"> Add To Cart</a>
                                            <ul class="shop-icon d-flex justify-content-center align-items-center">
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}"><i class="far fa-heart"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}">
                                                        <img class="icon" src="assets/img/icon/shuffle.svg"
                                                            alt="svg-icon">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-details') }}"><i class="far fa-eye"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="shop-list-items">
                                    <div class="shop-list-thumb">
                                        <img src="assets/img/shop-list/03.png" alt="img">
                                    </div>
                                    <div class="shop-list-content">
                                        <h3><a href="{{ route('user.shop-details') }}">Flovely And Unicom Erna</a></h3>
                                        <h5>$19.00</h5>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                        <p>
                                            Vestibulum consectetur fringilla tellus, et pulvinar massa tempus nec. Fusce
                                            nibh nibh, consectetur vitae felis quis, sagittis ullamcorper enim. Nullam
                                            maximus vehicula justo, vel vestibulum turpis dictum at. Nam sed laoreet
                                            sem. Aliquam urna massa,
                                        </p>
                                        <div class="shop-btn">
                                            <a href="{{ route('user.shop-details') }}" class="theme-btn"> Add To Cart</a>
                                            <ul class="shop-icon d-flex justify-content-center align-items-center">
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}"><i class="far fa-heart"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}">
                                                        <img class="icon" src="assets/img/icon/shuffle.svg"
                                                            alt="svg-icon">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-details') }}"><i class="far fa-eye"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="shop-list-items">
                                    <div class="shop-list-thumb">
                                        <img src="assets/img/shop-list/04.png" alt="img">
                                    </div>
                                    <div class="shop-list-content">
                                        <h3><a href="{{ route('user.shop-details') }}">Qple Gpod with Retina Sisplay</a></h3>
                                        <h5>$39.00</h5>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-regular fa-star"></i>
                                        </div>
                                        <p>
                                            Vestibulum consectetur fringilla tellus, et pulvinar massa tempus nec. Fusce
                                            nibh nibh, consectetur vitae felis quis, sagittis ullamcorper enim. Nullam
                                            maximus vehicula justo, vel vestibulum turpis dictum at. Nam sed laoreet
                                            sem. Aliquam urna massa,
                                        </p>
                                        <div class="shop-btn">
                                            <a href="{{ route('user.shop-details') }}" class="theme-btn"> Add To Cart</a>
                                            <ul class="shop-icon d-flex justify-content-center align-items-center">
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}"><i class="far fa-heart"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-cart') }}">
                                                        <img class="icon" src="assets/img/icon/shuffle.svg"
                                                            alt="svg-icon">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('user.shop-details') }}"><i class="far fa-eye"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                      
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
@endsection