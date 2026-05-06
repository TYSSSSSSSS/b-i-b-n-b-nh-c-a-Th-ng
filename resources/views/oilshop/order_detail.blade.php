@extends('layouts.oilshop')

@section('title', 'Chi tiết đơn hàng - TYS Bike')

@section('content')
<div class="container" style="padding-top: 100px; min-height: 80vh;">
    <div style="display: flex; gap: 30px;">
        <!-- Sidebar -->
        <div style="flex: 1;">
            @include('oilshop.partials.profile_sidebar')
        </div>

        <!-- Main -->
        <div style="flex: 3;">
            <div style="background: white; padding: 30px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <h2 style="font-weight: 800; color: var(--secondary);">CHI TIẾT ĐƠN HÀNG #{{ $order->id }}</h2>
                    <a href="{{ route('orders.index') }}" style="color: var(--secondary); text-decoration: none; font-size: 14px;"><i class="fa fa-arrow-left"></i> Quay lại</a>
                </div>

                <div style="display: flex; gap: 40px; margin-bottom: 40px;">
                    <div style="flex: 1;">
                        <h4 style="margin-bottom: 15px; font-weight: 700;">Thông tin người nhận</h4>
                        <div style="line-height: 1.8; color: #64748b;">
                            <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
                            <p><strong>Điện thoại:</strong> {{ $order->customer_phone }}</p>
                            <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <h4 style="margin-bottom: 15px; font-weight: 700;">Thông tin đơn hàng</h4>
                        <div style="line-height: 1.8; color: #64748b;">
                            <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Trạng thái:</strong> 
                                <span style="font-weight: 700; color: var(--secondary);">{{ strtoupper($order->status) }}</span>
                            </p>
                            <p><strong>Thanh toán:</strong> {{ $order->payment_method }}</p>
                        </div>
                    </div>
                </div>

                <h4 style="margin-bottom: 20px; font-weight: 700;">Danh sách sản phẩm</h4>
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                            <th style="padding: 15px;">Sản phẩm</th>
                            <th style="padding: 15px; text-align: center;">Đơn giá</th>
                            <th style="padding: 15px; text-align: center;">Số lượng</th>
                            <th style="padding: 15px; text-align: right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderDetails as $item)
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset($item->product->image) }}" width="50" style="border-radius: 5px;">
                                <span>{{ $item->product->name }}</span>
                            </td>
                            <td style="padding: 15px; text-align: center;">{{ number_format($item->price) }} đ</td>
                            <td style="padding: 15px; text-align: center;">{{ $item->quantity }}</td>
                            <td style="padding: 15px; text-align: right; font-weight: 700;">{{ number_format($item->price * $item->quantity) }} đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="padding: 20px 15px 5px; text-align: right; color: #64748b;">Tạm tính:</td>
                            <td style="padding: 20px 15px 5px; text-align: right; font-weight: 600;">{{ number_format($order->total_amount - $order->shipping_fee) }} đ</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="padding: 5px 15px; text-align: right; color: #64748b;">Phí vận chuyển:</td>
                            <td style="padding: 5px 15px; text-align: right; font-weight: 600;">{{ number_format($order->shipping_fee) }} đ</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="padding: 20px 15px; text-align: right; font-size: 18px; font-weight: 800; color: var(--secondary);">TỔNG CỘNG:</td>
                            <td style="padding: 20px 15px; text-align: right; font-size: 20px; font-weight: 800; color: var(--primary);">{{ number_format($order->total_amount) }} đ</td>
                        </tr>
                    </tfoot>
                </table>

                @if($order->note)
                    <div style="background: #f8fafc; padding: 20px; border-radius: 8px;">
                        <h5 style="margin-bottom: 10px; font-weight: 700;">Ghi chú của bạn:</h5>
                        <p style="font-style: italic; color: #64748b;">{{ $order->note }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
