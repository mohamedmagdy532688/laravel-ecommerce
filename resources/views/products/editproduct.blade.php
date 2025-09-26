@extends('layouts.master')



@section('content')

<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">Add</span> Products</h3>
                </div>
            </div>
        </div>















        <div class="contact-from-section mt-150 mb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mb-5 mb-lg-0">
                        <div class="form-title">
                        </div>
                        <div id="form_status"></div>
                        <div class="contact-form">
                            <form method="POST" action="{{ route('products.update', $product -> id) }}"
                                enctype="multipart/form-data"
                                style="text-align: right" dir="rtl">
                                @csrf
                                @method('PUT')

                                {{-- الاسم --}}
                                <p>
                                    <input type="hidden" required style="width: 100%" placeholder="id" name="id" id="id" value="{{ old('name', $product -> id) }}">
                                    <input type="text" required style="width: 100%" placeholder="الاسم" name="name" id="name" value="{{ old('name', $product -> name) }}">
                                    <span class="text-danger">
                                        @error('name')
                                        {{ $message }}
                                        @enderror

                                    </span>

                                </p>
                                {{-- الكمية والسعر --}}
                                <p style="display: flex;">
                                    <input type="number" required style="width: 50%" class="ml-4" placeholder="الكميه" name="quantity" id="quantity" value="{{ old('quantity', $product -> quantity) }}">
                                    <span class="text-danger">
                                        @error('quantity')
                                        {{ $message }}
                                        @enderror
                                    </span>
                                    <input type="number" required style="width: 50%" class="ml-4" placeholder="السعر" name="price" id="price" value="{{ old('price', $product -> price) }}">
                                    <span class="text-danger">
                                        @error('price')
                                        {{ $message }}
                                        @enderror
                                    </span>
                                </p>
                                {{-- الوصف --}}
                                <p><textarea name="description" required style="width: 100%" id="description" cols="30" rows="10" placeholder="الوصف">{{$product->description}}</textarea>
                                </p>
                                <span class="text-danger">
                                    @error('description')
                                    {{ $message }}
                                    @enderror
                                </span>
                                {{-- التصنيف --}}
                                <p>
                                    <select class="form-control" required name="category_id" id="category_id">
                                        @foreach ($allcategories as $item)
                                        <option value="{{ $item -> id }}"
                                            {{ old('category_id', $product -> category_id) == $item -> id ? 'selected' : '' }}>
                                            {{ $item -> name }}
                                        </option>

                                        @endforeach
                                    </select>

                                    <span class="text-danger">
                                        @error('category_id')
                                        {{ $message }}
                                        @enderror
                                    </span>
                                </p>
                                {{-- الصورة --}}
                                <p>
                                    <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                                    <span class="text-danger">
                                        @error('photo')
                                        {{ $message }}
                                        @enderror
                                    </span>
                                </p>

                                <p>
                                    <img src="{{ asset($product -> imagepath ) }}" width="250" height="250" />
                                </p>

                                {{-- زرار الحفظ --}}

                                <p><input type="submit" value="تحديث المنتج"></p>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            @endsection
