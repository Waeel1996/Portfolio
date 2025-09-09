@extends('layouts.app')

@section('title', 'Shopping Cart - E-Commerce Store')

@section('content')
    <div class="container">
        <h2 class="mb-4">Shopping Cart</h2>

        @if($cartItems->count() > 0)
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            @foreach($cartItems as $item)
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
                                    <div class="col-md-4">
                                        <h6>{{ $item->product->name }}</h6>
                                        <small class="text-muted">{{ $item->product->category->name }}</small>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-primary">${{ number_format($item->product->price, 2) }}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                   min="1" max="{{ $item->product->stock_quantity }}"
                                                   class="form-control form-control-sm"
                                                   onchange="this.form.submit()">
                                        </form>
                                    </div>
                                    <div class="col-md-1">
                                        <span class="fw-bold">${{ number_format($item->subtotal, 2) }}</span>
                                    </div>
                                    <div class="col-md-1">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Remove this item?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach

                            <div class="text-end mt-3">
                                <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-secondary"
                                            onclick="return confirm('Clear entire cart?')">
                                        Clear Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total</strong>
                                <strong class="text-primary">${{ number_format($total, 2) }}</strong>
                            </div>

                            <a href="{{ route('orders.checkout') }}" class="btn btn-primary w-100 btn-lg">
                                Proceed to Checkout
                            </a>

                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted mb-4">Add some products to get started</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
@endsection
