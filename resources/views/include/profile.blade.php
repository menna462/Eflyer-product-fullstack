@extends('index')
@section('content')
<div class="container mt-5 mb-5">
    <!-- بيانات المستخدم -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h1 class="card-title text-primary mb-4">مرحبًا، {{ $user->name }}</h1>
                    <div class="user-info">
                        <h4 class="text-muted mb-3"><strong>الإيميل:</strong> {{ $user->email }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- المنتجات التي تم شراؤها -->
    <div class="row mt-5">
        <div class="col-12 text-center">
            <h2 class="mb-4 text-primary">المنتجات التي تم شراؤها</h2>
        </div>
        @forelse($cartItems as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        @if($item->product->cate_img)
                            <img src="{{ asset('img/products/' . $item->product->image_path) }}" class="img-fluid rounded mb-3" style="width: 100px; height: 100px; object-fit: cover;" alt="{{ $item->product->name }}">
                        @else
                            <p class="text-muted">لا توجد صورة</p>
                        @endif
                        <h5 class="card-title text-dark">{{ $item->product->name }}</h5>
                        {{-- <p class="card-text text-muted"><strong>الكمية:</strong> {{ $item->quantity }}</p> --}}
                        {{-- <p class="card-text text-muted"><strong>رقم الطلب:</strong> {{ $item->order_id }}</p> --}}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">لا توجد منتجات مدفوعة.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- إضافة بعض الـ CSS المخصص -->
<style>
    .user-info h4 {
        font-size: 1.2rem;
        line-height: 1.5;
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .text-primary {
        color: #007bff !important;
    }
    .img-fluid {
        border: 1px solid #ddd;
        padding: 3px;
    }
</style>
@endsection

