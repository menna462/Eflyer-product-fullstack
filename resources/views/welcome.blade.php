@extends('index')
@section('page-title', 'logo')
@section('content')
    <!-- fashion section start -->
    <div class="fashion_section">
        <div id="main_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @php
                    $productChunks = $product->chunk(3); // تقسيم المنتجات إلى مجموعات من 3
                    $isActive = true; // متغير لتحديد الشريحة النشطة الأولى
                @endphp
                @foreach ($productChunks as $chunk)
                    <div class="carousel-item {{ $isActive ? 'active' : '' }}">
                        <div class="container">
                            <div class="fashion_section_2">
                                <div class="row">
                                    @foreach ($chunk as $product)
                                        <div class="col-lg-4 col-sm-4">
                                            <div class="box_main">
                                                <h4 class="shirt_text">{{ $product->name }}</h4>
                                                <p class="price_text">Price <span style="color: #262626;">$
                                                        {{ $product->price }}</span></p>
                                                <div class="tshirt_img">
                                                    @if ($product->images->count() > 0)
                                                        <img src="{{ asset('imges/products/' . $product->images->first()->image_path) }}"
                                                            alt="{{ $product->name }}">
                                                    @else
                                                        <p>لا يوجد صورة</p>
                                                    @endif
                                                </div>
                                                <div class="btn_main">
                                                    <form action="{{ route('cart.add', $product->id) }}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="buy_bt">Buy Now</button>
                                                    </form>
                                                    <div class="seemore_bt"><a href="#">See More</a></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @php
                        $isActive = false; // تعيين الشريحة النشطة على false بعد الشريحة الأولى
                    @endphp
                @endforeach
            </div>
            <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
                <i class="fa fa-angle-left"></i>
            </a>
            <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </div>
    <!-- fashion section end -->
{{-- <h2>Product: Laptop</h2>
<h3>Price: </h3>
<form action="{{ route('paypal') }}" method="post">
    @csrf
    <input type="hidden" name="price" value="3.40">
    <input type="hidden" name="product_name" value="Laptop">
    <input type="hidden" name="quantity" value="1">
    <button type="submit">Pay with PayPal</button>
</form> --}}
@endsection
