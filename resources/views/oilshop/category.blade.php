@extends('layouts.oilshop')

@section('title', $category->name . ' - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div style="background: linear-gradient(135deg, var(--secondary) 0%, #1e293b 100%); padding: 60px; border-radius: var(--radius); color: white; margin-bottom: 40px; text-align: center;">
        <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 15px;">{{ $category->name }}</h1>
        <p style="font-size: 1.1rem; opacity: 0.8; max-width: 700px; margin: 0 auto;">{{ $category->description ?? 'Khám phá các sản phẩm chất lượng cao dành riêng cho phân khúc ' . $category->name . '.' }}</p>
    </div>

    <div class="product-grid" style="margin-bottom: 60px;">
        @foreach($products as $product)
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
                    @if($loop->index < 2) <span class="p-badge p-badge-hot">Bán chạy</span> @endif
                </div>
                <div class="product-cat">{{ $category->name }}</div>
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

    <div style="margin-bottom: 80px; display: flex; justify-content: center;">
        {{ $products->links() }}
    </div>
</div>
@endsection
