@extends('admin.layouts.admin')

@section('page_title', 'Quản lý loại sản phẩm')

@section('content')
<div style="margin-bottom: 25px; display: flex; justify-content: flex-end;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm loại mới</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên loại</th>
                <th>Slug</th>
                <th>Số sản phẩm</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>
                    <img src="{{ $category->image }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; background: #eee;">
                </td>
                <td style="font-weight: 600;">{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->products->count() }}</td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1; padding: 10px 15px;"><i class="fa fa-edit"></i></a>
                        <form id="delete-form-cat-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 10px 15px;" onclick="confirmDelete('cat-{{ $category->id }}')">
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
