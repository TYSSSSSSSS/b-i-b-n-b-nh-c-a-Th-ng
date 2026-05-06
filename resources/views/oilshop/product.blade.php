@extends('layouts.oilshop')

@section('title', $product->name . ' - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div style="display: flex; gap: 50px; background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
        <div style="flex: 1;">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 15px; border: 1px solid var(--border);">
        </div>
        <div style="flex: 1;">
            <div class="product-cat" style="color: var(--primary); font-weight: 700;">{{ $product->category->name }}</div>
            <h1 style="font-size: 2.5rem; font-weight: 800; margin: 10px 0 15px; line-height: 1.2;">{{ $product->name }}</h1>
            
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                <div style="font-size: 32px; font-weight: 800; color: var(--primary);">
                    @if($product->discount_price)
                        {{ number_format($product->discount_price) }} đ
                    @else
                        {{ number_format($product->price) }} đ
                    @endif
                </div>
                @if($product->discount_price)
                    <div style="text-decoration: line-through; color: #999; font-size: 18px;">{{ number_format($product->price) }} đ</div>
                    <div style="background: var(--primary); color: white; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 14px;">
                        -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                    </div>
                @endif
            </div>

            <div style="background: #fff9f9; border: 1px solid #ffebeb; padding: 15px; border-radius: 8px; margin-bottom: 30px;">
                <div style="font-weight: 700; color: #d0021b; margin-bottom: 10px;"><i class="fa fa-gift"></i> ƯU ĐÃI ĐẶC BIỆT</div>
                <ul style="font-size: 14px; color: #555; padding-left: 20px; list-style-type: disc;">
                    <li>Tặng voucher giảm 10% cho lần mua đồ chơi xe tiếp theo.</li>
                    <li>Miễn phí công lắp đặt tại cửa hàng.</li>
                    <li>Hỗ trợ trả góp 0% qua thẻ tín dụng.</li>
                </ul>
            </div>

            <p style="color: #555; margin-bottom: 30px; font-size: 1rem; line-height: 1.7;">
                {{ $product->description }}
            </p>

            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px;">
                <div style="font-weight: 700; font-size: 14px;">SỐ LƯỢNG:</div>
                <div style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; width: 120px;">
                    <button id="btn-minus" type="button" style="flex: 1; padding: 8px; border: none; background: #f8f8f8; cursor: pointer; font-weight: bold;">-</button>
                    <input id="quantity-input" type="number" name="quantity" value="1" min="1" style="width: 40px; border: none; text-align: center; font-weight: 700; outline: none; background: white;">
                    <button id="btn-plus" type="button" style="flex: 1; padding: 8px; border: none; background: #f8f8f8; cursor: pointer; font-weight: bold;">+</button>
                </div>
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 30px;">
                <a id="btn-buy-now" href="{{ route('cart.buyNow', $product->id) }}?quantity=1" class="btn btn-primary" style="flex: 2; text-align: center; padding: 18px; font-size: 18px; font-weight: 800; background: #d0021b;">
                    MUA NGAY <span style="display: block; font-size: 12px; font-weight: 400; opacity: 0.9;">Giao tận nơi hoặc nhận tại cửa hàng</span>
                </a>
                <a id="btn-add-to-cart" href="{{ route('cart.add', $product->id) }}?quantity=1" class="btn" style="flex: 1; text-align: center; padding: 18px; border: 2px solid #d0021b; color: #d0021b; font-weight: 700; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <i class="fa fa-cart-plus" style="font-size: 20px;"></i>
                    <span style="font-size: 12px;">THÊM GIỎ HÀNG</span>
                </a>
                <a href="{{ route('favorite.toggle', $product->id) }}" class="btn" style="flex: 0 0 60px; text-align: center; padding: 18px 0; border: 2px solid #cbd5e1; color: {{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#94a3b8' }}; font-weight: 700; display: flex; flex-direction: column; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.borderColor='#d0021b'; this.style.color='#d0021b';" onmouseout="this.style.borderColor='#cbd5e1'; this.style.color='{{ (Auth::check() && Auth::user()->favorites->where('product_id', $product->id)->first()) ? '#d0021b' : '#94a3b8' }}';">
                    <i class="fa fa-heart" style="font-size: 24px;"></i>
                </a>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; padding: 20px; background: #f8fafc; border-radius: 8px; border: 1px solid #edf2f7;">
                <div style="display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600;">
                    <i class="fa fa-shield-alt" style="color: #10b981; font-size: 18px;"></i> Bảo hành chính hãng
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600;">
                    <i class="fa fa-undo" style="color: #3b82f6; font-size: 18px;"></i> Đổi trả trong 7 ngày
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600;">
                    <i class="fa fa-truck" style="color: #f59e0b; font-size: 18px;"></i> Giao hàng siêu tốc
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600;">
                    <i class="fa fa-headset" style="color: #8b5cf6; font-size: 18px;"></i> Hỗ trợ kỹ thuật 24/7
                </div>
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
            @if($rel->discount_price)
                <span class="discount-tag">-{{ round((($rel->price - $rel->discount_price) / $rel->price) * 100) }}%</span>
            @endif
            <div class="product-image-wrapper">
                <a href="{{ route('product.show', $rel->id) }}">
                    <img src="{{ Str::startsWith($rel->image, 'http') ? $rel->image : asset($rel->image) }}" alt="{{ $rel->name }}" class="product-image">
                </a>
            </div>
            <div class="product-info">
                <div class="product-cat">{{ $rel->category->name }}</div>
                <a href="{{ route('product.show', $rel->id) }}">
                    <h3 class="product-name">{{ $rel->name }}</h3>
                </a>
                <div class="product-price-wrapper">
                    @if($rel->discount_price)
                        <span class="product-old-price">{{ number_format($rel->price) }} đ</span>
                        <span class="product-price">{{ number_format($rel->discount_price) }} đ</span>
                    @else
                        <span class="product-price">{{ number_format($rel->price) }} đ</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qtyInput = document.getElementById('quantity-input');
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        const btnAdd = document.getElementById('btn-add-to-cart');
        const btnBuy = document.getElementById('btn-buy-now');

        const baseAddUrl = "{{ route('cart.add', $product->id) }}";
        const baseBuyUrl = "{{ route('cart.buyNow', $product->id) }}";

        function updateUrls() {
            let qty = parseInt(qtyInput.value);
            if (isNaN(qty) || qty < 1) {
                qty = 1;
                qtyInput.value = 1;
            }
            btnAdd.href = `${baseAddUrl}?quantity=${qty}`;
            btnBuy.href = `${baseBuyUrl}?quantity=${qty}`;
        }

        btnMinus.addEventListener('click', function() {
            let currentQty = parseInt(qtyInput.value);
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
                updateUrls();
            }
        });

        btnPlus.addEventListener('click', function() {
            let currentQty = parseInt(qtyInput.value);
            qtyInput.value = currentQty + 1;
            updateUrls();
        });

        qtyInput.addEventListener('change', updateUrls);
    });
</script>
@endsection
