@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

<div class="container mt-5 mb-5">
    <div class="text-right">
        <a href="{{ route('products.create') }}" class="btn btn-primary mt-5 mb-5 w-50">
            <i class="fas fa-plus"></i> اضافه منتج
        </a>
    </div>

    <table id="myTable" class="display table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الصورة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->price }} $</td>
                <td>{{ $item->quantity }}</td>
                <td>
                    <img src="{{ asset($item->imagepath) }}" width="100" height="100" />
                </td>
                <td>
                    <a href="{{ route('products.edit', $item->id) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-pen"></i> تعديل
                    </a>
                    <a href="{{ route('AddImages', $item->id) }}" class="class="btn btn-dark">
                        <i class="fas fa-images"></i> اضافه صورالمنتج
                    </a>

                    <form action="{{ route('products.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('هل أنت متأكد أنك تريد حذف هذا المنتج؟')">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        let table = new DataTable('#myTable', {
            language: {
                url: '//cdn.datatables.net/plug-ins/2.3.4/i18n/ar.json'
            }
        });
    });
</script>

@endsection
