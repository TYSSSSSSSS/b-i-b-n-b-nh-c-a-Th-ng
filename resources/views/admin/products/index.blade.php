@extends('admin.layouts.admin')

@section('page_title', 'Quản lý sản phẩm')

@section('content')
<div style="margin-bottom: 25px; display: flex; justify-content: flex-end;">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm sản phẩm mới</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Loại</th>
                <th>Giá</th>
                <th>Tồn kho</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    <img src="{{ \Illuminate\Support\Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; background: #eee;">
                </td>
                <td style="font-weight: 600;">{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>
                    @if($product->discount_price)
                        <span style="text-decoration: line-through; font-size: 12px; color: #94a3b8;">{{ number_format($product->price) }}</span><br>
                        {{ number_format($product->discount_price) }} đ
                    @else
                        {{ number_format($product->price) }} đ
                    @endif
                </td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if($product->is_new) <span class="status-badge status-new" style="display: block; margin-bottom: 2px;">Mới</span> @endif
                    @if($product->is_featured) <span class="status-badge status-delivered" style="display: block; margin-bottom: 2px;">Nổi bật</span> @endif
                    @if($product->is_sale) <span class="status-badge status-shipping" style="display: block;">Khuyến mãi</span> @endif
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1; padding: 10px 15px;"><i class="fa fa-edit"></i></a>
                        <form id="delete-form-prod-{{ $product->id }}" action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 10px 15px;" onclick="confirmDelete('prod-{{ $product->id }}')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
