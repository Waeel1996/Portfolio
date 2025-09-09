@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - E-Commerce Store')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order #{{ $order->id }}</h2>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Items</h5>
                    </div>
                    <div class="card-body">
                        @foreach($order->orderItems as $item)
                            <div class="row align-items-center border-bottom py-3">
                                <div class="col-md-2">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                             alt="{{ $item->product->name }}"
                                             class="img-fluid rounded">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-5">
                                    <h6>{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                </div>
                                <div class="col-md-2">
                                    <span>${{ number_format($item->price, 2) }}</span>
                                </div>
                                <div class="col-md-1">
                                    <span>× {{ $item->quantity }}</span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <strong>${{ number_format($item->subtotal, 2) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Order Date</span>
                            <span>{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status</span>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'confirmed' => 'info',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$order->status] }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong class="text-primary">${{ number_format($order->total_amount, 2) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <h6>{{ $order->user->name }}</h6>
                        <p class="mb-2">{{ $order->phone }}</p>
                        <p class="mb-2">{{ $order->shipping_address }}</p>
                        @if($order->notes)
                            <hr>
                            <h6>Order Notes</h6>
                            <p class="text-muted">{{ $order->notes }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
