@extends('layouts.user')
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

<!-- Hero Section start -->
<div class="hero-section hero-1 fix bg-cover" style="background-image: url({{ asset('user/assets/img/hero/hero-bg-1.jpg') }});">
    <div class="book-shape float-bob-y">
        <img src="{{ asset('user/assets/img/hero/book-shape.png') }}" alt="img">
    </div>
    <div class="book-shape-2 float-bob-y">
        <img src="{{ asset('user/assets/img/hero/book-2.png') }}" alt="img">
    </div>
    <div class="container">
        <div class="row">
            <div class="hero-main-wrapper">
                <div class="hero-content">
                    <h4 class="wow fadeInUp" data-wow-delay=".2s">Editor's Choice Best Books <span>Up to 50% Off</span></h4>
                    <h1 class="wow fadeInUp" data-wow-delay=".4s">Your Next Favorite Book <br> Is Just a <span class="line-shape">Click Away <img src="{{ asset('user/assets/img/hero/line-shape.png') }}" alt="shape"></span></h1>
                    <p class="wow fadeInUp" data-wow-delay=".6s">Discover hand-picked titles from top authors across all genres.
                        <br> Enjoy exclusive deals, limited-time discounts, and stories you'll love.</p>
                </div>
                <div class="hero-btn">
                    <a href="{{ route('user.shop') }}" class="theme-btn wow fadeInUp" data-wow-delay=".8s">Shop Now <i class="fa-solid fa-arrow-right-long"></i></a>
                    <a href="{{ route('user.shop') }}" class="theme-btn style-2 wow fadeInUp" data-wow-delay="1s">View All Books <i class="fa-solid fa-arrow-right-long"></i></a>
                </div>
                <div class="girl-img">
                    <img src="{{ asset('user/assets/img/hero-girl-1.png') }}" alt="img">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feature Section start -->
<section class="feature-section fix section-padding">
    <div class="container">
        <div class="feature-wrapper">
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".2s">
                <div class="icon"><i class="icon-icon-1"></i></div>
                <div class="content"><h3>Return & refund</h3><p>Money back guarantee</p></div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".4s">
                <div class="icon"><i class="icon-icon-2"></i></div>
                <div class="content"><h3>Secure Payment</h3><p>30% off by subscribing</p></div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".6s">
                <div class="icon"><i class="icon-icon-3"></i></div>
                <div class="content"><h3>Quality Support</h3><p>Always online 24/7</p></div>
            </div>
            <div class="feature-box-items wow fadeInUp" data-wow-delay=".8s">
                <div class="icon"><i class="icon-icon-4"></i></div>
                <div class="content"><h3>Daily Offers</h3><p>20% off by subscribing</p></div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Books Section -->
<section class="shop-section section-padding fix pt-0">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title">
                <h2 class="wow fadeInUp" data-wow-delay=".3s">Featured Books</h2>
            </div>
            <a href="{{ route('user.shop') }}" class="theme-btn style-2 fadeInUp" data-wow-delay=".5s">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @foreach($featuredBooks as $book)
                <div class="swiper-slide">
                    <div class="shop-box-items style-2">
                        <div class="book-thumb center">
                            <a href="{{ route('user.shop-details', $book) }}">
                                <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="{{ $book->title }}">
                            </a>
                            <ul class="shop-icon d-grid justify-content-center align-items-center">
                                <li>
                                    @if(auth()->check() && isset($wishlist[$book->id]))
                                        <a href="#" class="wishlist-toggle text-danger" data-id="{{ $book->id }}" data-action="remove" title="Remove from wishlist">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                    @else
                                        <a href="#" class="wishlist-toggle" data-id="{{ $book->id }}" data-action="add" title="Add to wishlist">
                                            <i class="far fa-heart"></i>
                                        </a>
                                    @endif
                                </li>
                                <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                                <li><a href="{{ route('user.shop-details', $book) }}"><i class="far fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h5>{{ optional($book->category)->name ?? 'Uncategorized' }}</h5>
                            <h3><a href="{{ route('user.shop-details', $book) }}">{{ Str::limit($book->title, 40) }}</a></h3>
                            <ul class="price-list">
                                <li>${{ number_format($book->price, 2) }}</li>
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
                            <a href="{{ route('user.shop-details', $book) }}" class="theme-btn">Add To Cart</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Top Categories Section -->
