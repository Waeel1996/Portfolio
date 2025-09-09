@extends('layouts.app')

@section('title', 'My Orders - E-Commerce Store')

@section('content')
    <div class="container">
        <h2 class="mb-4">My Orders</h2>

        @if($orders->count() > 0)
            <div class="row">
                @foreach($orders as $order)
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <strong>Order #{{ $order->id }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <div class="col-md-3">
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
                                    <div class="col-md-3 text-end">
                                        <strong class="text-primary">${{ number_format($order->total_amount, 2) }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6>Items ({{ $order->orderItems->count() }})</h6>
                                        @foreach($order->orderItems->take(3) as $item)
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="me-3">
                                                    @if($item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                                             alt="{{ $item->product->name }}"
                                                             class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                             style="width: 40px; height: 40px;">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <small>{{ $item->product->name }} × {{ $item->quantity }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($order->orderItems->count() > 3)
                                            <small class="text-muted">and {{ $order->orderItems->count() - 3 }} more items...</small>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-receipt fa-5x text-muted mb-4"></i>
                <h3>No orders yet</h3>
                <p class="text-muted mb-4">Start shopping to see your orders here</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
@endsection
