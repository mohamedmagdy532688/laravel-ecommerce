@extends('layouts.master')

@section('content')

<div class="cart-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead class="cart-table-head">
                            <tr class="table-head-row">
                                <th class="product-remove"></th>
                                <th class="product-image">صوره المنتج</th>
                                <th class="product-name">الاسم</th>
                                <th class="product-price">السعر</th>
                                <th class="product-quantity">الكميه</th>
                                <th class="product-total">الأجمالي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartproducts as $item)
                            <tr class="table-body-row">
                                <td class="product-remove">
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border:none; background:none; color:red; cursor:pointer;">
                                            <i class="far fa-window-close"></i>
                                        </button>
                                    </form>
                                </td>

                                <td class="product-image">
                                    <img src="{{ asset( $item->product->imagepath) }}" alt="{{ $item->product->name }}">
                                </td>
                                <td class="product-name">
                                <a href="{{ route('products.singleproduct', $item->product->id) }}">{{ $item->product->name }}</td>
                                <td class="product-price">${{ number_format($item->product->price, 2) }}</td>
                                <td class="product-quantity">{{ $item->quantity }}</td>
                                <td class="product-total">${{ number_format($item->product->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="total-section">
                    <table class="total-table">
                        <tbody>
                            <tr class="total-data">
                                <td><strong>الأجمالي: </strong></td>
                                <td>{{ $cartproducts->sum(function ($item) {
                                               return $item->product->price * $item->quantity;
        }) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="cart-buttons">
                        <a href="checkout.html" class="boxed-btn black">Check Out</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
