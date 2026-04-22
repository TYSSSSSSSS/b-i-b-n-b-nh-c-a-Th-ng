@extends('admin.layouts.master')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold m-0 text-dark"><i class="fa fa-cogs text-primary"></i> Quản Lý Sản Phẩm</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.foods.create') }}" class="btn btn-primary fw-bold shadow-sm"><i class="fa fa-plus"></i> Thêm Sản Phẩm Mới</a>
    </div>
</div>

<div class="table-responsive bg-white p-3 rounded" style="box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-light">
            <tr class="text-center text-uppercase" style="font-size: 14px;">
                <th>ID</th>
                <th>Hình ảnh</th>
                <th class="text-start">Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá bán</th>
                <th>Giá cũ</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($foods as $food)
            <tr class="text-center">
                <td class="text-muted fw-bold">{{ $food->id }}</td>
                <td><img src="{{ asset($food->image) }}" alt="{{ $food->name }}" style="width: 60px; height: 60px; object-fit: contain; border-radius: 8px; border: 1px solid #ddd; padding: 5px;"></td>
                <td class="text-start fw-bold text-dark" style="font-size: 16px;">{{ $food->name }}</td>
                <td><span class="badge bg-secondary px-2 py-1">{{ $food->category }}</span></td>
                <td class="text-success fw-bold">{{ number_format($food->price, 0, ',', '.') }}đ</td>
                <td class="text-muted">{{ $food->old_price ? number_format($food->old_price, 0, ',', '.') . 'đ' : '-' }}</td>
                <td>
                    <a href="{{ route('admin.foods.edit', $food->id) }}" class="btn btn-sm btn-outline-warning mx-1" title="Sửa"><i class="fa fa-edit"></i> Sửa</a>
                    <form action="{{ route('admin.foods.destroy', $food->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa không?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger mx-1" title="Xóa"><i class="fa fa-trash"></i> Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5 text-muted"><h4>Không có sản phẩm nào.</h4></td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
