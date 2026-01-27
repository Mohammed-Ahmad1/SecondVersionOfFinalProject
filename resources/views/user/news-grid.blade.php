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


    
    <!-- Breadcumb Section Start -->
    <div class="breadcrumb-wrapper bg-cover section-padding"
        style="background-image: url(assets/img/hero/breadcrumb-bg.jpg);">
        <div class="container">
            <div class="page-heading">
                <h1>Blog Grid</h1>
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
                            Blog Grid
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <!-- News Section Start -->
    <section class="news-section fix section-padding pb-0">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/05.jpg" alt="img">
                            <img src="assets/img/news/05.jpg" alt="img">
                            <div class="post-box">
                                Books Store
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Feb 10, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Top 5 Tarot Decks for the Tarot World Summit</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/06.jpg" alt="img">
                            <img src="assets/img/news/06.jpg" alt="img">
                            <div class="post-box">
                                Educations
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 20, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Behind the Scenes with Author Victoria Aveyard</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/07.jpg" alt="img">
                            <img src="assets/img/news/07.jpg" alt="img">
                            <div class="post-box">
                                Romance
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Jun 14, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Tiny Emporium: Playful Picks for Kids’ Delightful Days.</a>
                            </h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/08.jpg" alt="img">
                            <img src="assets/img/news/08.jpg" alt="img">
                            <div class="post-box">
                                Activities
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 12, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Eu parturient dictumst fames quam tempor</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/09.jpg" alt="img">
                            <img src="assets/img/news/09.jpg" alt="img">
                            <div class="post-box">
                                Books Store
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Feb 10, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">How to Keep Children Safe Online In Simple Steps</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/10.jpg" alt="img">
                            <img src="assets/img/news/10.jpg" alt="img">
                            <div class="post-box">
                                Activities
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 20, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">That jerk Form Finance
                                    really threw me</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/11.jpg" alt="img">
                            <img src="assets/img/news/11.jpg" alt="img">
                            <div class="post-box">
                                Adventure
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Jun 14, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Students Intelligence in Education Building Resilient</a>
                            </h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/12.jpg" alt="img">
                            <img src="assets/img/news/12.jpg" alt="img">
                            <div class="post-box">
                                Books Store
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 12, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">From without content
                                    style without </a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/13.jpg" alt="img">
                            <img src="assets/img/news/13.jpg" alt="img">
                            <div class="post-box">
                                Romance
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Feb 10, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">All Inclusive Ultimate Circle Island Day with Lunch</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/14.jpg" alt="img">
                            <img src="assets/img/news/14.jpg" alt="img">
                            <div class="post-box">
                                Adnenture
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 20, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Playful Picks Paradise: Kids’ Essentials with Dash.</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/15.jpg" alt="img">
                            <img src="assets/img/news/15.jpg" alt="img">
                            <div class="post-box">
                                Educations
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Jun 14, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Tiny Emporium: Playful Picks for Kids’ Delightful Days.</a>
                            </h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                    <div class="news-card-items style-2 mt-0">
                        <div class="news-image">
                            <img src="assets/img/news/16.jpg" alt="img">
                            <img src="assets/img/news/16.jpg" alt="img">
                            <div class="post-box">
                                Books Store
                            </div>
                        </div>
                        <div class="news-content">
                            <ul>
                                <li>
                                    <i class="fa-light fa-calendar-days"></i>
                                    Mar 12, 2024
                                </li>
                                <li>
                                    <i class="fa-regular fa-user"></i>
                                    By Admin
                                </li>
                            </ul>
                            <h3><a href="{{ route('user.news-details') }}">Top 10 Tarot Decks for the Tarot World Summit</a></h3>
                            <a href="{{ route('user.news-details') }}" class="theme-btn-2">Read More <i
                                    class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-nav-wrap text-center wow fadeInUp" data-wow-delay=".3s">
                <ul>
                    <li><a class="previous" href="{{ route('user.news-grid') }}">Previous</a></li>
                    <li><a class="page-numbers" href="{{ route('user.news-grid') }}">1</a></li>
                    <li><a class="page-numbers" href="{{ route('user.news-grid') }}">2</a></li>
                    <li><a class="page-numbers" href="{{ route('user.news-grid') }}">3</a></li>
                    <li><a class="page-numbers" href="{{ route('user.news-grid') }}">...</a></li>
                    <li><a class="next" href="{{ route('user.news-grid') }}">Next</a></li>
                </ul>
            </div>
        </div>
    </section>


</body>

@endsection