@extends('admin.layouts.admin')

@section('page_title', 'Chỉnh sửa Slide')

@section('content')
<div class="table-container" style="max-width: 800px;">
    <form action="{{ route('admin.slides.update', $slide->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tiêu đề Slide *</label>
            <input type="text" name="title" value="{{ $slide->title }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Ví dụ: Giảm giá mùa hè 2026" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link hình ảnh *</label>
            <input type="text" name="image" value="{{ $slide->image }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://example.com/slide1.jpg" required>
            <div style="margin-top: 10px;">
                <p style="font-size: 13px; color: var(--text-light); margin-bottom: 5px;">Xem trước:</p>
                <img src="{{ \Illuminate\Support\Str::startsWith($slide->image, 'http') ? $slide->image : asset($slide->image) }}" style="max-width: 100%; height: 150px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link liên kết</label>
            <input type="text" name="link" value="{{ $slide->link }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://oilshop.com/category/motul">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mô tả ngắn</label>
            <textarea name="description" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 100px;" placeholder="Dòng text phụ hiển thị trên slide...">{{ $slide->description }}</textarea>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="checkbox" name="status" value="1" {{ $slide->status ? 'checked' : '' }}> Hiển thị trên trang chủ
            </label>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">CẬP NHẬT SLIDE</button>
            <a href="{{ route('admin.slides.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>
@endsection
