<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - TYS FOOD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafe; }
        
        /* Navbar Options */
        .navbar-custom { background-color: #0d1b2a; padding: 15px 0; }
        .navbar-custom .navbar-brand { color: #fff; font-size: 24px; font-weight: bold; display: flex; align-items: center; letter-spacing: 1px; }
        .navbar-custom .navbar-brand i { color: #00e676; font-size: 30px; margin-right: 10px; }
        .navbar-custom .nav-link { color: #fff; font-size: 14px; text-transform: uppercase; margin: 0 10px; font-weight: 500; letter-spacing: 0.5px;}
        .navbar-custom .nav-link:hover { color: #00e676; }
        
        .cart-wrapper { margin-top: 50px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.06); }
        .table { margin-bottom: 0; }
        .table thead th { border-bottom: 2px solid #00e676; color: #0d1b2a; text-transform: uppercase; font-weight: 800; font-size: 14px; padding-bottom: 15px; border-top: none;}
        .table td { vertical-align: middle; padding: 20px 10px; font-size: 15px; }
        .table tbody tr { transition: 0.3s; }
        .table tbody tr:hover { background-color: #f9fbfd; }
        
        .product-img { width: 90px; height: 90px; object-fit: contain; border-radius: 12px; border: 1px solid #f0f0f0; padding: 10px; background: #fff;}
        
        .cart-total { font-size: 32px; font-weight: 900; color: #00c853; letter-spacing: -0.5px; }
        .btn-checkout { background: linear-gradient(135deg, #00e676, #00b248); color: #fff; font-weight: 700; padding: 15px 40px; border-radius: 30px; border: none; box-shadow: 0 5px 15px rgba(0,230,118,0.3); transition: 0.3s; font-size: 16px;}
        .btn-checkout:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,230,118,0.5); color: #fff;}
        .btn-clear { border-radius: 30px; font-weight: 700; border: 2px solid #ccc; padding: 10px 25px; transition: 0.3s;}
        .btn-clear:hover { background: #f0f0f0; border-color: #bbb; }
        
        .btn-outline-success { border-width: 2px; font-weight: 700; padding: 10px 25px; }
        .qty-input-cart { width: 70px !important; text-align: center; border-radius: 8px; font-weight: 700; border: 1px solid #ddd; }
        .qty-input-cart:focus { border-color: #00e676; box-shadow: 0 0 0 0.2rem rgba(0, 230, 118, 0.25); }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('foods.index') }}"><i class="fa fa-leaf"></i> TYS FOOD</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('foods.index') }}">Sản phẩm</a></li>
                    <li class="nav-item ms-3">
                        <a class="nav-link active" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="badge bg-danger rounded-pill">
                                {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="cart-wrapper">
            <h2 class="mb-4 fw-bold" style="color: #0d1b2a; letter-spacing: -0.5px;"><i class="fa fa-shopping-bag text-success"></i> Giỏ Hàng Của Bạn</h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; font-weight: 500;">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(!empty($cart) && count($cart) > 0)
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Tên món</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <tr>
                                    <td><img src="{{ $details['image'] }}" class="product-img" alt="{{ $details['name'] }}"></td>
                                    <td class="fw-bold text-dark" style="font-size: 16px;">{{ $details['name'] }}</td>
                                    <td class="text-success fw-bold">{{ number_format($details['price'], 0, ',', '.') }}đ</td>
                                    <td>
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control qty-input-cart" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="text-danger fw-bold fs-5">{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}đ</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" title="Xóa"><i class="fa fa-times"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <div>
                        <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-clear" onclick="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?');">
                                <i class="fa fa-trash"></i> Xóa tất cả
                            </button>
                        </form>
                        <a href="{{ route('foods.index') }}" class="btn btn-outline-success ms-2 rounded-pill"><i class="fa fa-arrow-left"></i> Tiếp tục mua hàng</a>
                    </div>
                    <div class="text-end">
                        <span class="text-muted fs-5">Tổng Thanh Toán:</span>
                        <div class="cart-total">{{ number_format($total, 0, ',', '.') }}đ</div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-checkout mt-2"><i class="fa fa-credit-card"></i> TIẾN HÀNH ĐẶT HÀNG</a>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Giỏ hàng của bạn đang trống</h4>
                    <a href="{{ route('foods.index') }}" class="btn btn-outline-success rounded-pill mt-3"><i class="fa fa-arrow-left"></i> Quay lại mua sắm</a>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
