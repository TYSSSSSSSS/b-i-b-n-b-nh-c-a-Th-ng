@extends('admin.layouts.admin')

@section('page_title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div style="display: flex; gap: 30px; align-items: flex-start;">
    <!-- Order Info -->
    <div style="flex: 2;">
        <div class="table-container">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Danh sách sản phẩm</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderDetails as $item)
                    <tr>
                        <td style="display: flex; align-items: center; gap: 10px;">
                            <img src="{{ $item->product->image }}" width="50" style="border-radius: 5px;">
                            {{ $item->product->name }}
                        </td>
                        <td>{{ number_format($item->price) }} đ</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="font-weight: 700;">{{ number_format($item->price * $item->quantity) }} đ</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; padding-top: 20px; font-weight: 600;">Tạm tính:</td>
                        <td style="padding-top: 20px; font-weight: 700;">{{ number_format($order->total_amount) }} đ</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: 600;">Phí vận chuyển:</td>
                        <td style="font-weight: 700;">{{ number_format($order->shipping_fee) }} đ</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right; font-size: 18px; font-weight: 800; color: var(--secondary);">TỔNG CỘNG:</td>
                        <td style="font-size: 20px; font-weight: 800; color: var(--primary);">{{ number_format($order->total_amount + $order->shipping_fee) }} đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Ghi chú khách hàng</h3>
            <p style="background: #f8fafc; padding: 20px; border-radius: 8px; font-style: italic; color: #64748b;">
                {{ $order->note ?: 'Không có ghi chú.' }}
            </p>
        </div>
    </div>

    <!-- Customer & Status -->
    <div style="flex: 1;">
        <div class="table-container">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Thông tin khách hàng</h3>
            <div style="line-height: 2;">
                <div><strong>Người nhận:</strong> {{ $order->customer_name }}</div>
                <div><strong>Số điện thoại:</strong> {{ $order->customer_phone }}</div>
                <div><strong>Email:</strong> {{ $order->email }}</div>
                <div><strong>Địa chỉ:</strong> {{ $order->customer_address }}</div>
                <div><strong>Thanh toán:</strong> {{ $order->payment_method }}</div>
            </div>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Cập nhật trạng thái</h3>
            
            @if(session('error'))
                <div style="padding: 10px; background-color: #fee2e2; color: #b91c1c; border-radius: 5px; margin-bottom: 15px;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 20px;">
                    @if(in_array($order->status, ['đã giao', 'đã hủy']))
                        <select style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; background-color: #f1f5f9; cursor: not-allowed;" disabled>
                            <option selected>{{ $order->status == 'đã giao' ? 'Đã hoàn thành' : 'Đã hủy bỏ' }}</option>
                        </select>
                        <p style="font-size: 13px; color: var(--danger); margin-top: 10px;"><i class="fa fa-lock"></i> Đơn hàng đã ở trạng thái cuối cùng, không thể thay đổi nữa.</p>
                    @else
                        <select name="status" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" onchange="this.form.submit()">
                            @if($order->status == 'mới')
                                <option value="mới" selected>Mới (Chưa xử lý)</option>
                            @endif
                            <option value="đang giao" {{ $order->status == 'đang giao' ? 'selected' : '' }}>Đang vận chuyển</option>
                            <option value="đã giao">Đã hoàn thành</option>
                            <option value="đã hủy">Đã hủy bỏ</option>
                        </select>
                        <p style="font-size: 12px; color: var(--text-light); margin-top: 10px;"><i class="fa fa-info-circle"></i> Khi thay đổi trạng thái, hệ thống sẽ tự động gửi email thông báo cho khách hàng.</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
