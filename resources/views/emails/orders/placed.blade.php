<x-mail::message>
# Cảm ơn bạn đã đặt hàng!

Chào {{ $order->customer_name }},

Đơn hàng **#{{ $order->id }}** của bạn đã được tiếp nhận và đang được xử lý.

## Chi tiết đơn hàng:
| Sản phẩm | Số lượng | Giá |
| :--- | :---: | :--- |
@foreach($order->orderDetails as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | {{ number_format($item->price) }} đ |
@endforeach
| **Tổng cộng** | | **{{ number_format($order->total_amount) }} đ** |

**Địa chỉ giao hàng:** {{ $order->customer_address }}
**Số điện thoại:** {{ $order->customer_phone }}

Chúng tôi sẽ thông báo cho bạn khi đơn hàng được chuyển đi.

<x-mail::button :url="config('app.url') . '/orders/' . $order->id">
Xem trạng thái đơn hàng
</x-mail::button>

Trân trọng,<br>
Đội ngũ {{ config('app.name') }}
</x-mail::message>
