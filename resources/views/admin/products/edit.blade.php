{{-- resources/views/admin/products/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="container">
        <h1>Edit Product: {{ $product->name }}</h1>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.products._form', ['buttonText' => 'Update Product'])
        </form>
    </div>
@endsection
