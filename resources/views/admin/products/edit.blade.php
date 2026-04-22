@extends('admin.layouts.admin')

@section('page_title', 'Chỉnh sửa sản phẩm')

@section('content')
<div class="table-container">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="display: flex; gap: 40px;">
            <!-- Left Column -->
            <div style="flex: 2;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Tên sản phẩm *</label>
                    <input type="text" name="name" id="name" value="{{ $product->name }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Ví dụ: Motul 300V" required onkeyup="generateSlug()">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Slug *</label>
                    <input type="text" name="slug" id="slug" value="{{ $product->slug }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="motul-300v" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mô tả ngắn</label>
                    <textarea name="description" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 100px;" placeholder="Mô tả tóm tắt về sản phẩm...">{{ $product->description }}</textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Chi tiết sản phẩm</label>
                    <textarea name="details" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 200px;" placeholder="Thông số kỹ thuật, hướng dẫn sử dụng...">{{ $product->details }}</textarea>
                </div>
            </div>

            <!-- Right Column -->
            <div style="flex: 1;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Loại sản phẩm *</label>
                    <select name="category_id" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                        <option value="">-- Chọn loại --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Giá bán *</label>
                    <input type="number" name="price" value="{{ $product->price }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="0" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Giá khuyến mãi</label>
                    <input type="number" name="discount_price" value="{{ $product->discount_price }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="0">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số lượng tồn kho *</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Link hình ảnh</label>
                    <input type="text" name="image" value="{{ $product->image }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="https://example.com/product.jpg">
                    <div style="margin-top: 10px;">
                        <p style="font-size: 13px; color: var(--text-light); margin-bottom: 5px;">Xem trước:</p>
                        <img src="{{ \Illuminate\Support\Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" style="max-height: 100px; border-radius: 8px; border: 1px solid var(--border);">
                    </div>
                </div>

                <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid var(--border);">
                    <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_new" {{ $product->is_new ? 'checked' : '' }}> Sản phẩm mới
                    </label>
                    <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" {{ $product->is_featured ? 'checked' : '' }}> Sản phẩm nổi bật
                    </label>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_sale" {{ $product->is_sale ? 'checked' : '' }}> Đang giảm giá
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">CẬP NHẬT</button>
            <a href="{{ route('admin.products.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>

<script>
function generateSlug() {
    let name = document.getElementById('name').value;
    let slug = name.toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[đĐ]/g, 'd')
        .replace(/([^0-9a-z-\s])/g, '')
        .replace(/(\s+)/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
}
</script>
@endsection
