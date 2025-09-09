{{-- resources/views/admin/products/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
    <div class="container">
        <h1>Add New Product</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form', ['buttonText' => 'Add Product'])
        </form>
    </div>
@endsection