<section class="book-catagories-section fix section-padding bg-cover"
    style="background-image: url({{ asset('user/assets/img/ReadBook.png') }});">
    <div class="container">
        <div class="book-catagories-wrapper">
            <div class="section-title text-center">
                <span class="icon"><img src="{{ asset('user/assets/img/icon/icon-24.svg') }}" alt="icon"></span>
                <h2 class="wow fadeInUp" data-wow-delay=".3s">Top Categories Book</h2>
            </div>
            <div class="swiper book-catagories-slider">
                <div class="swiper-wrapper">
                    @foreach($topCategories as $category)
                    <div class="swiper-slide">
                        <div class="book-catagories-items">
                            <div class="book-thumb">
                                <p>{{$category->name}}</p>
                                <div class="book-box">
                                    {{ $category->books_count }} books
                                </div>
                            </div>
                            <div class="book-content">
                                <h6><a href="{{ route('user.shop', ['category' => $category->id]) }}">{{ $category->name }}</a></h6>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Readit Top Books -->
<section class="shop-section section-padding fix">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title mb- wow fadeInUp" data-wow-delay=".3s">
                <h2>Readit Top Books</h2>
            </div>
            <a href="{{ route('user.shop') }}" class="theme-btn style-2 wow fadeInUp" data-wow-delay=".5s">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
        <div class="book-shop-wrapper">
            @foreach($readitTopBooks as $book)
            <div class="shop-box-items style-2">
                <div class="book-thumb center">
                    <a href="{{ route('user.shop-details', $book) }}">
                        <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="{{ $book->title }}">
                    </a>
                    <ul class="shop-icon d-grid justify-content-center align-items-center">
                        <li>
                            @if(auth()->check() && isset($wishlist[$book->id]))
                                <a href="#" class="wishlist-toggle text-danger" data-id="{{ $book->id }}" data-action="remove" title="Remove from wishlist">
                                    <i class="fas fa-heart"></i>
                                </a>
                            @else
                                <a href="#" class="wishlist-toggle" data-id="{{ $book->id }}" data-action="add" title="Add to wishlist">
                                    <i class="far fa-heart"></i>
                                </a>
                            @endif
                        </li>
                        <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                        <li><a href="{{ route('user.shop-details', $book) }}"><i class="far fa-eye"></i></a></li>
                    </ul>
                </div>
                <div class="shop-content">
                    <h5>{{ optional($book->category)->name ?? 'Uncategorized' }}</h5>
                    <h3><a href="{{ route('user.shop-details', $book) }}">{{ Str::limit($book->title, 40) }}</a></h3>

                    
                    <ul class="price-list">
                        <li>${{ number_format($book->price, 2) }}</li>
                    </ul>
                    <ul class="author-post">
                        <li class="authot-list">
                              <span class="thumb">
                                        <img src="{{ asset('user/assets/img/testimonial/client-1.png') }}" alt="author">
                                    </span>
                            <span class="content">{{ optional($book->author)->name ?? 'Unknown' }}</span>
                        </li>
                        <li class="star">
                      
                    </ul>
                </div>
                <div class="shop-button">
                    <a href="{{ route('user.shop-details', $book) }}" class="theme-btn">Add To Cart</a>
                </div>
            </div>
            @endforeach

            <div class="cta-shop-box">
                <h2 class="wow fadeInUp" data-wow-delay=".2s">Find Your Nest Books!</h2>
                <h6 class="wow fadeInUp" data-wow-delay=".4s">And get your 25% discount now!</h6>
                <a href="{{ route('user.shop') }}" class="theme-btn wow fadeInUp" data-wow-delay=".6s">Shop Now <i class="fa-solid fa-arrow-right-long"></i></a>
                <div class="girl-shape"><img src="{{ asset('user/assets/img/girl-shape.png') }}" alt="shape-img"></div>
                <div class="circle-shape"><img src="{{ asset('user/assets/img/circle-shape.png') }}" alt="shape-img"></div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner-section fix section-padding pt-0">
    <div class="container">
        <div class="cta-banner-wrapper section-padding bg-cover" style="background-image: url('{{ asset('user/assets/img/cta-banner.jpg') }}');">
            <div class="book-shape"><img src="{{ asset('user/assets/img/cta-book-2.png') }}" alt="shape-img"></div>
            <div class="book-shape-2"><img src="{{ asset('user/assets/img/cta-book.png') }}" alt="shape-img"></div>
            <div class="cta-content text-center">
                <span class="wow fadeInUp" data-wow-delay=".2s">Get 25% <img src="{{ asset('user/assets/img/line-shape.png') }}" alt=""></span>
                <h2 class="mb-40 wow fadeInUp" data-wow-delay=".4s">discount in all <br> kind of super Selling</h2>
                <a href="{{ route('user.shop') }}" class="theme-btn wow fadeInUp" data-wow-delay=".6s">Shop Now<i class="fa-solid fa-arrow-right-long"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Top Rating Books -->
