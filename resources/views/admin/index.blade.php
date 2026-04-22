@extends('admin.layouts.admin')

@section('page_title', 'Tổng quan hệ thống')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h3>Tổng người dùng</h3>
        <p>{{ number_format($stats['users']) }}</p>
    </div>
    <div class="stat-card">
        <h3>Tổng sản phẩm</h3>
        <p>{{ number_format($stats['products']) }}</p>
    </div>
    <div class="stat-card">
        <h3>Tổng đơn hàng</h3>
        <p>{{ number_format($stats['orders']) }}</p>
    </div>
    <div class="stat-card">
        <h3>Doanh thu (Đã giao)</h3>
        <p>{{ number_format($stats['revenue']) }} đ</p>
    </div>
</div>

<div class="table-container">
    <h3 style="margin-bottom: 20px;">Đơn hàng mới nhất</h3>
    <table>
        <thead>
            <tr>
                <th>Mã ĐH</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($latest_orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ number_format($order->total_amount) }} đ</td>
                <td>
                    <span class="status-badge 
                        @if($order->status == 'mới') status-new
                        @elseif($order->status == 'đang giao') status-shipping
                        @elseif($order->status == 'đã giao') status-delivered
                        @else status-cancelled @endif">
                        {{ $order->status }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="/admin/orders/{{ $order->id }}" class="btn btn-primary btn-sm">Chi tiết</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
