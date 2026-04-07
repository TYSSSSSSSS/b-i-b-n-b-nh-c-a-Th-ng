<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa món ăn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .error-message { color: red; font-size: 0.875em; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2 class="mb-4 text-center">Sửa Món Ăn: {{ $food->name }}</h2>
        
        <div class="mb-4 text-center">
            <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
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

        <form action="{{ route('admin.foods.update', $food->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Tên món ăn</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $food->name) }}">
                @error('name') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Giá (VNĐ)</label>
                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $food->price) }}">
                @error('price') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="old_price" class="form-label">Giá cũ (VNĐ) - Tuỳ chọn</label>
                <input type="number" class="form-control @error('old_price') is-invalid @enderror" id="old_price" name="old_price" value="{{ old('old_price', $food->old_price) }}">
                @error('old_price') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Danh mục</label>
                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                    <option value="">-- Chọn danh mục --</option>
                    <option value="Hoa quả" {{ old('category', $food->category) == 'Hoa quả' ? 'selected' : '' }}>Hoa quả</option>
                    <option value="Thực phẩm khô" {{ old('category', $food->category) == 'Thực phẩm khô' ? 'selected' : '' }}>Thực phẩm khô</option>
                    <option value="Rau hữu cơ" {{ old('category', $food->category) == 'Rau hữu cơ' ? 'selected' : '' }}>Rau hữu cơ</option>
                    <option value="Sản phẩm nổi bật" {{ old('category', $food->category) == 'Sản phẩm nổi bật' ? 'selected' : '' }}>Sản phẩm nổi bật</option>
                </select>
                @error('category') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Link Hình Ảnh</label>
                <input type="text" class="form-control @error('image') is-invalid @enderror" id="image" name="image" value="{{ old('image', $food->image) }}">
                @error('image') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-block">Cập Nhật Món Ăn</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
