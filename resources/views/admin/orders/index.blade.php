@extends('admin.layouts.admin')

@section('page_title', 'Quản lý đơn hàng')

@section('content')
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Mã ĐH</th>
                <th>Khách hàng</th>
                <th>Số điện thoại</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td style="font-weight: 600;">{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td style="font-weight: 700; color: var(--primary);">{{ number_format($order->total_amount) }} đ</td>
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
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1;"><i class="fa fa-eye"></i></a>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: #fee2e2; color: #991b1b;"><i class="fa fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
