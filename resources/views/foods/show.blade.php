<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $food->name }} - Chi Tiết Sản Phẩm</title>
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
        
        /* Detail Page specific */
        .detail-wrapper { margin-top: 50px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.06); }
        .product-img-large { text-align: center; padding: 20px; background: #fafafa; border-radius: 15px;}
        .product-img-large img { max-width: 100%; border-radius: 10px; transition: 0.5s; mix-blend-mode: multiply; }
        .product-img-large img:hover { transform: scale(1.05) translateY(-10px); }
        
        .product-title { font-size: 34px; font-weight: 800; color: #0d1b2a; margin-bottom: 20px; text-transform: uppercase; letter-spacing: -0.5px;}
        .product-price { font-size: 32px; color: #00c853; font-weight: 800; }
        .product-old-price { font-size: 20px; color: #999; text-decoration: line-through; margin-left: 15px; font-weight: 500;}
        .product-category { font-size: 14px; color: #4CAF50; margin-bottom: 20px; background: rgba(76, 175, 80, 0.1); display: inline-block; padding: 8px 20px; border-radius: 30px; font-weight: 600; text-transform: uppercase;}
        
        .btn-order { background: linear-gradient(135deg, #00e676, #00b248); color: #fff; padding: 15px; font-size: 16px; border: none; border-radius: 30px; transition: all 0.3s; font-weight: 700; box-shadow: 0 5px 15px rgba(0,200,83,0.3); }
        .btn-order:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,200,83,0.5); color:#fff; }
        
        .btn-outline-success.custom { border-color: #00c853; color: #00c853; padding: 15px; font-size: 16px; border-radius: 30px; font-weight: 700; transition: all 0.3s; background: transparent; }
        .btn-outline-success.custom:hover { background: #00c853; color: #fff; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,200,83,0.3);}

        .qty-input { border: 1px solid #e0e0e0; font-weight: 700; color: #333; box-shadow: none !important;}
        .qty-btn { border: 1px solid #e0e0e0; background: #fff; font-weight: bold; color: #555; transition: 0.2s;}
        .qty-btn:hover { background: #f0f0f0; }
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('foods.index') }}">Sản phẩm</a></li>
                    <li class="nav-item ms-3">
                        <a class="nav-link" href="{{ route('cart.index') }}">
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
        <div class="detail-wrapper">
            <div class="mb-4">
                <a href="{{ route('foods.index') }}" class="btn btn-light rounded-pill fw-bold text-muted" style="border: 1px solid #ddd; padding: 10px 20px;"><i class="fa fa-arrow-left me-2"></i> Trở về cửa hàng</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; font-weight: 500;">
                    <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row align-items-center mt-4">
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="product-img-large">
                        <img src="{{ $food->image }}" alt="{{ $food->name }}">
                    </div>
                </div>
                <div class="col-md-7 px-md-5">
                    <div class="product-category">
                        <i class="fa fa-tag"></i> {{ $food->category }}
                    </div>
                    <h1 class="product-title">{{ $food->name }}</h1>
                    <div class="mb-4 mt-2 border-bottom pb-4">
                        <span class="product-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                        @if($food->old_price)
                            <span class="product-old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                        @endif
                    </div>
                    
                    <h5 class="fw-bold" style="color: #2c3e50;">Thông tin chi tiết:</h5>
                    <ul class="text-muted mt-3 mb-4 list-unstyled" style="line-height: 2;">
                        <li><i class="fa fa-check-circle text-success me-2"></i>Sản phẩm chất lượng cao, an toàn tuyệt đối.</li>
                        <li><i class="fa fa-check-circle text-success me-2"></i>Đảm bảo vệ sinh an toàn thực phẩm.</li>
                        <li><i class="fa fa-check-circle text-success me-2"></i>Nguồn gốc xuất xứ rõ ràng 100%.</li>
                    </ul>

                    <!-- Quantity Selector -->
                    <div class="d-flex align-items-center mb-4">
                        <label class="fw-bold me-3 text-dark">Số lượng:</label>
                        <div class="input-group" style="width: 140px; height: 45px;">
                            <button class="btn qty-btn" type="button" onclick="decreaseQty()">-</button>
                            <input type="number" class="form-control text-center qty-input" id="qtyInput" value="1" min="1" onchange="updateQty()">
                            <button class="btn qty-btn" type="button" onclick="increaseQty()">+</button>
                        </div>
                    </div>

                    <div class="row g-3 mt-4">
                        <div class="col-sm-6">
                            <form action="{{ route('cart.add', $food->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" id="formAddQty" value="1">
                                <button type="submit" class="btn custom btn-outline-success w-100"><i class="fa fa-cart-plus fa-lg me-2"></i>THÊM GIỎ HÀNG</button>
                            </form>
                        </div>
                        <div class="col-sm-6">
                            <form action="{{ route('cart.buyNow', $food->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" id="formBuyQty" value="1">
                                <button type="submit" class="btn btn-order w-100"><i class="fa fa-bolt me-2"></i>MUA NGAY</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateQtyVals(val) {
            document.getElementById('formAddQty').value = val;
            document.getElementById('formBuyQty').value = val;
        }

        function increaseQty() {
            let input = document.getElementById('qtyInput');
            let val = parseInt(input.value) + 1;
            input.value = val;
            updateQtyVals(val);
        }

        function decreaseQty() {
            let input = document.getElementById('qtyInput');
            if (parseInt(input.value) > 1) {
                let val = parseInt(input.value) - 1;
                input.value = val;
                updateQtyVals(val);
            }
        }

        function updateQty() {
            let input = document.getElementById('qtyInput');
            if(input.value < 1) input.value = 1;
            updateQtyVals(input.value);
        }
    </script>
</body>
</html>
