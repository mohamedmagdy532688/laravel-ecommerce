@extends('layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">اضافة</span> منتجات</h3>
                </div>
            </div>
        </div>

        {{-- رسالة تأكيد النجاح --}}
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        {{-- فورم اضافة المنتج --}}
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-3">
                <label for="name">اسم المنتج</label>
                <input type="text" name="name" class="form-control" placeholder="ادخل اسم المنتج" required>
            </div>

            <div class="form-group mb-3">
                <label for="price">السعر</label>
                <input type="number" name="price" class="form-control" placeholder="ادخل السعر" required>
            </div>

            <div class="form-group mb-3">
                <label for="quantity">الكمية</label>
                <input type="number" name="quantity" class="form-control" placeholder="ادخل الكمية" required>
            </div>

            <div class="form-group mb-3">
                <label for="description">الوصف</label>
                <textarea name="description" class="form-control" rows="3" placeholder="ادخل وصف المنتج"></textarea>
            </div>
            <div class="form-group">
                <label for="category_id">اختر القسم</label>
                <select class="form-control" required name="category_id" id="category_id">
                    <option value="" disabled selected>-- اختر القسم --</option>
                    @foreach ($allcategories as $item)
                    <option value="{{ $item->id }}"
                        {{ old('category_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                    @endforeach
                </select>

                <span class="text-danger">
                    @error('category_id')
                    {{ $message }}
                    @enderror
                </span>
            </div>



            <div class="form-group mb-3">
                <label for="image">صورة المنتج</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">اضافة المنتج</button>
        </form>
    </div>
</div>
@endsection
