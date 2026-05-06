@extends('layouts.oilshop')

@section('title', 'Trang chủ - TYS Bike')

@section('content')
<!-- Hero Slider -->
<section class="hero">
    <div class="container" style="display: flex; align-items: center; justify-content: space-between; width: 100%; gap: 40px;">
        @if($slides->count() > 0)
            @php $slide = $slides->first(); @endphp
            <div class="hero-content" style="flex: 1;">
                <h1 style="font-size: 3rem; font-weight: 800; line-height: 1.2; margin-bottom: 15px; color: var(--secondary);">{{ $slide->title }}</h1>
                <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
                    {{ $slide->description ?? 'Chuyên đồ chơi xe máy, linh kiện nâng cấp hiệu năng và các dòng nhớt cao cấp cho xế yêu.' }}
                </p>
                <a href="#all-products" class="btn btn-primary">MUA NGAY</a>
            </div>
            <!-- Standard Placeholder for Slide Image -->
            <div style="flex: 1.5; display: flex; justify-content: flex-end;">
                <img src="{{ Str::startsWith($slide->image, 'http') ? $slide->image : asset($slide->image) }}" alt="{{ $slide->title }}" style="width: 100%; max-height: 400px; object-fit: contain; border-radius: 20px;">
            </div>
        @else
            <div class="hero-content" style="flex: 1;">
                <h1>Đồ chơi xe & <span>Nâng cấp</span></h1>
                <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
                    Cung cấp đồ chơi xe máy, phụ tùng kiểng và linh kiện nâng cấp chính hãng. Nâng tầm đẳng cấp cho xế yêu của bạn.
                </p>
                <a href="#all-products" class="btn btn-primary">KHÁM PHÁ NGAY</a>
            </div>
            <div style="flex: 1.5; display: flex; justify-content: flex-end;">
                <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=640&auto=format&fit=crop" alt="Motorcycle Parts" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 20px; box-shadow: var(--shadow-lg);">
            </div>
        @endif
    </div>
</section>

