@extends('layouts.oilshop')

@section('title', 'Trang chủ - TYS OIL')

@section('content')
<!-- Hero Slider -->
<section class="hero">
    <div class="container">
        @if($slides->count() > 0)
            @php $slide = $slides->first(); @endphp
            <div class="hero-content">
                <h1>Chăm sóc xe <span>Chuyên nghiệp</span></h1>
                <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
                    {{ $slide->description ?? 'Cung cấp các dòng sản phẩm dầu nhớt Motul, Voltronic chính hãng tốt nhất cho động cơ của bạn.' }}
                </p>
                <a href="{{ $slide->link ?? '#' }}" class="btn btn-primary">MUA NGAY</a>
            </div>
            <!-- Standard Placeholder for Slide Image -->
            <div style="flex: 1; display: flex; justify-content: flex-end;">
                <img src="{{ Str::startsWith($slide->image, 'http') ? $slide->image : asset($slide->image) }}" alt="Slide" style="max-width: 100%; height: auto; border-radius: 20px;">
            </div>
        @else
            <div class="hero-content">
                <h1>Nhớt Motul & <span>Voltronic</span></h1>
                <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
                    Chuyên cung cấp dầu nhớt cao cấp chính hãng từ Pháp và Đức. Đảm bảo hiệu suất tối ưu cho mọi dòng xe.
                </p>
                <a href="#all-products" class="btn btn-primary">KHÁM PHÁ NGAY</a>
            </div>
            <div style="flex: 1; display: flex; justify-content: flex-end;">
                <img src="https://images.unsplash.com/photo-1597766353939-f9c4f9247ac6?q=80&w=640&auto=format&fit=crop" alt="Oil" style="max-width: 80%; height: auto; border-radius: 20px; box-shadow: var(--shadow-lg);">
            </div>
        @endif
    </div>
</section>

<!-- Sections -->
<section class="selector-wizard" data-aos="fade-up">
    <div class="container">
        <div class="section-title">
            <h2 style="font-weight: 800; font-size: 1.8rem;">TÌM NHỚT PHÙ HỢP <span>CHO XE CỦA BẠN</span></h2>
            <p>Chọn loại xe của bạn để chúng tôi gợi ý sản phẩm tối ưu nhất</p>
        </div>
        
        <div class="wizard-steps" id="oil-wizard">
            <div class="wizard-card" onclick="filterByVehicle('tayga')">
                <i class="fa fa-motorcycle"></i>
                <h3>Xe Tay Ga</h3>
                <p>Nhớt chuyên dụng cho truyền động vô cấp</p>
            </div>
            <div class="wizard-card" onclick="filterByVehicle('xeso')">
                <i class="fa fa-gear"></i>
                <h3>Xe Số / Côn Tay</h3>
                <p>Nhớt tối ưu cho bộ ly hợp ướt</p>
            </div>
            <div class="wizard-card" onclick="filterByVehicle('pkl')">
                <i class="fa fa-bolt"></i>
                <h3>Xe Phân Khối Lớn</h3>
                <p>Hiệu suất tối đa cho động cơ công suất cao</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- New Products -->
    <div class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">SẢN PHẨM <span>MỚI VỀ</span></h2>
    </div>
    <div class="product-grid">
        @foreach($new_products as $product)
        <div class="product-card">
            <span class="badge badge-new">NEW</span>
            <a href="{{ route('product.show', $product->id) }}">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $product->category->name }}</div>
            <a href="{{ route('product.show', $product->id) }}">
                <h3 class="product-name">{{ $product->name }}</h3>
            </a>
            <div class="product-price">
                @if($product->discount_price)
                    <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                    {{ number_format($product->discount_price) }} đ
                @else
                    {{ number_format($product->price) }} đ
                @endif
            </div>
            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center;">
                <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
            </a>
        </div>
        @endforeach
    </div>

    <!-- Sale Products -->
    <div class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">SẢN PHẨM <span>KHUYẾN MÃI</span></h2>
    </div>
    <div class="product-grid">
        @foreach($sale_products as $product)
        <div class="product-card">
            <span class="badge badge-sale">SALE</span>
            <a href="{{ route('product.show', $product->id) }}">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $product->category->name }}</div>
            <a href="{{ route('product.show', $product->id) }}">
                <h3 class="product-name">{{ $product->name }}</h3>
            </a>
            <div class="product-price">
                @if($product->discount_price)
                    <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                    {{ number_format($product->discount_price) }} đ
                @else
                    {{ number_format($product->price) }} đ
                @endif
            </div>
            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center;">
                <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
            </a>
        </div>
        @endforeach
    </div>

    <!-- Recommended Products -->
    <div class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">SẢN PHẨM <span>ĐỀ NGHỊ</span></h2>
    </div>
    <div class="product-grid">
        @foreach($recommended_products as $product)
        <div class="product-card">
            <a href="{{ route('product.show', $product->id) }}">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $product->category->name }}</div>
            <a href="{{ route('product.show', $product->id) }}">
                <h3 class="product-name">{{ $product->name }}</h3>
            </a>
            <div class="product-price">
                @if($product->discount_price)
                    <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                    {{ number_format($product->discount_price) }} đ
                @else
                    {{ number_format($product->price) }} đ
                @endif
            </div>
            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center;">
                <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
            </a>
        </div>
        @endforeach
    </div>

    <!-- All Products -->
    <div id="all-products" class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">TẤT CẢ <span>SẢN PHẨM</span></h2>
    </div>
    <div class="product-grid">
        @foreach($all_products as $product)
        <div class="product-card">
            <a href="{{ route('product.show', $product->id) }}">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $product->category->name }}</div>
            <a href="{{ route('product.show', $product->id) }}">
                <h3 class="product-name">{{ $product->name }}</h3>
            </a>
            <div class="product-price">
                @if($product->discount_price)
                    <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                    {{ number_format($product->discount_price) }} đ
                @else
                    {{ number_format($product->price) }} đ
                @endif
            </div>
            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center;">
                <i class="fa fa-shopping-cart"></i> Thêm vào giỏ
            </a>
        </div>
        @endforeach
    </div>
    
    <div style="margin-top: 40px; display: flex; justify-content: center;">
        {{ $all_products->links() }}
    </div>
</div>
@endsection
