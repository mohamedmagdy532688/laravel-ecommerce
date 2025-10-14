@extends('layouts.master')

@section('content')

<div class="single-product mt-150 mb-150">
    <div class="container">
        <div class="row align-items-center">
            <!-- الصورة -->
            <div class="col-md-6 text-center">
                <div class="single-product-img">
                    <img src="{{ asset($product->imagepath) }}"
                        alt="{{ $product->name }}"
                        style="max-width: 100%; height: 450px; object-fit: cover; border-radius: 10px;">
                </div>

                @if ($product->ProductPhoto->count() > 1)
                <div class="d-flex justify-content-center flex-wrap mt-4 gap-2">
                    @foreach ($product->ProductPhoto as $item)
                    <img src="{{ asset($item->imagepath) }}"
                        alt="photo"
                        style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: transform 0.2s;"
                        onmouseover="this.style.transform='scale(1.05)'"
                        onmouseout="this.style.transform='scale(1)'">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- التفاصيل -->
            <div class="col-md-6">
                <div class="single-product-content">
                    <h3 class="mb-3">{{ $product->name }}</h3>
                    <p class="single-product-pricing mb-3">
                        <strong style="font-size: 22px; color: #F28123;">${{ $product->price }}</strong>
                    </p>
                    <p class="mb-4" style="color:#555;">{{ $product->description }}</p>

                    <a href="{{ route('cart.add', $product->id) }}" class="cart-btn mb-3">
                        <i class="fas fa-shopping-cart"></i> أضف إلى السلة
                    </a>

                    <p><strong>الصنف:</strong> {{ $product->category->name }}</p>
                    <p><strong>الكمية المتاحة:</strong> {{ $product->quantity }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- المنتجات المرتبطة -->
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8 offset-lg-2 text-center mb-4">
            <div class="section-title">
                <h3><span class="orange-text">منتجات</span> مشابهة</h3>
            </div>
        </div>

        @foreach ($relatedproducts as $item)
        <div class="col-lg-4 col-md-6 text-center mb-4">
            <div class="single-product-item">
                <div class="product-image">
                    <a href="{{ route('products.singleproduct', $item->id) }}">
                        <img src="{{ asset($item->imagepath) }}"
                            alt="{{ $item->name }}"
                            style="height:250px; object-fit:cover; border-radius:10px;">
                    </a>
                </div>
                <h3>{{ $item->name }}</h3>
                <p>{{ Str::limit($item->description, 80) }}</p>
                <p class="product-price">{{ $item->price }}$</p>
                <a href="{{ route('cart.add', $item->id) }}" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i> أضف إلى السلة
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
