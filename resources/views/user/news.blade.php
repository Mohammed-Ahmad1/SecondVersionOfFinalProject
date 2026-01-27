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
                    <h1>Blog List</h1>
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
                                Blog List
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>



        <!-- News Standard Section Start -->
        <section class="news-standard fix section-padding pb-0">
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-9 col-lg-8">
                        <div class="news-standard-wrapper">
                            <div class="news-standard-items">
                                <div class="news-thumb">
                                    <img src="assets/img/news/post-1.jpg" alt="img">
                                    <div class="post">
                                        <span>Educations</span>
                                    </div>
                                </div>
                                <div class="news-content">
                                    <ul>
                                        <li>
                                            <i class="fas fa-calendar-alt"></i>
                                            Feb 10, 2024
                                        </li>
                                        <li>
                                            <i class="far fa-user"></i>
                                            By admin
                                        </li>
                                    </ul>
                                    <h3>
                                        <a href="{{ route('user.news-details') }}">Top 10 Tarot Decks For The Tarot world Summit</a>
                                    </h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris efficitur et ipsum
                                        ut volutpat. Morbi a mollis felis. Nam consectetur lectus vel lorem facilisis, quis
                                        viverra purus pharetra. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                        Fusce dui lacus, tempor a metus vel, varius rhoncus nunc. Suspendisse luctus feugiat
                                        dictum. Curabitur ipsum velit, viverra in pretium eget, molestie maximus magna.
                                    </p>
                                    <a href="{{ route('user.news-details') }}" class="theme-btn style-2 mt-4">
                                        Read More
                                        <i class="fa-solid fa-arrow-right-long"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="news-standard-items">
                                <div class="news-thumb">
                                    <img src="assets/img/news/post-2.jpg" alt="img">
                                    <div class="post">
                                        <span>Books Store</span>
                                    </div>
                                </div>
                                <div class="news-content">
                                    <ul>
                                        <li>
                                            <i class="fas fa-calendar-alt"></i>
                                            Feb 10, 2024
                                        </li>
                                        <li>
                                            <i class="far fa-user"></i>
                                            By admin
                                        </li>
                                    </ul>
                                    <h3>
                                        <a href="{{ route('user.news-details') }}">Eu parturient dictumst fames quam tempor</a>
                                    </h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris efficitur et ipsum
                                        ut volutpat. Morbi a mollis felis. Nam consectetur lectus vel lorem facilisis, quis
                                        viverra purus pharetra. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                        Fusce dui lacus, tempor a metus vel, varius rhoncus nunc. Suspendisse luctus feugiat
                                        dictum. Curabitur ipsum velit, viverra in pretium eget, molestie maximus magna.
                                    </p>
                                    <a href="{{ route('user.news-details') }}" class="theme-btn style-2 mt-4">
                                        Read More
                                        <i class="fa-solid fa-arrow-right-long"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="news-standard-items">
                                <div class="news-thumb">
                                    <img src="assets/img/news/post-3.jpg" alt="img">
                                    <div class="post">
                                        <span>Activities</span>
                                    </div>
                                </div>
                                <div class="news-content">
                                    <ul>
                                        <li>
                                            <i class="fas fa-calendar-alt"></i>
                                            Feb 10, 2024
                                        </li>
                                        <li>
                                            <i class="far fa-user"></i>
                                            By admin
                                        </li>
                                    </ul>
                                    <h3>
                                        <a href="{{ route('user.news-details') }}">All Inclusive Ultimate Circle Island Day with Lunch </a>
                                    </h3>
                                    <p>
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris efficitur et ipsum
                                        ut volutpat. Morbi a mollis felis. Nam consectetur lectus vel lorem facilisis, quis
                                        viverra purus pharetra. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                        Fusce dui lacus, tempor a metus vel, varius rhoncus nunc. Suspendisse luctus feugiat
                                        dictum. Curabitur ipsum velit, viverra in pretium eget, molestie maximus magna.
                                    </p>
                                    <a href="{{ route('user.news-details') }}" class="theme-btn style-2 mt-4">
                                        Read More
                                        <i class="fa-solid fa-arrow-right-long"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="page-nav-wrap text-center">
                                <ul>
                                    <li><a class="previous" href="{{ route('user.news') }}">Previous</a></li>
                                    <li><a class="page-numbers" href="{{ route('user.news') }}">1</a></li>
                                    <li><a class="page-numbers" href="{{ route('user.news') }}">2</a></li>
                                    <li><a class="page-numbers" href="{{ route('user.news') }}">3</a></li>
                                    <li><a class="page-numbers" href="{{ route('user.news') }}">...</a></li>
                                    <li><a class="next" href="{{ route('user.news') }}">Next</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <div class="main-sidebar">
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h3>Search</h3>
                                </div>
                                <div class="search-widget">
                                    <form action="#">
                                        <input type="text" placeholder="Search here">
                                        <button type="submit"><i class="fa-sharp fa-light fa-magnifying-glass"></i></button>
                                    </form>
                                </div>
                            </div>
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h3>Categories</h3>
                                </div>
                                <div class="news-widget-categories">
                                    <ul>
                                        <li><a href="{{ route('user.news-details') }}">Adventure</a> <span>(5)</span></li>
                                        <li><a href="{{ route('user.news-details') }}">Education</a> <span>(3)</span></li>
                                        <li class="active"><a href="{{ route('user.news-details') }}">Romance</a><span>(6)</span></li>
                                        <li><a href="{{ route('user.news-details') }}">Modern Fiction</a> <span>(2)</span></li>
                                        <li><a href="{{ route('user.news-details') }}">Contemporary</a> <span>(4)</span></li>
                                        <li><a href="{{ route('user.news-details') }}">Art & Literature</a> <span>(7)</span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h3>Recent Post</h3>
                                </div>
                                <div class="recent-post-area">
                                    <div class="recent-items">
                                        <div class="recent-thumb">
                                            <img src="assets/img/news/pp3.jpg" alt="img">
                                        </div>
                                        <div class="recent-content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-calendar-days"></i>
                                                    18 Dec, 2024
                                                </li>
                                            </ul>
                                            <h6>
                                                <a href="{{ route('user.news-details') }}">
                                                    Top 10 Tarot Decks For The
                                                    Tarot World Summit
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="recent-items">
                                        <div class="recent-thumb">
                                            <img src="assets/img/news/pp4.jpg" alt="img">
                                        </div>
                                        <div class="recent-content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-calendar-days"></i>
                                                    Mar 20, 2024
                                                </li>
                                            </ul>
                                            <h6>
                                                <a href="{{ route('user.news-details') }}">
                                                    Eu Parturient Dictumst Fames Quam Tempor
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="recent-items">
                                        <div class="recent-thumb">
                                            <img src="assets/img/news/pp5.jpg" alt="img">
                                        </div>
                                        <div class="recent-content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-calendar-days"></i>
                                                    Mar 10, 2024
                                                </li>
                                            </ul>
                                            <h6>
                                                <a href="{{ route('user.news-details') }}">
                                                    Students Intelligence in education in Building..
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-sidebar-widget">
                                <div class="wid-title">
                                    <h3>Tags</h3>
                                </div>
                                <div class="news-widget-categories">
                                    <div class="tagcloud">
                                        <a href="news-standard.html">Romance</a>
                                        <a href="{{ route('user.news-details') }}">Books</a>
                                        <a href="{{ route('user.news-details') }}">Tips & Tricks</a>
                                        <a href="{{ route('user.news-details') }}">Adventure</a>
                                        <a href="{{ route('user.news-details') }}">Education</a>
                                        <a href="{{ route('user.news-details') }}">Store</a>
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