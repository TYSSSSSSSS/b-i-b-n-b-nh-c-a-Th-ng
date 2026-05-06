@extends('layouts.oilshop')

@section('title', 'Sản phẩm yêu thích - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px;">
    <div style="display: flex; gap: 40px;">
        <!-- Sidebar -->
        <div style="flex: 1;">
            <div style="background: white; padding: 30px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <nav style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('profile') }}" style="padding: 12px 20px; border-radius: 8px; color: var(--text); transition: 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'"><i class="fa fa-user" style="margin-right: 10px;"></i> Hồ sơ cá nhân</a>
                    <a href="{{ route('orders.index') }}" style="padding: 12px 20px; border-radius: 8px; color: var(--text); transition: 0.3s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'"><i class="fa fa-shopping-bag" style="margin-right: 10px;"></i> Lịch sử đơn hàng</a>
                    <a href="{{ route('favorites') }}" style="padding: 12px 20px; border-radius: 8px; background: var(--primary); color: white; font-weight: 600;"><i class="fa fa-heart" style="margin-right: 10px;"></i> Sản phẩm yêu thích</a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div style="flex: 2.5;">
            <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <h2 style="font-weight: 800; color: var(--secondary); margin-bottom: 30px;">SẢN PHẨM YÊU THÍCH</h2>
                
                @if($favorites->count() > 0)
                <div class="product-grid" style="gap: 30px;">
                    @foreach($favorites as $favorite)
                    @php $product = $favorite->product; @endphp
                    @if($product)
                    <div class="product-card" style="position: relative;">
                        <a href="{{ route('favorite.toggle', $product->id) }}" style="position: absolute; top: 10px; right: 10px; z-index: 10; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); color: var(--primary); transition: 0.3s; text-decoration: none;" onmouseover="this.style.color='#d0021b'" onmouseout="this.style.color='var(--primary)'">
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
                            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center; display: block; padding: 10px 0;">
                                <i class="fa fa-shopping-cart"></i> THÊM VÀO GIỎ
                            </a>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                @else
                <div style="text-align: center; padding: 60px 0;">
                    <i class="far fa-heart" style="font-size: 60px; color: #e2e8f0; margin-bottom: 20px;"></i>
                    <p>Bạn chưa có sản phẩm yêu thích nào.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 20px;">KHÁM PHÁ SẢN PHẨM</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
