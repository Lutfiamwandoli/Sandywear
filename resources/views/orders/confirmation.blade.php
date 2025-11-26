@extends('layouts.main')

@section('title', 'Order Confirmation')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="text-success mb-3">Order Placed Successfully!</h1>
                <p class="lead text-muted">Thank you for your order. We'll send you a confirmation email shortly.</p>
            </div>

            <!-- Order Details Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>Order Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Order Number</h6>
                            <p class="fw-bold fs-5">{{ $order->order_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Order Date</h6>
                            <p>{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Status</h6>
                            <span class="badge bg-warning fs-6">{{ $order->status_label }}</span>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Total Amount</h6>
                            <p class="fw-bold text-primary fs-5">{{ $order->formatted_total_amount }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted">Shipping Address</h6>
                        <p>{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-bag me-2"></i>Order Items ({{ $order->orderItems->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @foreach($order->orderItems as $item)
                        <div class="border-bottom p-4">
                            <div class="row align-items-center">
                                <!-- Product Image -->
                                <div class="col-md-2 mb-3 mb-md-0">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             class="img-fluid rounded" alt="{{ $item->product->name }}" 
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary d-flex align-items-center justify-content-center rounded" 
                                             style="width: 80px; height: 80px;">
                                            <i class="bi bi-image text-white"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                    @if($item->variant)
                                        <br><small class="text-muted">
                                            {{ $item->variant->size ?? '' }} 
                                            {{ $item->variant->color ? '- ' . $item->variant->color : '' }}
                                        </small>
                                    @endif
                                </div>

                                <!-- Quantity & Price -->
                                <div class="col-md-2 mb-3 mb-md-0 text-center">
                                    <div class="fw-bold">Qty: {{ $item->quantity }}</div>
                                    <small class="text-muted">{{ $item->formatted_price }} each</small>
                                </div>

                                <!-- Total -->
                                <div class="col-md-2 text-md-end">
                                    <div class="fw-bold">{{ $item->formatted_total_price }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calculator me-2"></i>Order Summary
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = $order->orderItems->sum('total_price');
                        $shipping = $order->total_amount - $subtotal;
                    @endphp
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal ({{ $order->orderItems->count() }} items)</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>
                            @if($shipping == 0)
                                <span class="text-success">FREE</span>
                            @else
                                Rp {{ number_format($shipping, 0, ',', '.') }}
                            @endif
                        </span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary">{{ $order->formatted_total_amount }}</strong>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>What's Next?
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <i class="bi bi-envelope-check fs-2 text-primary mb-2"></i>
                            <h6>Confirmation Email</h6>
                            <p class="small text-muted">You'll receive an order confirmation email within 5 minutes.</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="bi bi-credit-card fs-2 text-warning mb-2"></i>
                            <h6>Payment Processing</h6>
                            <p class="small text-muted">Complete your payment using the selected method.</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="bi bi-truck fs-2 text-success mb-2"></i>
                            <h6>Shipping</h6>
                            <p class="small text-muted">Your order will be shipped within 1-2 business days.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary me-3">
                    <i class="bi bi-eye me-2"></i>View Order Details
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary me-3">
                    <i class="bi bi-shop me-2"></i>Continue Shopping
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-2"></i>My Orders
                </a>
            </div>

            <!-- Contact Info -->
            <div class="alert alert-info mt-4">
                <div class="d-flex">
                    <i class="bi bi-info-circle me-3 mt-1"></i>
                    <div>
                        <h6 class="alert-heading">Need Help?</h6>
                        <p class="mb-0">
                            If you have any questions about your order, please contact our customer service at 
                            <strong>+62 21 1234 5678</strong> or email us at 
                            <strong>support@sandywear.com</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
