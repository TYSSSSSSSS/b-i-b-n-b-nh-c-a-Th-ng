@extends('layouts.oilshop')

@section('title', 'Lịch sử đơn hàng - TYS Bike')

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
                <h2 style="font-weight: 800; margin-bottom: 30px; color: var(--secondary);">LỊCH SỬ ĐƠN HÀNG</h2>

                @if($orders->count() > 0)
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border); text-align: left;">
                                <th style="padding: 15px;">Mã ĐH</th>
                                <th style="padding: 15px;">Ngày đặt</th>
                                <th style="padding: 15px;">Trạng thái</th>
                                <th style="padding: 15px;">Tổng cộng</th>
                                <th style="padding: 15px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr style="border-bottom: 1px solid var(--border);">
                                    <td style="padding: 15px; font-weight: 700;">#{{ $order->id }}</td>
                                    <td style="padding: 15px;">{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td style="padding: 15px;">
                                        @php
                                            $badgeClass = '';
                                            switch($order->status) {
                                                case 'mới': $badgeClass = 'background: #dcfce7; color: #166534;'; break;
                                                case 'đang giao': $badgeClass = 'background: #fef9c3; color: #854d0e;'; break;
                                                case 'đã giao': $badgeClass = 'background: #e0f2fe; color: #0369a1;'; break;
                                                case 'đã hủy': $badgeClass = 'background: #fee2e2; color: #991b1b;'; break;
                                            }
                                        @endphp
                                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; {{ $badgeClass }}">
                                            {{ strtoupper($order->status) }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px; font-weight: 700; color: var(--primary);">{{ number_format($order->total_amount) }} đ</td>
                                    <td style="padding: 15px;">
                                        <a href="{{ route('orders.show', $order->id) }}" style="color: var(--secondary); font-weight: 600; text-decoration: none; border: 1px solid var(--secondary); padding: 5px 15px; border-radius: 5px; font-size: 13px;">Chi tiết</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="text-align: center; padding: 50px 0;">
                        <i class="fa fa-receipt" style="font-size: 60px; color: #e2e8f0; margin-bottom: 20px;"></i>
                        <p style="color: #64748b;">Bạn chưa có đơn hàng nào.</p>
                        <a href="/" class="btn btn-primary" style="margin-top: 20px;">MUA SẮM NGAY</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
