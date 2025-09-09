@extends('layouts.app')

@section('title', $product->name . ' - E-Commerce Store')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center" style="height: 400px;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="img-fluid" style="max-height: 350px;">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="fas fa-image fa-5x text-muted"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <h1 class="mb-3">{{ $product->name }}</h1>

                <div class="mb-3">
                    <span class="badge bg-secondary">{{ $product->category->name }}</span>
                </div>

                <div class="mb-3">
                    <span class="h2 text-primary">${{ number_format($product->price, 2) }}</span>
                </div>

                <div class="mb-3">
                    @if($product->stock_quantity > 0)
                        <span class="text-success">
                        <i class="fas fa-check-circle"></i>
                        {{ $product->stock_quantity }} items in stock
                    </span>
                    @else
                        <span class="text-danger">
                        <i class="fas fa-times-circle"></i>
                        Out of stock
                    </span>
                    @endif
                </div>

                <div class="mb-4">
                    <h5>Description</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>

                @auth
                    @if($product->stock_quantity > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control"
                                           value="1" min="1" max="{{ $product->stock_quantity }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg mt-3">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    @endif
                @else
                    <div class="alert alert-info">
                        <a href="{{ route('login') }}">Login</a> to add items to cart
                    </div>
                @endauth
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">Related Products</h3>
                    <div class="row">
                        @foreach($relatedProducts as $relatedProduct)
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card h-100 shadow-sm product-card">
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                        @if($relatedProduct->image)
                                            <img src="{{ asset('storage/' . $relatedProduct->image) }}"
                                                 alt="{{ $relatedProduct->name }}"
                                                 class="img-fluid" style="max-height: 130px;">
                                        @else
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                                        <p class="card-text text-primary">${{ number_format($relatedProduct->price, 2) }}</p>
                                        <a href="{{ route('products.show', $relatedProduct->id) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
