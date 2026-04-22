@extends('layouts.oilshop')

@section('title', 'Đặt hàng thành công - TYS OIL')

@section('content')
<div class="container" style="margin: 100px auto; text-align: center; max-width: 600px;">
    <div style="background: white; padding: 60px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
        <div style="width: 80px; height: 80px; background: #dcfce7; color: #166534; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 40px;">
            <i class="fa fa-check"></i>
        </div>
        <h2 style="font-weight: 800; color: var(--secondary); margin-bottom: 15px;">ĐẶT HÀNG THÀNH CÔNG!</h2>
        <p style="color: var(--text-light); margin-bottom: 30px; line-height: 1.6;">
            Cảm ơn bạn đã tin tưởng TYS OIL. Đơn hàng <strong>#{{ $order->id }}</strong> của bạn đã được ghi nhận. 
            Chúng tôi đã gửi email xác nhận chi tiết đến địa chỉ <strong>{{ $order->email }}</strong>.
        </p>
        
        <div style="background: #f8fafc; padding: 25px; border-radius: 12px; margin-bottom: 40px; text-align: left;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-light);">Mã đơn hàng:</span>
                <span style="font-weight: 700;">#{{ $order->id }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-light);">Người nhận:</span>
                <span style="font-weight: 700;">{{ $order->customer_name }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span style="color: var(--text-light);">Tổng tiền:</span>
                <span style="font-weight: 700; color: var(--primary);">{{ number_format($order->total_amount) }} đ</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--text-light);">Trạng thái:</span>
                <span style="font-weight: 700; color: #0369a1;">Đang xử lý</span>
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <a href="{{ route('home') }}" class="btn btn-primary" style="flex: 1; padding: 15px;">TIẾP TỤC MUA SẮM</a>
            <a href="#" class="btn" style="flex: 1; background: var(--secondary); color: white; padding: 15px;">XEM ĐƠN HÀNG</a>
        </div>
    </div>
</div>
@endsection
