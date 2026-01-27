@extends('layouts.user')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/discount-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pagination-style.css') }}">
@endpush

@section('content')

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
            <div class="col-3 loader-section section-left"><div class="bg"></div></div>
            <div class="col-3 loader-section section-left"><div class="bg"></div></div>
            <div class="col-3 loader-section section-right"><div class="bg"></div></div>
            <div class="col-3 loader-section section-right"><div class="bg"></div></div>
        </div>
    </div>
</div>

<!-- Back To Top start -->
<button id="back-top" class="back-to-top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Offcanvas Area start -->
<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <a href="{{ route('user.home') }}">
                            <img src="{{ asset('user/assets/img/logo/logo.svg') }}" alt="logo-img">
                        </a>
                    </div>
                    <div class="offcanvas__close">
                        <button><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <p class="text d-none d-xl-block">
                    Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper the is erat, a feugiat leo urna eget eros.
                </p>
                <div class="mobile-menu fix mb-3"></div>
                <div class="offcanvas__contact">
                    <h4>Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon"><i class="fal fa-map-marker-alt"></i></div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="{{ route('user.shop') }}">Main Street, Melbourne, Australia</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15"><i class="fal fa-envelope"></i></div>
                            <div class="offcanvas__contact-text">
                                <a href="mailto:info@example.com">info@example.com</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15"><i class="fal fa-clock"></i></div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="{{ route('user.shop') }}">Mod-friday, 09am -05pm</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15"><i class="far fa-phone"></i></div>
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
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                            <label class="form-check-label" for="flexRadioDefault1">Remember Me</label>
                        </div>
                        <p>Forgot Password?</p>
                    </div>
                </div>
            </div>
        </form>
        <p class="text">Or login with</p>
        <div class="social-item">
            <a href="#" class="facebook-text"><img src="{{ asset('user/assets/img/facebook.png') }}" alt="img">FACEBOOK</a>
            <a href="#" class="facebook-text google-text"><img src="{{ asset('user/assets/img/google.png') }}" alt="img">Google</a>
        </div>
        <div class="user-icon-box">
            <img src="{{ asset('user/assets/img/user.png') }}" alt="img">
            <p>No account yet?</p>
            <a href="account.html">Create an Account</a>
        </div>
    </div>
    <button id="closeButton" class="x-mark-icon"><i class="fas fa-times"></i></button>
</div>

<!-- Breadcumb Section Start -->
<div class="breadcrumb-wrapper bg-cover section-padding"
    style="background-image: url({{ asset('user/assets/img/hero/breadcrumb-bg.jpg') }});">
    <div class="container">
        <div class="page-heading">
            <h1>Shop Default</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ route('user.home') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Shop Default</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Shop Section Start -->
