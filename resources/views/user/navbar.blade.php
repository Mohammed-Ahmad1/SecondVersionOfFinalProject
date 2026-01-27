<!-- Header Section Start (navbar) -->
<header id="header-stiscky" class="header-1">
    <div class="container-fluid">
        <div class="mega-menu-wrapper">
            <div class="header-main">

                <!-- LOGO -->
                <div class="logo">
                    <a href="{{ route('user.home') }}" class="header-logo">
                        {{-- <img src="{{ asset('user/assets/img/logo/logo.svg') }}" alt="logo-img"> --}}
                    </a>
                    <a href="{{ route('user.home') }}" class="header-logo-2 d-none">
                        {{-- <img src="{{ asset('user/assets/img/logo/logo.svg') }}" alt="logo-img"> --}}
                    </a>
                </div>

                <!-- MENU -->
                <div class="mean__menu-wrapper">
                    <div class="main-menu">
                        <nav id="mobile-menu" style="display: block;">
                            <ul>
                                <li><a href="{{ route('user.home') }}">Home</a></li>

                                <li>
                                    <a href="{{ route('user.shop') }}">
                                        Shop
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('user.shop') }}">Shop</a></li>
                                        <li><a href="{{ route('user.wishlist') }}">Wishlist</a></li>
                                        <li><a href="{{ route('user.checkout') }}">Checkout</a></li>
                                    </ul>
                                </li>

                                <li class="has-dropdown">
                                    <a href="{{ route('user.about') }}">
                                        Pages
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <ul class="submenu">
                                        <li><a href="{{ route('user.about') }}">About Us</a></li>
                                        <li><a href="{{ route('user.team') }}">Author</a></li>
                                        <li><a href="{{ route('user.faq') }}">Faq's</a></li>
                                    </ul>
                                </li>

                                <li><a href="{{ route('user.contact') }}">Contact</a></li>

                                {{-- AUTH MENU --}}
                                @guest
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                @else
                                    <li class="has-dropdown">
                                        <a href="#">
                                            {{ auth()->user()->name }}
                                            <i class="fas fa-angle-down"></i>
                                        </a>
                                        <ul class="submenu">
                                            <li>
                                                <a href="{{ route('user.profile') }}" 
                                                   class="{{ request()->routeIs('user.profile') ? 'active-item' : '' }}">
                                                    <i></i>My Profile
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.orders') }}" 
                                                   class="{{ request()->routeIs('user.orders') ? 'active-item' : '' }}">
                                                    <i></i>My Orders
                                                </a>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="dropdown-logout-btn">
                                                        <i></i>Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </li>
                                @endguest
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="header-right d-flex justify-content-end align-items-center">
                    <!-- SEARCH ICON -->
                    <a href="#0" class="search-trigger search-icon style-2 d-xl-none">
                        <i class="fa-regular fa-magnifying-glass"></i>
                    </a>

                    {{-- WISHLIST ICON --}}
                    <ul class="header-icon">
                        <li>
                            <a href="{{ route('user.wishlist') }}">
                                <i class="fa-regular fa-heart"></i>
                                @php
                                    $wishlistCount = auth()->check() 
                                        ? auth()->user()->wishlists()->count() 
                                        : 0;
                                @endphp
                                @if($wishlistCount > 0)
                                    <span class="number">{{ $wishlistCount }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>

                    {{-- CART ICON & DROPDOWN --}}
                    <div class="menu-cart">
                        @php
                            if (auth()->check()) {
                                $cart = \App\Models\Cart::where('user_id', auth()->id())
                                            ->with(['items.book' => function($q) {
                                                $q->where('status', 'Active');
                                            }])
                                            ->first();
                                
                                $cartItems = $cart 
                                    ? $cart->items->filter(fn($item) => $item->book !== null) 
                                    : collect();
                                
                                $cartCount = $cartItems->sum('quantity');
                                $cartTotal = $cartItems->sum(fn($item) => $item->book->price * $item->quantity);
                            } else {
                                $cartItems = collect();
                                $cartCount = 0;
                                $cartTotal = 0;
                            }
                        @endphp

                        <div class="cart-box">
                            @if($cartItems->count())
                                <ul>
                                    @foreach($cartItems as $item)
                                        <li>
                                            <img 
                                                src="{{ $item->book->cover_image 
                                                    ? asset('storage/' . $item->book->cover_image) 
                                                    : asset('user/assets/img/book/placeholder.png') }}" 
                                                alt="{{ $item->book->title }}">
                                            <div class="cart-product">
                                                <div class="cart-ctx">
                                                    <a href="{{ route('user.shop-details', $item->book->id) }}">
                                                        {{ $item->book->title }}
                                                    </a>
                                                    <span>${{ number_format($item->book->price, 2) }}</span>
                                                </div>
                                                <form action="{{ route('user.cart.remove', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-transparent border-0" title="Remove item">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="shopping-items">
                                    <span>Total:</span>
                                    <span>${{ number_format($cartTotal, 2) }}</span>
                                </div>
                                <div class="cart-button mb-4">
                                    <a href="{{ route('user.shop-cart') }}" class="theme-btn">View Cart</a>
                                </div>
                            @else
                                <p class="text-center px-3 py-2">Your cart is empty</p>
                            @endif
                        </div>

                        <a href="{{ route('user.shop-cart') }}" class="cart-icon">
                            <i class="fa-sharp fa-regular fa-bag-shopping"></i>
                            @if($cartCount > 0)
                                <span class="number">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </div>

                    <!-- MOBILE MENU -->
                    <div class="header__hamburger d-xl-none my-auto">
                        <div class="sidebar__toggle">
                            <i class="fas fa-bars"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- INLINE CSS FOR NAVBAR --}}
<style>
    /* Remove hardcoded cart count from pseudo-element */
    .header-1 .header-main .header-right .menu-cart .cart-icon::before {
        display: none !important;
    }

    /* Style for dynamic cart count badge */
    .header-1 .header-main .header-right .menu-cart .cart-icon .number {
        position: absolute;
        top: -7px;
        right: -8px;
        width: 20px;
        line-height: 20px;
        height: 20px;
        border-radius: 50px;
        background-color: var(--theme);
        color: var(--white);
        font-size: 12px;
        text-align: center;
        font-weight: 500;
        display: inline-block;
    }

    /* Wishlist count badge */
    .header-1 .header-main .header-right .header-icon li a .number {
        position: absolute;
        top: -9px;
        right: -6px;
        width: 18px;
        height: 18px;
        border-radius: 50px;
        line-height: 18px;
        text-align: center;
        background-color: var(--theme);
        color: var(--white);
        font-size: 10px;
        font-weight: 400;
    }

    /* Highlight current page in user dropdown */
    .submenu li a.active-item {
        background-color: #f8f9ff !important;
        color: #4361ee !important;
        font-weight: 500;
        position: relative;
        padding-left: 18px;
    }
    .submenu li a.active-item::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #4361ee;
    }
    .submenu li a.active-item:hover {
        background-color: #f0f3ff !important;
        color: #3a56e0 !important;
    }
    
    /* Improve logout button styling */
    .dropdown-logout-btn {
        background: none !important;
        border: none !important;
        padding: 10px 20px !important;
        width: 100% !important;
        text-align: left !important;
        color: #e74c3c !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        border-radius: 4px !important;
        transition: all 0.2s ease !important;
    }
    .dropdown-logout-btn:hover {
        background-color: #fff5f5 !important;
        color: #c0392b !important;
        transform: translateX(3px);
    }
    .dropdown-logout-btn i {
        margin-right: 6px !important;
    }
</style>