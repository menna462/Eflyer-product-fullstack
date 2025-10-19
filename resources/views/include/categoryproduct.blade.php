@extends('index')
@section('page-title', 'Product')
@section('content')

<style>
    .product-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .product-card img {
        height: 250px;
        object-fit: cover;
    }

    .product-title {
        font-weight: bold;
        font-size: 18px;
        color: #333;
    }

    .product-price {
        color: #28a745;
        font-weight: bold;
        font-size: 16px;
    }

    .product-description {
        color: #666;
        font-size: 14px;
    }

    .add-to-cart-btn {
        background-color: #ffc107;
        color: #000;
        border: none;
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .add-to-cart-btn:hover {
        background-color: #e0a800;
    }
</style>

<div class="container mt-5">
    <h2 class="mb-4 text-center">{{ $category->name }}</h2>

    <div class="row">
        @forelse($category->products as $product)
            <div class="col-md-4 mb-4">
                <div class="card product-card">
                    <img src="{{ asset('imges/products/' . $product->images[0]->image_path) }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="product-title">{{ $product->name }}</h5>
                        <p class="product-price">{{ $product->price }} EGP</p>
                        <p class="product-description">{{ $product->description }}</p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No products found in this category.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
