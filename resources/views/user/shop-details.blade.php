@extends('layouts.user')
@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/discount-style.css') }}">
@endpush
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

<!-- Breadcumb Section Start -->
<div class="breadcrumb-wrapper bg-cover section-padding"
    style="background-image: url({{ asset('user/assets/img/hero/breadcrumb-bg.jpg') }});">
    <div class="container">
        <div class="page-heading">
            <h1>Shop Details</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ route('user.home') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>{{ $book->title }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Shop Details Section Start -->
<section class="shop-details-section fix section-padding">
    <div class="container">
        <div class="shop-details-wrapper">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="shop-details-image">
                        <div class="tab-content">
                            <div id="thumb1" class="tab-pane fade show active">
                                <div class="shop-details-thumb">
                                    <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="{{ $book->title }}">
                                </div>
                            </div>
                        </div>
                        <ul class="nav">
                            <li class="nav-item">
                                <a href="#thumb1" data-bs-toggle="tab" class="nav-link active">
                                    <img src="{{ $book->cover_image ? asset('uploads/books/' . $book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="Thumbnail" width="60">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="shop-details-content">
                        <div class="title-wrapper">
                            <h2>{{ $book->title }}</h2>
                            <h5>{{ $book->stock > 0 ? 'In Stock' : 'Out of Stock' }}</h5>
                        </div>
                        <div class="star">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= 4)
                                    <i class="fa-solid fa-star"></i>
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                            <span>(1 Customer Reviews)</span>
                        </div>
                        <p>{{ $book->description ?? 'No description available.' }}</p>
                        
                        <!-- DISCOUNT PRICE DISPLAY -->
                        <div class="price-list">
                            @if($book->activeDiscount)
                                <h4 class="old-price"><del>${{ number_format($book->price, 2) }}</del></h4>
                                <h3 class="new-price">${{ number_format($book->final_price, 2) }}</h3>
                                <span class="discount-badge badge bg-danger mt-2 d-inline-block">
                                    @if($book->activeDiscount->discount_type === 'percentage')
                                        {{ $book->activeDiscount->discount_amount }}% OFF
                                    @else
                                        ${{ number_format($book->activeDiscount->discount_amount, 2) }} OFF
                                    @endif
                                    @if($book->activeDiscount->valid_until)
                                        • Expires: {{ $book->activeDiscount->valid_until->format('M d, Y') }}
                                    @endif
                                </span>
                            @else
                                <h3>${{ number_format($book->price, 2) }}</h3>
                            @endif
                        </div>
                        
                        <div class="cart-wrapper">
                            <div class="quantity-basket">
                                <p class="qty">
                                    @if(Auth::check())
                                        <button class="qtyminus" aria-hidden="true">−</button>
                                        <input type="number" name="qty" min="1" max="10" step="1" value="1" id="book-quantity">
                                        <button class="qtyplus" aria-hidden="true">+</button>
                                    @else
                                        <input type="number" name="qty" min="1" max="10" step="1" value="1" disabled class="form-control text-center" style="width: 70px; background-color: #f8f9fa;">
                                        <small class="text-muted d-block mt-1">Login to select quantity</small>
                                    @endif
                                </p>
                            </div>
                            <button type="button" class="theme-btn style-2" data-bs-toggle="modal" data-bs-target="#readMoreModal">
                                Read A little
                            </button>

                            <!-- Read More Modal -->
                            <div class="modal fade" id="readMoreModal" tabindex="-1" aria-labelledby="readMoreModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body" style="background-image: url({{ asset('user/assets/img/popupBg.png') }});">
                                            <div class="close-btn">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="readMoreBox">
                                                <div class="content">
                                                    <h3 id="readMoreModalLabel">{{ $book->title }}</h3>
                                                    <p>{{ $book->description ?? 'No extended description available.' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- AUTHENTICATED: Show Add to Cart button -->
                            @auth
                                <form action="{{ route('user.cart.add', $book) }}" method="POST" class="d-inline" id="add-to-cart-form">
                                    @csrf
                                    <input type="hidden" name="quantity" id="cart-quantity" value="1">
                                    <button type="submit" class="theme-btn">Add To Cart</button>
                                </form>
                            @else
                                <!-- GUEST: Show login prompt -->
                                <div class="alert alert-info mt-3 p-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Please login to add items to your cart</strong><br>
                                    <small class="mt-1 d-block">Your cart items are saved only when you're signed in</small>
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary mt-2">
                                        <i class="fas fa-sign-in-alt me-1"></i> Login to Continue
                                    </a>
                                </div>
                            @endauth

                            <div class="icon-box">
                                <a href="#" class="icon"><i class="far fa-heart"></i></a>
                                <a href="#" class="icon-2">
                                    <img src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon">
                                </a>
                            </div>
                        </div>
                        <div class="category-box">
                            <div class="category-list">
                                <ul>
                                    <li><span>SKU:</span> {{ $book->isbn ?? 'N/A' }}</li>
                                    <li><span>Category:</span> {{ optional($book->category)->name ?? 'Uncategorized' }}</li>
                                </ul>
                                <ul>
                                    <li><span>Tags:</span> {{ $book->tags ?? 'Book' }}</li>
                                    <li><span>Format:</span> {{ $book->format ?? 'Hardcover' }}</li>
                                </ul>
                                <ul>
                                    <li><span>Total page:</span> {{ $book->pages ?? 'N/A' }}</li>
                                    <li><span>Language:</span> {{ $book->language ?? 'English' }}</li>
                                </ul>
                                <ul>
                                    <li><span>Publish Year:</span> {{ $book->publish_year ?? 'N/A' }}</li>
                                    <li><span>Country:</span> {{ $book->country ?? 'United States' }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-check">
                            <div class="check-list">
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> Free shipping orders from $150</li>
                                    <li><i class="fa-solid fa-check"></i> 30 days exchange & return</li>
                                </ul>
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> Mamaya Flash Discount: Starting at 30% Off</li>
                                    <li><i class="fa-solid fa-check"></i> Safe & Secure online shopping</li>
                                </ul>
                            </div>
                        </div>
                        <div class="social-icon">
                            <h6>Also Available On:</h6>
                            <a href="#"><img src="{{ asset('user/assets/img/amazon.png') }}" alt="amazon"></a>
                            <!-- Add more as needed -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs: Description, Additional Info, Reviews -->
            <div class="single-tab section-padding pb-0">
                <ul class="nav mb-5" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="#description" data-bs-toggle="tab" class="nav-link ps-0 active">Description</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#additional" data-bs-toggle="tab" class="nav-link">Additional Information</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#review" data-bs-toggle="tab" class="nav-link">Reviews (3)</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div id="description" class="tab-pane fade show active">
                        <div class="description-items">
                            <p>{{ $book->long_description ?? $book->description ?? 'No detailed description available.' }}</p>
                        </div>
                    </div>

                    <div id="additional" class="tab-pane fade">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr><td>Availability</td><td>{{ $book->stock > 0 ? 'Available' : 'Out of Stock' }}</td></tr>
                                    <tr><td>Categories</td><td>{{ optional($book->category)->name ?? 'N/A' }}</td></tr>
                                    <tr><td>Publish Date</td><td>{{ $book->publish_date ?? 'N/A' }}</td></tr>
                                    <tr><td>Total Page</td><td>{{ $book->pages ?? 'N/A' }}</td></tr>
                                    <tr><td>Format</td><td>{{ $book->format ?? 'Hardcover' }}</td></tr>
                                    <tr><td>Country</td><td>{{ $book->country ?? 'United States' }}</td></tr>
                                    <tr><td>Language</td><td>{{ $book->language ?? 'English' }}</td></tr>
                                    <tr><td>Dimensions</td><td>{{ $book->dimensions ?? 'N/A' }}</td></tr>
                                    <tr><td>Weight</td><td>{{ $book->weight ?? 'N/A' }}</td></tr>
                                    @if($book->activeDiscount)
                                        <tr><td>Discount</td><td>
                                            @if($book->activeDiscount->discount_type === 'percentage')
                                                {{ $book->activeDiscount->discount_amount }}% off
                                            @else
                                                ${{ number_format($book->activeDiscount->discount_amount, 2) }} off
                                            @endif
                                            @if($book->activeDiscount->valid_until)
                                                (Valid until {{ $book->activeDiscount->valid_until->format('M d, Y') }})
                                            @endif
                                        </td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div id="review" class="tab-pane fade">
                        <div class="review-items">
                            <p>No reviews yet.</p>
                            <!-- You can add review form here later -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="top-ratting-book-section fix">
    <div class="container">
        <div class="section-title text-center">
            <h2 class="mb-3">Related Products</h2>
            <p>Discover more books you might like</p>
        </div>
        <div class="swiper book-slider">
            <div class="swiper-wrapper">
                @foreach($relatedBooks as $relatedBook)
                    <div class="swiper-slide">
                        <div class="shop-box-items style-2">
                            <div class="book-thumb center">
                                <a href="{{ route('user.shop-details', $relatedBook) }}">
                                    <img src="{{ $relatedBook->cover_image ? asset('uploads/books/' . $relatedBook->cover_image) : asset('user/assets/img/book/placeholder.png') }}" alt="{{ $relatedBook->title }}">
                                </a>
                                <ul class="shop-icon d-grid justify-content-center align-items-center">
                                    <li><a href="#"><i class="far fa-heart"></i></a></li>
                                    <li><a href="#"><img class="icon" src="{{ asset('user/assets/img/icon/shuffle.svg') }}" alt="svg-icon"></a></li>
                                    <li><a href="{{ route('user.shop-details', $relatedBook) }}"><i class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5>{{ optional($relatedBook->category)->name ?? 'Uncategorized' }}</h5>
                                <h3><a href="{{ route('user.shop-details', $relatedBook) }}">{{ Str::limit($relatedBook->title, 40) }}</a></h3>
                                <ul class="price-list">
                                    @if($relatedBook->activeDiscount)
                                        <li class="old-price"><del>${{ number_format($relatedBook->price, 2) }}</del></li>
                                        <li class="new-price">${{ number_format($relatedBook->final_price, 2) }}</li>
                                    @else
                                        <li>${{ number_format($relatedBook->price, 2) }}</li>
                                    @endif
                                </ul>
                                <ul class="author-post">
                                    <li class="authot-list">
                                        <span class="thumb">
                                            <img src="{{ asset('user/assets/img/testimonial/client-1.png') }}" alt="author">
                                        </span>
                                        <span class="content">{{ optional($relatedBook->author)->name ?? 'Unknown' }}</span>
                                    </li>
                                  
                                </ul>
                            </div>
                            <div class="shop-button">
                                <!-- FIXED: Changed misleading button text -->
                                <a href="{{ route('user.shop-details', $relatedBook) }}" class="theme-btn">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Quantity Control Script (Only for authenticated users) -->
@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    const qtyInput = document.getElementById('book-quantity');
    const cartQtyInput = document.getElementById('cart-quantity');
    const minusBtn = document.querySelector('.qtyminus');
    const plusBtn = document.querySelector('.qtyplus');
    
    if (qtyInput && minusBtn && plusBtn) {
        minusBtn.addEventListener('click', function(e) {
            e.preventDefault();
            let val = parseInt(qtyInput.value);
            if (val > 1) {
                qtyInput.value = val - 1;
                cartQtyInput.value = qtyInput.value;
            }
        });
        
        plusBtn.addEventListener('click', function(e) {
            e.preventDefault();
            let val = parseInt(qtyInput.value);
            if (val < parseInt(qtyInput.max)) {
                qtyInput.value = val + 1;
                cartQtyInput.value = qtyInput.value;
            }
        });
        
        qtyInput.addEventListener('change', function() {
            let val = parseInt(this.value);
            if (isNaN(val) || val < 1) this.value = 1;
            if (val > parseInt(this.max)) this.value = this.max;
            cartQtyInput.value = this.value;
        });
    }
});
</script>
@endauth
</body>
@endsection