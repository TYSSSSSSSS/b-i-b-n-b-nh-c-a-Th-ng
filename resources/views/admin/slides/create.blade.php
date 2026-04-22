@extends('admin.layouts.admin')

@section('page_title', 'Thêm Slide mới')

@section('content')
<div class="table-container" style="max-width: 800px;">
    <form action="{{ route('admin.slides.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tiêu đề Slide *</label>
            <input type="text" name="title" value="{{ old('title') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Ví dụ: Giảm giá mùa hè 2026" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link hình ảnh *</label>
            <input type="text" name="image" value="{{ old('image') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://example.com/slide1.jpg" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link liên kết</label>
            <input type="text" name="link" value="{{ old('link') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://oilshop.com/category/motul">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mô tả ngắn</label>
            <textarea name="description" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 100px;" placeholder="Dòng text phụ hiển thị trên slide...">{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="status" value="1" {{ old('status') ? 'checked' : '' }}> Hiển thị trên trang chủ
            </label>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">LƯU SLIDE</button>
            <a href="{{ route('admin.slides.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>
@endsection