<section class="top-ratting-book-section fix section-padding bg-cover"
    style="background-image: url({{ asset('user/assets/img/ratting-bg.jpg') }});">
    <div class="container">
        <div class="top-ratting-book-wrapper">
            <div class="section-title-area">
                <div class="section-title">
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">Top Rating Books</h2>
                </div>
                <a href="{{ route('user.shop') }}" class="theme-btn wow fadeInUp" data-wow-delay=".5s">view more books <i class="fa-solid fa-arrow-right-long"></i></a>
            </div>
            <div class="row">
                @foreach($topRatingBooks as $book)
                <div class="col-xl-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="top-ratting-box-items">
                        <div class="book-thumb">
                            <a href="{{ route('user.shop-details', $book) }}">
                                <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/top-book/01.png') }}" alt="{{ $book->title }}">
                            </a>
                        </div>
                        <div class="book-content">
                            <div class="title-header">
                                <div>
                                    <h5>{{ optional($book->category)->name ?? 'Uncategorized' }}</h5>
                                    <h3><a href="{{ route('user.shop-details', $book) }}">{{ $book->title }}</a></h3>
                                </div>
                                <ul class="shop-icon d-flex justify-content-center align-items-center">
                                    <li>
                                        @if(auth()->check() && isset($wishlist[$book->id]))
                                            <a href="#" class="wishlist-toggle text-danger" data-id="{{ $book->id }}" data-action="remove" title="Remove from wishlist">
                                                <i class="fas fa-heart"></i>
                                            </a>
                                        @else
                                            <a href="#" class="wishlist-toggle" data-id="{{ $book->id }}" data-action="add" title="Add to wishlist">
                                                <i class="far fa-heart"></i>
                                            </a>
                                        @endif
                                    </li>
                                    <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                                    <li><a href="{{ route('user.shop-details', $book) }}"><i class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                            <span class="mt-10">${{ number_format($book->price, 2) }}</span>
                            <ul class="author-post">
                                <li class="authot-list">
                                    <span class="thumb">
                                        <img src="{{ asset('user/assets/img/testimonial/client-2.png') }}" alt="author">
                                    </span>
                                    <span class="content mt-10">{{ optional($book->author)->name ?? 'Unknown' }}</span>
                                </li>
                            </ul>
                            <div class="shop-btn">
                              
                                <a href="{{ route('user.shop-details', $book) }}" class="theme-btn">Add To Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Top Selling Books -->
