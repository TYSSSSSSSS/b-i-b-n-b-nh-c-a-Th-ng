@extends('layouts.oilshop')

@section('title', $category->name . ' - TYS OIL')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div style="background: linear-gradient(135deg, var(--secondary) 0%, #1e293b 100%); padding: 60px; border-radius: var(--radius); color: white; margin-bottom: 40px; text-align: center;">
        <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 15px;">{{ $category->name }}</h1>
        <p style="font-size: 1.1rem; opacity: 0.8; max-width: 700px; margin: 0 auto;">{{ $category->description ?? 'Khám phá các sản phẩm dầu nhớt chất lượng cao dành riêng cho phân khúc ' . $category->name . '.' }}</p>
    </div>

    <div class="product-grid" style="margin-bottom: 60px;">
        @foreach($products as $product)
        <div class="product-card">
            @if($product->is_new) <span class="badge badge-new">NEW</span> @endif
            @if($product->is_sale) <span class="badge badge-sale">SALE</span> @endif
            
            <a href="{{ route('product.show', $product->id) }}">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $category->name }}</div>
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
                <i class="fa fa-shopping-cart"></i> THÊM VÀO GIỎ
            </a>
        </div>
        @endforeach
    </div>

    <div style="margin-bottom: 80px; display: flex; justify-content: center;">
        {{ $products->links() }}
    </div>
</div>
@endsection
