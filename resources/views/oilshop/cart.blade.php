@extends('layouts.oilshop')

@section('title', 'Giỏ hàng - TYS OIL')

@section('content')
<div class="container" style="margin-top: 50px;">
    <h2 style="font-weight: 800; margin-bottom: 30px; color: var(--secondary); text-align: center;">GIỎ HÀNG CỦA BẠN</h2>

    @if(count($cart) > 0)
    <div style="display: flex; gap: 40px;">
        <div style="flex: 2;">
            <div class="table-container" style="background: white; padding: 20px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border);">
                            <th style="padding: 15px; text-align: left;">Sản phẩm</th>
                            <th style="padding: 15px; text-align: center;">Giá</th>
                            <th style="padding: 15px; text-align: center;">Số lượng</th>
                            <th style="padding: 15px; text-align: center;">Tổng</th>
                            <th style="padding: 15px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 20px; display: flex; align-items: center; gap: 15px;">
                                    <img src="{{ $details['image'] }}" width="60" style="border-radius: 8px;">
                                    <span style="font-weight: 600;">{{ $details['name'] }}</span>
                                </td>
                                <td style="padding: 15px; text-align: center;">{{ number_format($details['price']) }} đ</td>
                                <td style="padding: 15px; text-align: center;">
                                    <form action="{{ route('cart.update', $id) }}" method="GET" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
                                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" style="width: 60px; padding: 5px; text-align: center; border-radius: 5px; border: 1px solid var(--border);">
                                        <button type="submit" class="btn" style="background: var(--secondary); color: white; padding: 5px 10px; font-size: 12px;"><i class="fa fa-sync"></i></button>
                                    </form>
                                </td>
                                <td style="padding: 15px; text-align: center; font-weight: 700; color: var(--primary);">{{ number_format($details['price'] * $details['quantity']) }} đ</td>
                                <td style="padding: 15px; text-align: center;">
                                    <a href="{{ route('cart.remove', $id) }}" style="color: #ef4444;"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="margin-top: 20px; text-align: right;">
                    <a href="{{ route('cart.clear') }}" style="color: #64748b; font-size: 14px;">Xóa toàn bộ giỏ hàng</a>
                </div>
            </div>
        </div>

        <div style="flex: 1;">
            <div style="background: white; padding: 30px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow); position: sticky; top: 100px;">
                <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid var(--border);">
                    @auth
                        <form action="{{ route('cart.coupon') }}" method="POST" style="display: flex; gap: 10px;">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Mã giảm giá" style="flex: 1; padding: 10px; border: 1px solid var(--border); border-radius: 8px; outline: none;">
                            <button type="submit" class="btn" style="background: var(--secondary); color: white; padding: 10px 20px;">ÁP DỤNG</button>
                        </form>
                    @else
                        <div style="background: #fff7ed; padding: 15px; border-radius: 8px; border: 1px solid #fed7aa; color: #9a3412; font-size: 14px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa fa-info-circle"></i>
                            <span>Vui lòng <a href="{{ route('login') }}" style="font-weight: 700; text-decoration: underline; color: #9a3412;">đăng nhập</a> để sử dụng mã giảm giá.</span>
                        </div>
                    @endauth
                    @if(session()->has('coupon'))
                        <div style="margin-top: 10px; background: #f1f5f9; padding: 10px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border: 1px dashed #cbd5e1;">
                            <span style="font-size: 13px;">Đang dùng: <strong>{{ session('coupon.code') }}</strong></span>
                            <a href="{{ route('cart.coupon.remove') }}" style="color: #ef4444; font-size: 13px;"><i class="fa fa-times"></i> Gỡ</a>
                        </div>
                    @endif
                </div>

                <div style="border-top: 1px solid var(--border); margin: 20px 0; padding-top: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span>Tạm tính:</span>
                        <span style="font-weight: 600;">{{ number_format($total) }} đ</span>
                    </div>

                    @if(session()->has('coupon'))
                        @php
                            $discount = 0;
                            if(session('coupon.type') == 'percent') {
                                $discount = $total * (session('coupon.value') / 100);
                            } else {
                                $discount = session('coupon.value');
                            }
                            $final_total = $total - $discount;
                        @endphp
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: #166534;">
                            <span>Giảm giá ({{ session('coupon.code') }}):</span>
                            <span style="font-weight: 600;">- {{ number_format($discount) }} đ</span>
                        </div>
                    @else
                        @php $final_total = $total; @endphp
                    @endif

                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span>Phí vận chuyển:</span>
                        <span style="font-weight: 600;">Miễn phí</span>
                    </div>
                </div>

                <div style="padding-top: 10px; display: flex; justify-content: space-between;">
                    <span style="font-weight: 800; font-size: 18px;">THÀNH TIỀN:</span>
                    <span style="font-weight: 800; font-size: 22px; color: var(--primary);">{{ number_format($final_total) }} đ</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width: 100%; text-align: center; padding: 15px; font-size: 16px;">TIẾN HÀNH THANH TOÁN</a>
                <a href="{{ route('home') }}" style="display: block; text-align: center; margin-top: 15px; color: var(--text-light); font-size: 14px;">Tiếp tục mua sắm</a>
            </div>
        </div>
    </div>
    @else
    <div style="text-align: center; padding: 100px 0;">
        <i class="fa fa-shopping-basket" style="font-size: 80px; color: #e2e8f0; margin-bottom: 20px;"></i>
        <h3>Giỏ hàng đang trống</h3>
        <p style="color: var(--text-light); margin-top: 10px;">Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>
        <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 30px;">VỀ TRANG CHỦ</a>
    </div>
    @endif
</div>
@endsection
