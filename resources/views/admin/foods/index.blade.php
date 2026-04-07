<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Sản Phẩm - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .admin-wrapper { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 40px; }
        .table img { width: 60px; height: 60px; object-fit: contain; border-radius: 8px; border: 1px solid #ddd; padding: 5px; }
        .table { vertical-align: middle; }
    </style>
</head>
<body>
    <div class="container mb-5">
        <div class="admin-wrapper">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold m-0 text-dark"><i class="fa fa-cogs text-primary"></i> Quản Lý Sản Phẩm</h2>
                <div>
                    <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary me-2"><i class="fa fa-arrow-left"></i> Về trang khách</a>
                    <a href="{{ route('admin.foods.create') }}" class="btn btn-primary fw-bold shadow-sm"><i class="fa fa-plus"></i> Thêm Sản Phẩm Mới</a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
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
                            <td><img src="{{ $food->image }}" alt="{{ $food->name }}"></td>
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
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
