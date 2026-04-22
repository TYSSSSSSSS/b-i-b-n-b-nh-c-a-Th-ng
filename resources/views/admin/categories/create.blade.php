@extends('admin.layouts.admin')

@section('page_title', 'Thêm loại sản phẩm mới')

@section('content')
<div class="table-container" style="max-width: 800px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tên loại *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Ví dụ: Nhớt Xe Ga" required onkeyup="generateSlug('name', 'slug')">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Slug *</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="nhot-xe-ga" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link hình ảnh</label>
            <input type="text" name="image" value="{{ old('image') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://example.com/image.jpg">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mô tả</label>
            <textarea name="description" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 100px;" placeholder="Mô tả ngắn về loại sản phẩm này...">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">LƯU LẠI</button>
            <a href="{{ route('admin.categories.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>
@endsection