<!-- Sections -->
<section class="selector-wizard" data-aos="fade-up">
    <div class="container">
        <div class="section-title">
            <h2 style="font-weight: 800; font-size: 1.8rem;">TÌM PHỤ TÙNG <span>PHÙ HỢP</span></h2>
            <p>Chọn nhu cầu của bạn để chúng tôi gợi ý sản phẩm tốt nhất</p>
        </div>
        
        <div class="wizard-steps" id="oil-wizard">
            <div class="wizard-card" onclick="location.href='{{ route('category', 'do-choi-xe') }}'">
                <i class="fa fa-motorcycle"></i>
                <h3>Đồ chơi xe</h3>
                <p>Phụ kiện trang trí, nâng cấp hiệu năng</p>
            </div>

            <div class="wizard-card" onclick="location.href='{{ route('category', 'dau-nhot-phu-gia') }}'">
                <i class="fa fa-tools"></i>
                <h3>Bảo dưỡng & Nhớt</h3>
                <p>Nhông sên dĩa, má phanh, dầu nhớt</p>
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
            @if($product->discount_price)
                <span class="discount-tag">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
            @endif
            <div class="product-image-wrapper">
                <a href="{{ route('product.show', $product->id) }}">
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
                </a>
            </div>
            <div class="product-info">
                <div class="product-badges">
                    <span class="p-badge p-badge-new">Mới về</span>
                </div>
                <div class="product-cat">{{ $product->category->name }}</div>
                <a href="{{ route('product.show', $product->id) }}">
                    <h3 class="product-name">{{ $product->name }}</h3>
                </a>
                <div class="product-price-wrapper">
                    @if($product->discount_price)
                        <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                        <span class="product-price">{{ number_format($product->discount_price) }} đ</span>
                    @else
                        <span class="product-price">{{ number_format($product->price) }} đ</span>
                    @endif
                </div>
                <div class="product-promo-text">
                    <i class="fa fa-check-circle"></i> Chính hãng 100%
                </div>
            </div>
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
            @if($product->discount_price)
                <span class="discount-tag">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
            @endif
            <div class="product-image-wrapper">
                <a href="{{ route('product.show', $product->id) }}">
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
                </a>
            </div>
            <div class="product-info">
                <div class="product-badges">
                    <span class="p-badge p-badge-promo">Khuyến mãi</span>
                </div>
                <div class="product-cat">{{ $product->category->name }}</div>
                <a href="{{ route('product.show', $product->id) }}">
                    <h3 class="product-name">{{ $product->name }}</h3>
                </a>
                <div class="product-price-wrapper">
                    @if($product->discount_price)
                        <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                        <span class="product-price">{{ number_format($product->discount_price) }} đ</span>
                    @else
                        <span class="product-price">{{ number_format($product->price) }} đ</span>
                    @endif
                </div>
                <div class="product-promo-text">
                    <i class="fa fa-gift"></i> Quà tặng hấp dẫn
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Recommended Products -->
    <div class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">SẢN PHẨM <span>ĐỀ NGHỊ</span></h2>
    </div>
    <div class="product-grid">
        @foreach($recommended_products as $product)
        <div class="product-card" style="position: relative;">
            @if($product->discount_price)
                <span class="discount-tag">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
            @endif
            <a href="{{ route('favorite.toggle', $product->id) }}" style="position: absolute; top: 10px; right: 10px; z-index: 10; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); color: {{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#cbd5e1' }}; transition: 0.3s; text-decoration: none;" onmouseover="this.style.color='#d0021b'" onmouseout="this.style.color='{{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#cbd5e1' }}'">
                <i class="fa fa-heart"></i>
            </a>
            <div class="product-image-wrapper">
                <a href="{{ route('product.show', $product->id) }}">
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
                </a>
            </div>
            <div class="product-info">
                <div class="product-badges">
                    <span class="p-badge p-badge-hot">Bán chạy</span>
                </div>
                <div class="product-cat">{{ $product->category->name }}</div>
                <a href="{{ route('product.show', $product->id) }}">
                    <h3 class="product-name">{{ $product->name }}</h3>
                </a>
                <div class="product-price-wrapper">
                    @if($product->discount_price)
                        <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                        <span class="product-price">{{ number_format($product->discount_price) }} đ</span>
                    @else
                        <span class="product-price">{{ number_format($product->price) }} đ</span>
                    @endif
                </div>
                <div class="product-promo-text">
                    <i class="fa fa-star"></i> Khuyên dùng
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- All Products -->
    <div id="all-products" class="section-title">
        <h2 style="font-weight: 800; font-size: 2rem;">TẤT CẢ <span>SẢN PHẨM</span></h2>
    </div>
    <div class="product-grid">
        @foreach($all_products as $product)
        <div class="product-card" style="position: relative;">
            @if($product->discount_price)
                <span class="discount-tag">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
            @endif
            <a href="{{ route('favorite.toggle', $product->id) }}" style="position: absolute; top: 10px; right: 10px; z-index: 10; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); color: {{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#cbd5e1' }}; transition: 0.3s; text-decoration: none;" onmouseover="this.style.color='#d0021b'" onmouseout="this.style.color='{{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#cbd5e1' }}'">
                <i class="fa fa-heart"></i>
            </a>
            <div class="product-image-wrapper">
                <a href="{{ route('product.show', $product->id) }}">
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" class="product-image">
                </a>
            </div>
            <div class="product-info">
                <div class="product-cat">{{ $product->category->name }}</div>
                <a href="{{ route('product.show', $product->id) }}">
                    <h3 class="product-name">{{ $product->name }}</h3>
                </a>
                <div class="product-price-wrapper">
                    @if($product->discount_price)
                        <span class="product-old-price">{{ number_format($product->price) }} đ</span>
                        <span class="product-price">{{ number_format($product->discount_price) }} đ</span>
                    @else
                        <span class="product-price">{{ number_format($product->price) }} đ</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div style="margin-top: 40px; display: flex; justify-content: center;">
        {{ $all_products->links() }}
    </div>
</div>
@endsection
