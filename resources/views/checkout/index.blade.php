<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - TYS FOOD</title>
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
        
        .checkout-wrapper { margin-top: 50px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.06); }
        .section-title { font-size: 22px; font-weight: 800; color: #0d1b2a; margin-bottom: 25px; border-bottom: 3px solid #00e676; padding-bottom: 10px; display: inline-block; letter-spacing: -0.5px;}
        
        .form-control { padding: 12px; border-radius: 10px; border: 1px solid #ddd; transition: 0.3s; }
        .form-control:focus { border-color: #00e676; box-shadow: 0 0 0 0.25rem rgba(0, 230, 118, 0.2); }
        .form-label { font-size: 15px; color: #444; }
        
        .order-summary { background: #fafafa; padding: 30px; border-radius: 15px; border: 1px solid #f0f0f0;}
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px dashed #e0e0e0; padding-bottom: 15px;}
        .summary-item:last-child { border-bottom: none; }
        .summary-total { font-size: 26px; font-weight: 900; color: #00c853; display: flex; justify-content: space-between; margin-top: 20px; border-top: 2px solid #e0e0e0; padding-top: 20px;}
        
        .btn-checkout { background: linear-gradient(135deg, #00e676, #00b248); color: #fff; font-weight: 700; padding: 18px; border-radius: 30px; border: none; box-shadow: 0 5px 15px rgba(0,230,118,0.3); transition: 0.3s; width: 100%; font-size: 18px; letter-spacing: 0.5px;}
        .btn-checkout:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,230,118,0.5); color: #fff;}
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
        <div class="checkout-wrapper">
            <h2 class="mb-4 fw-bold text-center" style="color: #0d1b2a;"><i class="fa fa-credit-card text-success"></i> Xác Nhận Thanh Toán</h2>

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif

            <div class="row mt-4">
                <div class="col-md-7 mb-4">
                    <div class="section-title">Thông Tin Giao Hàng</div>
                    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required placeholder="Nhập họ và tên người nhận">
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}" required placeholder="Nhập số điện thoại liên lạc">
                            @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <input type="text" name="customer_address" class="form-control @error('customer_address') is-invalid @enderror" value="{{ old('customer_address') }}" required placeholder="Nhập địa chỉ nhận hàng chi tiết">
                            @error('customer_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ghi chú thêm</label>
                            <textarea name="note" class="form-control" rows="3" placeholder="Ghi chú về thời gian giao hàng, địa điểm cụ thể...">{{ old('note') }}</textarea>
                        </div>
                    </form>
                </div>
                
                <div class="col-md-5">
                    <div class="section-title">Đơn Hàng Của Bạn</div>
                    <div class="order-summary">
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <div class="summary-item">
                                <div>
                                    <div class="fw-bold">{{ $details['name'] }}</div>
                                    <small class="text-muted">SL: {{ $details['quantity'] }} x {{ number_format($details['price'], 0, ',', '.') }}đ</small>
                                </div>
                                <div class="fw-bold text-dark">{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}đ</div>
                            </div>
                        @endforeach
                        
                        <div class="summary-total">
                            <span>TỔNG CỘNG:</span>
                            <span>{{ number_format($total, 0, ',', '.') }}đ</span>
                        </div>
                        
                        <button type="submit" form="checkoutForm" class="btn btn-checkout mt-4"><i class="fa fa-check-circle me-2"></i>HOÀN TẤT ĐẶT HÀNG</button>
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{ route('cart.index') }}" class="text-decoration-none text-secondary"><i class="fa fa-arrow-left"></i> Quay lại giỏ hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
