@extends('layouts.master')

@section('content')
<div class="container mt-5 mb-5" style="text-align:center">

    <form action="{{ route('products.storephoto', $product->id) }}"  method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row mt-5 mb-5">
            <div class="col-9 pt-3">
                <input type="file" class="form-control" name="photo" id="photo" required>
            </div>
            <div class="col-3">
                <input type="submit" class="w-100" value="حفظ">
            </div>

            <span class="text-danger">
                @error('photo')
                {{ $message }}
                @enderror
            </span>
        </div>
    </form>
    <div class="row">
        @foreach ($ProductPhoto as $item)
        <div class="col-4">
            <img class="m-2" src="{{ asset($item->imagepath) }}" width="300" height="300" />
            <form action="{{ route('destroyproductphoto', $item->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('هل أنت متأكد أنك تريد حذف هذا المنتج؟')">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
