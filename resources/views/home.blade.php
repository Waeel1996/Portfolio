@php
    $categorySettings = [
        'electronics' => [
            'icon' => 'fas fa-microchip',
            'color' => 'text-info'
        ],
        'books' => [
            'icon' => 'fas fa-book',
            'color' => 'bg-light'
        ],
        'clothing' => [
            'icon' => 'fas fa-tshirt',
            'color' => 'text-primary'
        ],
        'home-garden' => [
            'icon' => 'fas fa-seedling',
            'color' => 'text-success'
        ],
        'sports' => [
            'icon' => 'fas fa-football-ball',
            'color' => 'text-danger'
        ],
        'toys' => [
            'icon' => 'fas fa-puzzle-piece',
            'color' => 'text-warning'
        ],
        'beauty-personal-care' => [
            'icon' => 'fas fa-spa',
            'color' => 'text-pink'
        ],
        'pet-supplies' => [
            'icon' => 'fas fa-paw',
            'color' => 'text-brown'
        ],
        'default' => [
            'icon' => 'fas fa-tag',
            'color' => 'text-secondary'
        ]
    ];
@endphp
@push('styles')
    <style>
        .category-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
        }
        .text-pink {
            color: #e83e8c !important;
        }
        .text-brown {
            color: #8B4513 !important;
        }
    </style>
@endpush
@extends('layouts.app')

@section('title', 'Home - Totalo')

@section('content')
    <div class="container">
        <!-- Hero Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="bg-primary text-white p-5 rounded">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-4 fw-bold">Welcome to Totalo</h1>
                            <p class="lead">Discover amazing products at unbeatable prices</p>
                            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                                Shop Now <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-shopping-bag fa-5x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="row">
                    <!-- Categories Section -->
                    <div class="row mb-5">
                        <div class="col-12">
                            <h2 class="text-center mb-4">Shop by Category</h2>
                            <div class="row">
                                @foreach($categories as $category)
                                    @php
                                        // الحصول على slug الفئة
                                        $key = \Illuminate\Support\Str::slug($category->slug ?? $category->name);

                                        // الحصول على إعدادات الفئة (الأيقونة واللون) أو استخدام الإعدادات الافتراضية
                                        $settings = $categorySettings[$key] ?? $categorySettings['default'];
                                    @endphp

                                    <div class="col-md-3 col-sm-6 mb-4">
                                        <div class="card h-100 shadow-sm category-card">
                                            <div class="card-body text-center">
                                                {{-- استخدام الأيقونة واللون من المتغيرات --}}
                                                <i class="{{ $settings['icon'] }} fa-3x {{ $settings['color'] }} mb-3"></i>

                                                <h5 class="card-title">{{ $category->name }}</h5>
                                                <p class="card-text text-muted">{{ $category->products_count }} products</p>
                                                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                                   class="btn btn-outline-primary">
                                                    Browse <i class="fas fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Featured Products Section -->
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-4">Featured Products</h2>
                <div class="row">
                    @foreach($featuredProducts as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 shadow-sm product-card">
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="img-fluid" style="max-height: 180px;">
                                    @else
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit($product->description, 80) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 text-primary mb-0">${{ number_format($product->price, 2) }}</span>
                                        <small class="text-muted">{{ $product->category->name }}</small>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('products.show', $product->id) }}"
                                           class="btn btn-primary btn-sm w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
                        View All Products <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .category-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
        }
    </style>
@endpush
