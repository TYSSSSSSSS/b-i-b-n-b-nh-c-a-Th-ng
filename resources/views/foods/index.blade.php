<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TYS FOOD - Thực Phẩm Hữu Cơ</title>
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
        
        /* Category Tabs */
        .category-tabs { display: flex; justify-content: center; border-bottom: 2px solid #eee; margin: 40px 0; padding-bottom: 10px; }
        .nav-pills .nav-link { border-radius: 0; color: #555; text-transform: uppercase; font-weight: bold; background: none; margin: 0 20px; font-size: 14px; padding: 10px 0; position: relative; transition: 0.3s;}
        .nav-pills .nav-link:hover { color: #00c853; }
        .nav-pills .nav-link.active { color: #00c853; background: none; }
        .nav-pills .nav-link.active::after { content: ''; position: absolute; bottom: -12px; left: 0; width: 100%; height: 3px; background-color: #00c853; border-radius: 3px; }
        
        /* Product Card */
        .product-card { 
            border: none; 
            border-radius: 12px; 
            overflow: hidden; 
            transition: all 0.4s ease; 
            position: relative;
            background: #fff;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .product-img-wrapper {
            height: 250px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.5s; }
        .product-card:hover .product-img-wrapper img { transform: scale(1.05); }
        
        .product-info { padding: 15px; background: #fff; transition: background 0.3s, color 0.3s; }
        .product-name { font-weight: bold; text-transform: uppercase; font-size: 15px; color: #2c3e50; margin-bottom: 5px; }
        
        .price-box { display: flex; justify-content: center; align-items: center; gap: 10px; }
        .current-price { color: #00c853; font-weight: bold; font-size: 16px; }
        .old-price { color: #aaa; text-decoration: line-through; font-size: 13px; }
        
        .product-hover { 
            position: absolute; 
            bottom: -150px; 
            left: 0; right: 0; 
            background: linear-gradient(135deg, rgba(0, 230, 118, 0.95), rgba(0, 200, 83, 0.95)); 
            padding: 20px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .product-card:hover .product-hover { bottom: 0; }
        
        .product-hover .product-name { color: #fff; }
        .product-hover .current-price { color: #fff; }
        .product-hover .old-price { color: #e0e0e0; }
        
        .btn-detail { border: 1px solid #fff; color: #fff; border-radius: 20px; padding: 5px 15px; font-size: 12px; margin-top: 10px; background: transparent; font-weight: bold;}
        .btn-detail:hover { background: #fff; color: #00c853; }
        
        .btn-add-cart-hover { background: #fff; color: #00c853; border: none; border-radius: 20px; padding: 5px 15px; font-size: 12px; margin-top: 10px; margin-left: 5px; font-weight: bold; }
        .btn-add-cart-hover:hover { background: #e8f5e9; color: #00a040; }

        .btn-group-actions { position: absolute; top: 10px; right: 10px; z-index: 10; display: flex; gap: 5px; opacity: 0; transition: 0.3s;}
        .product-card:hover .btn-group-actions { opacity: 1; }

        /* Scroll Top Btn */
        .btn-scroll-top { position: fixed; bottom: 30px; right: 30px; background: #fff; border: 2px solid #00c853; color: #00c853; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; cursor: pointer; z-index: 1000; transition: 0.3s;}
        .btn-scroll-top:hover { background: #00c853; color: #fff; transform: translateY(-5px);}
        
        /* Action Buttons container */
        .actions-admin {
            margin: 20px 0;
            display: flex;
            justify-content: flex-end;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fa fa-leaf"></i> TYS FOOD</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('foods.index') }}">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Liên hệ</a></li>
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

    <div class="container">


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fa fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Custom Tabs -->
        <ul class="nav nav-pills category-tabs" id="pills-tab" role="tablist">
            @php $i = 0; @endphp
            @foreach($categories as $categoryName => $foodsList)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $i == 0 ? 'active' : '' }}" 
                            id="pills-{{ Str::slug($categoryName) }}-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pills-{{ Str::slug($categoryName) }}" 
                            type="button" role="tab">
                        {{ $categoryName }}
                    </button>
                </li>
                @php $i++; @endphp
            @endforeach
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-all-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab">
                    TẤT CẢ SẢN PHẨM
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mb-5" id="pills-tabContent">
            @php $j = 0; @endphp
            @foreach($categories as $categoryName => $foodsList)
                <div class="tab-pane fade {{ $j == 0 ? 'show active' : '' }}" id="pills-{{ Str::slug($categoryName) }}" role="tabpanel">
                    <div class="row g-4">
                        @forelse($foodsList as $food)
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="product-card">

                                    <div class="product-img-wrapper">
                                        <img src="{{ $food->image }}" alt="{{ $food->name }}">
                                    </div>
                                    <div class="product-info">
                                        <div class="product-name">{{ $food->name }}</div>
                                        <div class="price-box">
                                            <span class="current-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                                            @if($food->old_price)
                                                <span class="old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Hover Effect layer -->
                                    <div class="product-hover">
                                        <div class="product-name">{{ $food->name }}</div>
                                        <div class="price-box">
                                            <span class="current-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                                            @if($food->old_price)
                                                <span class="old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                                            @endif
                                        </div>
                                        <div class="d-flex justify-content-center mt-2">
                                            <a href="{{ route('foods.show', $food->id) }}" class="btn btn-detail">CHI TIẾT</a>
                                            <form action="{{ route('cart.add', $food->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-add-cart-hover"><i class="fa fa-cart-plus"></i> THÊM</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted">
                                <p>Không có sản phẩm nào trong danh mục này.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                @php $j++; @endphp
            @endforeach

            <!-- All Products Tab -->
            <div class="tab-pane fade" id="pills-all" role="tabpanel">
                <div class="row g-4">
                    @php
                        // Merge all foods across categories for "All" tab
                        $allFoods = collect();
                        foreach($categories as $list) {
                            $allFoods = $allFoods->merge($list);
                        }
                    @endphp
                    @forelse($allFoods as $food)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="product-card">

                                <div class="product-img-wrapper">
                                    <img src="{{ $food->image }}" alt="{{ $food->name }}">
                                </div>
                                <div class="product-info">
                                    <div class="product-name">{{ $food->name }}</div>
                                    <div class="price-box">
                                        <span class="current-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                                        @if($food->old_price)
                                            <span class="old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                                        @endif
                                    </div>
                                </div>
                                <!-- Hover Effect layer -->
                                <div class="product-hover">
                                    <div class="product-name">{{ $food->name }}</div>
                                    <div class="price-box">
                                        <span class="current-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                                        @if($food->old_price)
                                            <span class="old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-center mt-2">
                                        <a href="{{ route('foods.show', $food->id) }}" class="btn btn-detail">CHI TIẾT</a>
                                        <form action="{{ route('cart.add', $food->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-add-cart-hover"><i class="fa fa-cart-plus"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted">
                            <p>Không có sản phẩm nào.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <div class="btn-scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="fa fa-angle-double-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
