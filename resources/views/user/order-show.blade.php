@extends('layouts.user')
@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Order Details</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('user.orders') }}" class="theme-btn style-2">
                <i class="fas fa-arrow-left me-1"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i> Order Items</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->book->cover_image ? asset('uploads/books/' . $item->book->cover_image) : asset('user/assets/img/book/placeholder.png') }}" 
                                                     alt="{{ $item->book->title }}" 
                                                     width="50" 
                                                     class="rounded me-3">
                                                <span>{{ $item->book->title }}</span>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total:</td>
                                    <td class="fw-bold fs-5">${{ number_format($order->total_amount ?? 0, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Order Information</h5>
                </div>
                <div class="card-body p-4">
                    <p><strong>Order ID:</strong> #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'processing' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($order->status ?? 'pending') }}
                        </span>
                    </p>
                    @if($order->payment)
                        <p><strong>Payment Method:</strong> {{ $order->payment->payment_method ?? 'N/A' }}</p>
                        <p><strong>Payment Status:</strong> 
                            <span class="badge bg-{{ $order->payment->status === 'completed' ? 'success' : 'secondary' }}">
                                {{ ucfirst($order->payment->status ?? 'pending') }}
                            </span>
                        </p>
                    @endif
                </div>
            </div>

            @if($order->shippingAddress)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="fas fa-shipping-fast me-2"></i> Shipping Address</h5>
                    </div>
                    <div class="card-body p-4">
                        <p>{{ $order->shippingAddress->full_name }}</p>
                        <p>{{ $order->shippingAddress->address_line1 }}</p>
                        @if($order->shippingAddress->address_line2)
                            <p>{{ $order->shippingAddress->address_line2 }}</p>
                        @endif
                        <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}</p>
                        <p>{{ $order->shippingAddress->country }}</p>
                        <p><strong>Phone:</strong> {{ $order->shippingAddress->phone }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection