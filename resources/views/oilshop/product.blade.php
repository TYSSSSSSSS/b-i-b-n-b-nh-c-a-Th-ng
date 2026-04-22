@extends('layouts.oilshop')

@section('title', $product->name . ' - TYS OIL')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div style="display: flex; gap: 50px; background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
        <div style="flex: 1;">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 15px; border: 1px solid var(--border);">
        </div>
        <div style="flex: 1;">
            <div class="product-cat">{{ $product->category->name }}</div>
            <h1 style="font-size: 2.5rem; font-weight: 800; margin: 10px 0 20px; color: var(--secondary);">{{ $product->name }}</h1>
            
            <div style="font-size: 28px; font-weight: 800; color: var(--primary); margin-bottom: 25px;">
                @if($product->discount_price)
                    <span style="text-decoration: line-through; color: var(--text-light); font-size: 18px; margin-right: 15px;">{{ number_format($product->price) }} đ</span>
                    {{ number_format($product->discount_price) }} đ
                @else
                    {{ number_format($product->price) }} đ
                @endif
            </div>

            <p style="color: var(--text-light); margin-bottom: 30px; font-size: 1.1rem; line-height: 1.8;">
                {{ $product->description }}
            </p>

            <div style="margin-bottom: 30px; border-top: 1px solid var(--border); padding-top: 20px;">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="font-weight: 600;">Số lượng:</div>
                    <div style="display: flex; border: 1px solid var(--border); border-radius: 5px;">
                        <button style="padding: 10px 15px; border: none; background: none; cursor: pointer;">-</button>
                        <input type="number" value="1" style="width: 50px; border: none; border-left: 1px solid var(--border); border-right: 1px solid var(--border); text-align: center; outline: none;">
                        <button style="padding: 10px 15px; border: none; background: none; cursor: pointer;">+</button>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary" style="flex: 1; text-align: center; padding: 15px;">
                    <i class="fa fa-shopping-cart"></i> THÊM VÀO GIỎ HÀNG
                </a>
                <button class="btn" style="background: #f1f5f9; color: var(--text); padding: 15px 20px;">
                    <i class="fa fa-heart"></i>
                </button>
            </div>

            <div style="margin-top: 40px; display: flex; gap: 30px; font-size: 14px; color: var(--text-light);">
                <div><i class="fa fa-check-circle" style="color: #10b981;"></i> Hàng chính hãng 100%</div>
                <div><i class="fa fa-truck" style="color: var(--secondary);"></i> Giao hàng toàn quốc</div>
            </div>
        </div>
    </div>

    <!-- Product Details Long Text -->
    <div style="margin-top: 50px; background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border);">
        <h3 style="font-weight: 800; border-bottom: 2px solid var(--primary); display: inline-block; padding-bottom: 10px; margin-bottom: 30px;">CHI TIẾT SẢN PHẨM</h3>
        <div class="product-details-content">
            {!! nl2br(e($product->details)) !!}
            @if(empty($product->details))
                <p>Thông tin chi tiết đang được cập nhật cho sản phẩm {{ $product->name }}. Vui lòng liên hệ hotline để được tư vấn thêm.</p>
            @endif
        </div>
    </div>

    <!-- Reviews Section -->
    <div style="margin-top: 50px; background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border);">
        <h3 style="font-weight: 800; border-bottom: 2px solid var(--primary); display: inline-block; padding-bottom: 10px; margin-bottom: 30px;">ĐÁNH GIÁ TỪ KHÁCH HÀNG</h3>
        
        <div class="review-list">
            @forelse($product->reviews as $review)
                <div class="review-item">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <div style="font-weight: 700; color: var(--secondary);">{{ $review->user->name }}</div>
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= $review->rating ? 's' : 'r' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <div style="font-size: 12px; color: var(--text-light);">{{ $review->created_at->format('d/m/Y') }}</div>
                    </div>
                    <p style="margin-top: 10px; color: var(--text);">{{ $review->comment }}</p>
                </div>
            @empty
                <p style="color: var(--text-light); text-align: center; padding: 30px;">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên đánh giá!</p>
            @endforelse
        </div>

        @auth
            <div style="margin-top: 40px; border-top: 1px solid var(--border); padding-top: 30px;">
                <h4 style="font-weight: 700; margin-bottom: 20px;">Viết đánh giá của bạn</h4>
                <form action="{{ route('product.review', $product->id) }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Số sao:</label>
                        <select name="rating" style="width: 100%; padding: 10px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;">
                            <option value="5">5 Sao (Tuyệt vời)</option>
                            <option value="4">4 Sao (Tốt)</option>
                            <option value="3">3 Sao (Bình thường)</option>
                            <option value="2">2 Sao (Kém)</option>
                            <option value="1">1 Sao (Rất kém)</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Bình luận:</label>
                        <textarea name="comment" rows="4" style="width: 100%; padding: 15px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 200px;">GỬI ĐÁNH GIÁ</button>
                </form>
            </div>
        @else
            <div style="margin-top: 30px; text-align: center; padding: 20px; background: #f8fafc; border-radius: var(--radius);">
                <p>Vui lòng <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 700;">Đăng nhập</a> để gửi đánh giá của bạn.</p>
            </div>
        @endauth
    </div>

    <!-- Related Products -->
    <div class="section-title">
        <h2 style="font-weight: 800; font-size: 1.8rem;">SẢN PHẨM <span>LIÊN QUAN</span></h2>
    </div>
    <div class="product-grid" style="margin-bottom: 80px;">
        @foreach($related_products as $rel)
        <div class="product-card">
            <a href="{{ route('product.show', $rel->id) }}">
                <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="product-image">
            </a>
            <div class="product-cat">{{ $rel->category->name }}</div>
            <a href="{{ route('product.show', $rel->id) }}">
                <h3 class="product-name">{{ $rel->name }}</h3>
            </a>
            <div class="product-price">{{ number_format($rel->price) }} đ</div>
            <a href="{{ route('cart.add', $rel->id) }}" class="btn btn-primary" style="width: 100%; margin-top: 15px; text-align: center;">
                <i class="fa fa-shopping-cart"></i>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