<section class="shop-section fix section-padding pb-0">
    <div class="container">
        <div class="shop-default-wrapper">
            <div class="row">
                <div class="col-12">
                    <div class="woocommerce-notices-wrapper wow fadeInUp" data-wow-delay=".3s">
                        <div class="form-clt">
                            <div class="nice-select" tabindex="0">
                                <span class="current">Default Sorting</span>
                                <ul class="list">
                                    <li data-value="1" class="option selected focus">Default sorting</li>
                                    <li data-value="1" class="option">Sort by popularity</li>
                                    <li data-value="1" class="option">Sort by average rating</li>
                                    <li data-value="1" class="option">Sort by latest</li>
                                </ul>
                            </div>
                            <div class="icon">
                                <a href="{{ route('user.shop-list') }}"><i class="fas fa-list"></i></a>
                            </div>
                            <div class="icon-2 active">
                                <a href="{{ route('user.shop') }}"><i class="fa-sharp fa-regular fa-grid-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 order-2 order-md-1 wow fadeInUp" data-wow-delay=".3s">
                    <div class="main-sidebar">
                        <!-- Search -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title"><h5>Search</h5></div>
                            <form action="{{ route('user.shop') }}" method="GET" class="search-toggle-box">
                                <input type="hidden" name="category" value="{{ request('category') }}">
                                <input type="hidden" name="in_stock" value="{{ request('in_stock') }}">
                                <input type="hidden" name="on_sale" value="{{ request('on_sale') }}">
                                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                                <div class="input-area search-container">
                                    <input class="search-input" type="text" name="q" placeholder="Search books by name..." value="{{ request('q') }}">
                                    <button class="cmn-btn search-icon" type="submit"><i class="far fa-search"></i></button>
                                </div>
                            </form>
                        </div>

                        <!-- Categories -->
                        <div class="single-sidebar-widget">
                            <div class="wid-title"><h5>Categories</h5></div>
                            <div class="categories-list">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link {{ !request('category') ? 'active' : '' }}" href="{{ request()->fullUrlWithoutQuery(['category', 'page']) }}">
                                            All Categories
                                        </a>
                                    </li>
                                    @foreach($categories as $category)
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ request('category') == $category->id ? 'active' : '' }}"
                                                href="{{ request()->fullUrlWithQuery(['category' => $category->id]) }}">
                                                {{ $category->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="col-xl-9 col-lg-8 order-1 order-md-2">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-arts" role="tabpanel" aria-labelledby="pills-arts-tab" tabindex="0">
                            <div class="row">
                                @forelse($books as $book)
                                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                                        <div class="shop-box-items">
                                            <div class="book-thumb center">
                                                <a href="{{ route('user.shop-details', $book) }}">
                                                    @php
                                                        // Intelligent image path detection
                                                        $coverImage = $book->cover_image;
                                                        $imagePath = asset('user/assets/img/book/placeholder.png');
                                                        
                                                        if ($coverImage) {
                                                            if (file_exists(public_path('storage/' . $coverImage))) {
                                                                $imagePath = asset('storage/' . $coverImage);
                                                            } 
                                                            elseif (file_exists(public_path('uploads/books/' . $coverImage))) {
                                                                $imagePath = asset('uploads/books/' . $coverImage);
                                                            } 
                                                            elseif (file_exists(public_path('storage/books/' . $coverImage))) {
                                                                $imagePath = asset('storage/books/' . $coverImage);
                                                            }
                                                            elseif (file_exists(public_path($coverImage))) {
                                                                $imagePath = asset($coverImage);
                                                            }
                                                        }
                                                    @endphp
                                                    <img 
                                                        src="{{ $imagePath }}" 
                                                        alt="{{ $book->title }}"
                                                        onerror="this.onerror=null; this.src='{{ asset('user/assets/img/book/placeholder.png') }}'">
                                                </a>
                                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                                    <li>
                                                        @auth
                                                            @if($book->wishlistedByUser)
                                                                <a href="#" class="wishlist-toggle text-danger" data-id="{{ $book->id }}" data-action="remove">
                                                                    <i class="fas fa-heart"></i>
                                                                </a>
                                                            @else
                                                                <a href="#" class="wishlist-toggle" data-id="{{ $book->id }}" data-action="add">
                                                                    <i class="far fa-heart"></i>
                                                                </a>
                                                            @endif
                                                        @else
                                                            <a href="{{ route('login') }}" title="Login to add to wishlist">
                                                                <i class="far fa-heart"></i>
                                                            </a>
                                                        @endauth
                                                    </li>
                                                    <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                                                    <li><a href="{{ route('user.shop-details', $book) }}"><i class="far fa-eye"></i></a></li>
                                                </ul>
                                            </div>
                                            <div class="shop-content">
                                                <h5>{{ optional($book->category)->name ?? 'Uncategorized' }}</h5>
                                                <h3><a href="{{ route('user.shop-details', $book) }}">{{ Str::limit($book->title, 40) }}</a></h3>
                                                <ul class="price-list">
                                                    @if($book->activeDiscount)
                                                        <li class="old-price"><del>${{ number_format($book->price, 2) }}</del></li>
                                                        <li class="new-price">${{ number_format($book->final_price, 2) }}</li>
                                                        <li class="discount-badge">
                                                            <span class="badge bg-danger">
                                                                @if($book->activeDiscount->discount_type === 'percentage')
                                                                    {{ $book->activeDiscount->discount_amount }}% OFF
                                                                @else
                                                                    ${{ number_format($book->activeDiscount->discount_amount, 2) }} OFF
                                                                @endif
                                                            </span>
                                                        </li>
                                                    @else
                                                        <li>${{ number_format($book->price, 2) }}</li>
                                                    @endif
                                                </ul>
                                                <ul class="author-post">
                                                    <li class="authot-list">
                                                        <span class="thumb">
                                                            <img src="{{ asset('user/assets/img/testimonial/client-1.png') }}" alt="author">
                                                        </span>
                                                        <span class="content">{{ optional($book->author)->name ?? 'Unknown' }}</span>
                                                    </li>
                                                    
                                                </ul>
                                            </div>
                                            <div class="shop-button">
                                                @auth
                                                    <form action="{{ route('user.cart.add', $book) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="theme-btn w-100">Add To Cart</button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('login') }}" class="theme-btn w-100" title="Login to add to cart">Add To Cart</a>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center py-5">
                                        <h4>No books found matching your filters.</h4>
                                        <a href="{{ route('user.shop') }}" class="theme-btn mt-3">Clear Filters</a>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- PAGINATION - 8 BOOKS PER PAGE -->
                    @if($books->hasPages())
                        <div class="row">
                            <div class="col-12">
                                <div class="pagination-area mt-4">
                                    @if($books->hasPages())
    <div class="row">
        <div class="col-12">
            <div class="pagination-area mt-4">
                {{ $books->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endif

                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wishlist JS -->
<script src="{{ asset('user/assets/js/wishlist.js') }}"></script>

@endsection