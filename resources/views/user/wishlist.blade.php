@extends('layouts.user')

@section('content')

<!-- Make sure your layout (layouts/user.blade.php) has: -->
{{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

<!-- Cursor follower -->
<div class="cursor-follower"></div>

<!-- Back To Top start -->
<button id="back-top" class="back-to-top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Breadcrumb Section Start -->
<div class="breadcrumb-wrapper bg-cover section-padding"
    style="background-image: url({{ asset('user/assets/img/hero/breadcrumb-bg.jpg') }});">
    <div class="container">
        <div class="page-heading">
            <h1>Wishlist</h1>
            <div class="page-header">
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                    <li><a href="{{ route('user.home') }}">Home</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i></li>
                    <li>Wishlist</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Wishlist Section Start -->
<div class="cart-section section-padding pb-0">
    <div class="container">
        <div class="main-cart-wrapper">
            <div class="row">
                <div class="col-12">
                    
                    {{-- Success Alert --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($wishlist->count() > 0) {{-- ✅ Fixed variable name --}}
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($wishlist as $item) {{-- ✅ --}}
                                        @if($item->book)
                                            <tr>
                                                <td>
                                                    <span class="d-flex gap-5 align-items-center">
                                                        <a href="#" class="remove-from-wishlist" data-id="{{ $item->id }}" title="Remove from wishlist">
                                                            <img src="{{ asset('user/assets/img/icon/icon-9.svg') }}" alt="Remove">
                                                        </a>
                                                        <span class="cart">
                                                            @php
                                                                $coverImage = $item->book->cover_image;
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
                                                                alt="{{ $item->book->title }}" 
                                                                width="60"
                                                                onerror="this.onerror=null; this.src='{{ asset('user/assets/img/book/placeholder.png') }}'">
                                                        </span>
                                                        <span class="cart-title">
                                                            <a href="{{ route('user.shop-details', $item->book->id) }}">
                                                                {{ $item->book->title }}
                                                            </a>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="cart-price">${{ number_format($item->book->price, 2) }}</span>
                                                </td>
                                                <td>
                                                    @if($item->book->stock > 0)
                                                        <span class="stock-title">In Stock</span>
                                                    @else
                                                        <span class="stock-title-two">Out Of Stock</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('user.shop-details', $item->book->id) }}" class="theme-btn style-2 btn-sm">
                                                        View Details
                                                    </a>
                                                    <form action="{{ route('user.cart.add', $item->book->id) }}" method="POST" class="d-inline mt-2">
                                                        @csrf
                                                        <button type="submit" class="theme-btn btn-sm mt-1">
                                                            Add to Cart
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-heart fa-4x text-muted"></i>
                            </div>
                            <h4>Your wishlist is empty.</h4>
                            <p>Add your favorite books to keep track of them!</p>
                            <a href="{{ route('user.shop') }}" class="theme-btn mt-3">
                                <i class="fas fa-book-reader me-1"></i> Start Shopping
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (!csrfToken) {
            console.error('CSRF token missing! Check your layout.');
            return;
        }

        document.querySelectorAll('.remove-from-wishlist').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const wishlistId = this.getAttribute('data-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, remove it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Removing...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`/wishlist/remove/${wishlistId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            // If response is not OK, try to parse JSON anyway, or reject
                            if (response.ok) {
                                return response.json();
                            } else {
                                return response.json().catch(() => {
                                    throw new Error(`HTTP ${response.status}`);
                                });
                            }
                        })
                        .then(data => {
                            if (data && data.success) {
                                Swal.fire(
                                    'Removed!',
                                    'The book has been removed from your wishlist.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                throw new Error('Server returned success=false');
                            }
                        })
                        .catch(error => {
                            console.error('Wishlist removal error:', error);
                            Swal.fire(
                                'Error!',
                                'Failed to remove the book. Please try again.',
                                'error'
                            );
                        });
                    }
                });
            });
        });
    });
</script>

<style>
    .stock-title {
        color: #28a745;
        font-weight: 600;
    }
    
    .stock-title-two {
        color: #dc3545;
        font-weight: 600;
    }
    
    .cart-title a {
        text-decoration: none;
        color: #333;
        font-weight: 600;
    }
    
    .cart-title a:hover {
        color: #007bff;
    }
    
    .cart img {
        border-radius: 4px;
        object-fit: cover;
        height: 60px;
        width: 60px;
    }
</style>

@endsection