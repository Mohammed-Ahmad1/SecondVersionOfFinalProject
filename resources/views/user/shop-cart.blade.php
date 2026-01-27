@extends('layouts.user')

@section('content')

<!-- Cursor follower -->
<div class="cursor-follower"></div>

<!-- Back To Top start -->
<button id="back-top" class="back-to-top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Breadcumb Section Start -->
<div class="breadcrumb-wrapper bg-cover section-padding"
    style="background-image: url({{ asset('user/assets/img/hero/breadcrumb-bg.jpg') }});">
    <div class="container">
        <div class="page-heading">
            <h1>Shopping Cart</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ route('user.home') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Shopping Cart</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Cart Section Start -->
<section class="cart-section section-padding pb-0">
    <div class="container">
        <div class="main-cart-wrapper">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error Alert --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($cart && $cart->items->count() > 0)

                {{-- Applied Coupon Badge --}}
                @if(session('applied_coupon'))
                    <div class="alert alert-success mb-4 coupon-alert">
                        <i class="fas fa-tag me-2"></i>
                        <strong>Coupon Applied:</strong> 
                        <code>{{ session('applied_coupon.code') }}</code>
                        @if(session('applied_coupon.discount_type') === 'percentage')
                            -{{ session('applied_coupon.discount_value') }}% OFF
                        @else
                            -${{ number_format(session('applied_coupon.discount_value'), 2) }} OFF
                        @endif
                        <span class="ms-3">
                            <strong>Discount:</strong> ${{ number_format(session('coupon_discount', 0), 2) }}
                        </span>
                        <a href="#" class="text-dark ms-3"
                           onclick="event.preventDefault(); document.getElementById('remove-coupon-form').submit();">
                            <i class="fas fa-times me-1"></i>Remove
                        </a>

                        <form id="remove-coupon-form"
                              action="{{ route('user.cart.remove-coupon') }}"
                              method="POST"
                              style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @endif

                {{-- Coupon Application Form --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form action="{{ route('user.cart.apply-coupon') }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <input 
                                    type="text" 
                                    name="coupon_code" 
                                    class="form-control @error('coupon_code') is-invalid @enderror" 
                                    placeholder="Enter coupon code"
                                    value="{{ old('coupon_code') }}"
                                    required>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-tags me-1"></i> Apply Coupon
                                </button>
                            </div>
                            @error('coupon_code')
                                <div class="text-danger mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart->items as $item)
                                @if($item->book)
                                    <tr>
                                        <td>
                                            <span class="d-flex gap-3 align-items-center">
                                                <span class="cart">
                                                    @php
                                                        // Try multiple path formats to find the image
                                                        $coverImage = $item->book->cover_image;
                                                        $imagePath = asset('user/assets/img/book/placeholder.png');
                                                        
                                                        if ($coverImage) {
                                                            // Try storage path (with symlink)
                                                            if (file_exists(public_path('storage/' . $coverImage))) {
                                                                $imagePath = asset('storage/' . $coverImage);
                                                            } 
                                                            // Try uploads path
                                                            elseif (file_exists(public_path('uploads/books/' . $coverImage))) {
                                                                $imagePath = asset('uploads/books/' . $coverImage);
                                                            } 
                                                            // Try direct storage/books path
                                                            elseif (file_exists(public_path('storage/books/' . $coverImage))) {
                                                                $imagePath = asset('storage/books/' . $coverImage);
                                                            }
                                                            // If cover_image is a full path
                                                            elseif (file_exists(public_path($coverImage))) {
                                                                $imagePath = asset($coverImage);
                                                            }
                                                        }
                                                    @endphp
                                                    <img 
                                                        src="{{ $imagePath }}" 
                                                        alt="{{ $item->book->title }}" 
                                                        width="60" 
                                                        class="rounded"
                                                        onerror="this.onerror=null; this.src='{{ asset('user/assets/img/book/placeholder.png') }}'">
                                                </span>
                                                <span class="cart-title">
                                                    <a href="{{ route('user.shop-details', $item->book->id) }}" class="text-decoration-none">
                                                        {{ $item->book->title }}
                                                    </a>
                                                    @if($item->book->discount_amount > 0)
                                                        <span class="discount-badge badge bg-danger mt-1 d-inline-block">
                                                            @if($item->book->discount_type === 'percentage')
                                                                {{ $item->book->discount_amount }}% OFF
                                                            @else
                                                                ${{ number_format($item->book->discount_amount, 2) }} OFF
                                                            @endif
                                                        </span>
                                                    @endif
                                                </span>
                                            </span>
                                        </td>

                                        <td>
                                            @if($item->book->discount_amount > 0)
                                                @php
                                                    $discountedPrice = $item->book->discount_type === 'percentage' 
                                                        ? $item->book->price - ($item->book->price * $item->book->discount_amount / 100)
                                                        : $item->book->price - $item->book->discount_amount;
                                                @endphp
                                                <div class="price-display">
                                                    <span class="old-price"><del>${{ number_format($item->book->price, 2) }}</del></span><br>
                                                    <span class="new-price">${{ number_format($discountedPrice, 2) }}</span>
                                                </div>
                                            @else
                                                <span class="cart-price">${{ number_format($item->book->price, 2) }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <form action="{{ route('user.cart.update') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="qty[{{ $item->id }}]" value="{{ max(1, $item->quantity - 1) }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" 
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>-</button>
                                            </form>
                                            
                                            <span class="mx-2 fw-bold">{{ $item->quantity }}</span>
                                            
                                            <form action="{{ route('user.cart.update') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="qty[{{ $item->id }}]" value="{{ $item->quantity + 1 }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                                            </form>
                                        </td>

                                        <td>
                                            @php
                                                $itemTotal = $item->book->discount_amount > 0 
                                                    ? ($item->book->discount_type === 'percentage' 
                                                        ? $item->book->price - ($item->book->price * $item->book->discount_amount / 100)
                                                        : $item->book->price - $item->book->discount_amount)
                                                    : $item->book->price;
                                                $lineTotal = $itemTotal * $item->quantity;
                                            @endphp
                                            @if($item->book->discount_amount > 0)
                                                <div class="price-display">
                                                    <span class="old-price"><del>${{ number_format($item->book->price * $item->quantity, 2) }}</del></span><br>
                                                    <span class="new-price fw-bold">${{ number_format($lineTotal, 2) }}</span>
                                                </div>
                                            @else
                                                <span class="cart-total fw-bold">${{ number_format($lineTotal, 2) }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <form action="{{ route('user.cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0" title="Remove from cart">
                                                    <i class="fas fa-trash fs-5"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <a href="{{ route('user.shop') }}" class="theme-btn style-2">
                            <i class="fas fa-arrow-left me-1"></i> Continue Shopping
                        </a>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="cart-summary p-4 bg-light rounded">
                            <h5 class="mb-3">Order Summary</h5>
                            
                            @php
                                // Calculate original subtotal and discount total
                                $originalSubtotal = 0;
                                $discountTotal = 0;
                                foreach($cart->items as $item) {
                                    if ($item->book) {
                                        $originalPrice = $item->book->price * $item->quantity;
                                        $originalSubtotal += $originalPrice;
                                        
                                        if ($item->book->discount_amount > 0) {
                                            $discountedPrice = $item->book->discount_type === 'percentage' 
                                                ? $item->book->price - ($item->book->price * $item->book->discount_amount / 100)
                                                : $item->book->price - $item->book->discount_amount;
                                            $discountTotal += ($item->book->price - $discountedPrice) * $item->quantity;
                                        }
                                    }
                                }
                            @endphp

                            @if($discountTotal > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Original Subtotal:</span>
                                    <span>${{ number_format($originalSubtotal, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-success fw-bold">
                                    <span>Book Discounts:</span>
                                    <span>-${{ number_format($discountTotal, 2) }}</span>
                                </div>
                                <hr>
                            @endif

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>

                            {{-- Coupon Discount --}}
                            @if(session('coupon_discount') && session('applied_coupon'))
                                <div class="d-flex justify-content-between mb-2 text-success fw-bold">
                                    <span>
                                        Coupon ({{ session('applied_coupon.code') }}):
                                    </span>
                                    <span>-${{ number_format(session('coupon_discount'), 2) }}</span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>Free</span>
                            </div>

                            <hr class="my-3">
                            
                            <div class="d-flex justify-content-between mb-3">
                                <h5 class="mb-0">Total:</h5>
                                <h4 class="mb-0 text-primary">
                                <div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Total:</h5>
    <h4 class="mb-0 text-primary">
        ${{ number_format($finalTotal ?? $total ?? 0, 2) }}
    </h4>
</div>
                                </h4>
                            </div>
                            
                            <a href="{{ route('user.checkout') }}" class="theme-btn w-100 py-3">
                                <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                            </a>
                            
                            @if($discountTotal > 0 || session('coupon_discount'))
                                <p class="mt-3 mb-0 text-muted small">
                                    <i class="fas fa-info-circle me-1"></i> 
                                    Prices include book discounts. 
                                    @if(session('applied_coupon'))
                                        Coupon applied on discounted subtotal.
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

            @else
                <div class="empty-cart text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                    </div>
                    <h4 class="mb-3">Your cart is empty</h4>
                    <p class="text-muted mb-4">Add some books to your cart to see them here!</p>
                    <a href="{{ route('user.shop') }}" class="theme-btn">
                        <i class="fas fa-book-reader me-1"></i> Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

<style>
    .cart-table td {
        vertical-align: middle;
        padding: 15px 10px;
    }
    
    .cart-table .cart-title {
        display: block;
    }
    
    .price-display {
        text-align: left;
    }
    
    .old-price {
        color: #999;
        font-size: 0.9rem;
        text-decoration: line-through;
        display: block;
    }
    
    .new-price {
        color: #dc3545;
        font-weight: 700;
        font-size: 1.1rem;
        display: block;
    }
    
    .cart-summary {
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .empty-cart {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 40px 20px;
        margin: 20px 0;
    }
    
    .discount-badge {
        font-size: 0.75rem;
        padding: 3px 8px;
        margin-top: 3px;
        display: inline-block;
    }
    
    .cart img {
        border-radius: 4px;
        object-fit: cover;
        height: 60px;
        width: 60px;
    }
    
    .coupon-alert {
        position: relative;
        padding-right: 100px;
    }
    
    .coupon-alert a {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
    }
    
    @media (max-width: 768px) {
        .cart-table {
            font-size: 0.9rem;
        }
        
        .cart-table td {
            padding: 10px 5px;
            font-size: 0.95rem;
        }
        
        .price-display {
            font-size: 0.9rem;
        }
        
        .discount-badge {
            font-size: 0.7rem;
            padding: 2px 6px;
        }
        
        .cart-summary {
            margin-top: 20px;
        }
        
        .coupon-alert {
            padding-right: 15px;
        }
        
        .coupon-alert a {
            position: static;
            transform: none;
            display: block;
            margin-top: 10px;
        }
    }
</style>

@endsection