@extends('admin.layouts.master')

@section('content')
<div class="form-container bg-white p-4 rounded" style="max-width: 600px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h2 class="mb-4 text-center">Chỉnh Sửa Món Ăn (#{{ $food->id }})</h2>
    
    <div class="mb-4 text-center">
        <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <h4 class="alert-heading">Đã xảy ra lỗi!</h4>
            <p>Vui lòng kiểm tra lại các trường bên dưới.</p>
            <hr>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="text-center mb-3">
        <img src="{{ asset($food->image) }}" class="img-thumbnail" style="max-height: 150px; object-fit: cover;" alt="Current Image">
    </div>

    <form action="{{ route('admin.foods.update', $food->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Tên món ăn</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $food->name) }}">
            @error('name') <div class="text-danger" style="font-size:0.875em;">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Giá (VNĐ)</label>
            <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $food->price) }}">
            @error('price') <div class="text-danger" style="font-size:0.875em;">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="old_price" class="form-label">Giá cũ (VNĐ) - Tuỳ chọn</label>
            <input type="number" class="form-control @error('old_price') is-invalid @enderror" id="old_price" name="old_price" value="{{ old('old_price', $food->old_price) }}">
            @error('old_price') <div class="text-danger" style="font-size:0.875em;">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Danh mục</label>
            <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                <option value="Bánh kem" {{ old('category', $food->category) == 'Bánh kem' ? 'selected' : '' }}>Bánh kem</option>
                <option value="Bánh crepe" {{ old('category', $food->category) == 'Bánh crepe' ? 'selected' : '' }}>Bánh crepe</option>
                <option value="Cupcake" {{ old('category', $food->category) == 'Cupcake' ? 'selected' : '' }}>Cupcake</option>
            </select>
            @error('category') <div class="text-danger" style="font-size:0.875em;">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Link Hình Ảnh</label>
            <input type="text" class="form-control @error('image') is-invalid @enderror" id="image" name="image" value="{{ old('image', $food->image) }}">
            @error('image') <div class="text-danger" style="font-size:0.875em;">{{ $message }}</div> @enderror
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-warning btn-block text-dark fw-bold"><i class="fa fa-save"></i> Cập Nhật Lưu Trữ</button>
        </div>
    </form>
</div>
@endsection