<section class="shop-section section-padding fix">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title wow fadeInUp" data-wow-delay=".3s">
                <h2>Top Selling Books</h2>
            </div>
            <a href="{{ route('user.shop') }}" class="theme-btn style-2 wow fadeInUp" data-wow-delay=".5s">Explore More <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @foreach($topSellingBooks as $book)
                <div class="swiper-slide">
                    <div class="shop-box-items style-2">
                        <div class="book-thumb center">
                            <a href="{{ route('user.shop-details', $book) }}">
                                <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="{{ $book->title }}">
                            </a>
                          
                            <ul class="shop-icon d-grid justify-content-center align-items-center">
                                <li>
                                    @if(auth()->check() && isset($wishlist[$book->id]))
                                        <a href="#" class="wishlist-toggle text-danger" data-id="{{ $book->id }}" data-action="remove" title="Remove from wishlist">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                    @else
                                        <a href="#" class="wishlist-toggle" data-id="{{ $book->id }}" data-action="add" title="Add to wishlist">
                                            <i class="far fa-heart"></i>
                                        </a>
                                    @endif
                                </li>
                                <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                                <li><a href="{{ route('user.shop-details', $book) }}"><i class="far fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h5>{{ optional($book->category)->name ?? 'Uncategorized' }}</h5>
                            <h3><a href="{{ route('user.shop-details', $book) }}">{{ Str::limit($book->title, 40) }}</a></h3>
                            <ul class="price-list">
                                <li>${{ number_format($book->price, 2) }}</li>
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
                            <a href="{{ route('user.shop-details', $book) }}" class="theme-btn">Add To Cart</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Featured Authors -->
<section class="team-section fix section-padding pt-0 margin-bottom-30">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3 wow fadeInUp" data-wow-delay=".3s">Featured Author</h2>
            <p class="wow fadeInUp" data-wow-delay=".5s">Interdum et malesuada fames ac ante ipsum primis in faucibus.<br> Donec at nulla nulla. Duis posuere ex lacus</p>
        </div>
        <div class="array-button">
            <button class="array-prev"><i class="fal fa-arrow-left"></i></button>
            <button class="array-next"><i class="fal fa-arrow-right"></i></button>
        </div>
        <div class="swiper team-slider">
            <div class="swiper-wrapper">
                @foreach($featuredAuthors as $author)
                <div class="swiper-slide">
                    <div class="team-box-items">
                        <div class="team-image">
                            <div class="thumb">
                                <img src="{{ asset('user/assets/img/team/01.jpg') }}" alt="{{ $author->name }}"> {{-- Placeholder --}}
                            </div>
                            <div class="shape-img">
                                <img src="{{ asset('user/assets/img/team/shape-img.png') }}" alt="img">
                            </div>
                        </div>
                        <div class="team-content text-center">
                            <h6><a href="{{ route('user.team-details', $author) }}">{{ $author->name }}</a></h6>
                            <p>{{ $author->books_count }} Published Books</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Wishlist Functionality Script (Clean - No Alerts) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    // Handle wishlist toggle clicks
    document.querySelectorAll('.wishlist-toggle').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const bookId = this.dataset.id;
            const currentAction = this.dataset.action;
            const icon = this.querySelector('i');
            const isAuth = {{ auth()->check() ? 'true' : 'false' }};
            
            // Guest user handling
            if (!isAuth) {
                window.location.href = '{{ route('login') }}';
                return;
            }
            
            // Show loading state
            const originalClass = icon.className;
            icon.className = 'fas fa-spinner fa-spin';
            
            // Determine request details
            const url = currentAction === 'add' 
                ? `/wishlist/add/${bookId}` 
                : `/wishlist/remove/${bookId}`;
            const method = currentAction === 'add' ? 'POST' : 'DELETE';
            
            // Send request
            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI state silently
                    if (currentAction === 'add') {
                        icon.className = 'fas fa-heart';
                        this.dataset.action = 'remove';
                        this.classList.add('text-danger');
                    } else {
                        icon.className = 'far fa-heart';
                        this.dataset.action = 'add';
                        this.classList.remove('text-danger');
                    }
                } else {
                    // Revert icon on failure
                    icon.className = originalClass;
                    console.error('Wishlist update failed:', data.message);
                }
            })
            .catch(error => {
                console.error('Wishlist error:', error);
                icon.className = originalClass;
            });
        });
    });
});
</script>

<style>
    /* Smooth wishlist icon transitions */
    .wishlist-toggle i {
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }
    .wishlist-toggle:hover i {
        transform: scale(1.2);
    }
</style>
@endsection