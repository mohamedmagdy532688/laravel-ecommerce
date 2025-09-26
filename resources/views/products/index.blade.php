@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">Our</span> Products</h3>
                </div>
            </div>
        </div>

        <!-- هنا يجب أن تبدأ حلقة المنتجات داخل row واحدة -->
        <div class="row">
            @foreach ($products as $item)
            <div class="col-lg-4 col-md-6 text-center">
                <div class="single-product-item">
                    <div class="product-image">
                        <a href="single-product.html">
                            <img style="max-height:250px !important; min-height: 250px !important;"
                                src="{{ asset($item->imagepath) }}" alt="{{ $item->name }}">
                        </a>
                    </div>
                    <h3>{{ $item->name }}</h3>
                    <p>{{ Str::limit($item->description, 100) }}</p>
                    <p class="product-price">
                        <span>{{ $item->quantity }}</span> {{ $item->price }}$
                    </p>
                    <a href="{{ route('cart.add', $item->id) }}" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i> اضافه الي السله
                    </a>


                    <!-- زر الحذف -->
                    <form action="{{ route('products.destroy', $item->id) }}" method="POST" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> حذف المنتج
                        </button>
                    </form>

                    <!-- زر التعديل -->
                    <p class="mt-3">
                        <a href="{{ route('products.edit', $item->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> تعديل المنتج
                        </a>
                    </p>
                </div>
            </div>
            @endforeach

            <div style="text-align: center; margin: 0px auto;">
                {{ $products->links() }}
            </div>

        </div>
        <!-- نهاية row المنتجات -->
    </div>
</div>
@endsection

<style>
    svg {
        height: 50px !important;
    }
</style>
