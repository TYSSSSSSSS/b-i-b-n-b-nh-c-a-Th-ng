@extends('layouts.oilshop')

@section('content')
<div class="container" style="padding-top: 120px; padding-bottom: 80px;">
    <div style="margin-bottom: 40px; text-align: center;">
        <h1 style="font-size: 32px; font-weight: 800; color: var(--secondary); margin-bottom: 10px;">KẾT QUẢ TÌM KIẾM</h1>
        <p style="color: #64748b;">Tìm thấy {{ $all_products->total() }} sản phẩm cho từ khóa <strong>"{{ $search }}"</strong></p>
    </div>

    @if($all_products->count() > 0)
        <div class="product-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
            @foreach($all_products as $product)
                <div class="product-item" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s;">
                    <a href="{{ route('product.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                        <div style="height: 250px; overflow: hidden; background: #f8fafc; position: relative;">
                            <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; padding: 20px;">
                            @if($product->is_sale)
                                <span style="position: absolute; top: 15px; left: 15px; background: var(--primary); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">SALE</span>
                            @endif
                        </div>
                        <div style="padding: 20px;">
                            <h3 style="font-size: 16px; margin-bottom: 10px; height: 40px; overflow: hidden;">{{ $product->name }}</h3>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-size: 18px; font-weight: 800; color: var(--primary);">{{ number_format($product->discount_price ?: $product->price) }}đ</span>
                                @if($product->discount_price)
                                    <span style="text-decoration: line-through; color: #94a3b8; font-size: 14px;">{{ number_format($product->price) }}đ</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 50px; display: flex; justify-content: center;">
            {{ $all_products->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 100px 0;">
            <i class="fa fa-search" style="font-size: 64px; color: #e2e8f0; margin-bottom: 20px;"></i>
            <p style="font-size: 18px; color: #64748b;">Rất tiếc, chúng tôi không tìm thấy sản phẩm nào khớp với tìm kiếm của bạn.</p>
            <a href="/" class="btn" style="margin-top: 20px; display: inline-block; background: var(--secondary); color: white; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: 700;">QUAY LẠI TRANG CHỦ</a>
        </div>
    @endif
</div>
@endsection
