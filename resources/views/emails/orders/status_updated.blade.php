<x-mail::message>
# Cập nhật trạng thái đơn hàng

Chào {{ $order->customer_name }},

Trạng thái đơn hàng **#{{ $order->id }}** của bạn đã được thay đổi thành: **{{ strtoupper($order->status) }}**.

@if($order->status == 'đang giao')
Đơn hàng của bạn đang được vận chuyển. Vui lòng giữ liên lạc để shipper có thể giao hàng cho bạn sớm nhất.
@elseif($order->status == 'đã giao')
Đơn hàng đã được giao thành công. Cảm ơn bạn đã mua hàng tại TYS Bike!
@elseif($order->status == 'đã hủy')
Đơn hàng của bạn đã bị hủy. Nếu có bất kỳ thắc mắc nào, vui lòng liên hệ với chúng tôi.
@endif

<x-mail::button :url="config('app.url') . '/orders/' . $order->id">
Xem chi tiết đơn hàng
</x-mail::button>

Trân trọng,<br>
Đội ngũ {{ config('app.name') }}
</x-mail::message>
