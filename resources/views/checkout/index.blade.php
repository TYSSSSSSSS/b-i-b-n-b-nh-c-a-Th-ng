@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Đặt hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Đặt hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <form action="{{ route('checkout.process') }}" method="post" class="beta-form-checkout">
            @csrf
            <div class="row">
                <div class="col-sm-6">
                    <h4>Thông tin thanh toán</h4>
                    <div class="space20">&nbsp;</div>

                    <div class="form-block">
                        <label for="customer_name">Họ và tên *</label>
                        <input type="text" id="customer_name" name="customer_name" placeholder="Họ và tên" required value="{{ old('customer_name') }}">
                    </div>

                    <div class="form-block">
                        <label for="customer_address">Địa chỉ *</label>
                        <input type="text" id="customer_address" name="customer_address" placeholder="Địa chỉ giao hàng" required value="{{ old('customer_address') }}">
                    </div>

                    <div class="form-block">
                        <label for="customer_phone">Điện thoại *</label>
                        <input type="text" id="customer_phone" name="customer_phone" placeholder="Số điện thoại" required value="{{ old('customer_phone') }}">
                    </div>
                    
                    <div class="form-block">
                        <label for="note">Ghi chú</label>
                        <textarea id="note" name="note" placeholder="Ghi chú đơn hàng, ví dụ: Giao sau 5h chiều">{{ old('note') }}</textarea>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="your-order">
                        <div class="your-order-head"><h5>Đơn hàng của bạn</h5></div>
                        <div class="your-order-body">
                            <div class="your-order-item">
                                <!--  one item	 -->
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                    <div class="media">
                                        <img width="35%" src="{{ asset($details['image']) }}" alt="" class="pull-left">
                                        <div class="media-body">
                                            <p class="font-large">{{ $details['name'] }}</p>
                                            <span class="color-gray your-order-info">Số lượng: {{ $details['quantity'] }}</span>
                                            <span class="color-gray your-order-info">Đơn giá: {{ number_format($details['price']) }}đ</span>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <br>
                                @endforeach
                                <!-- end one item -->
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        @if(Auth::check())
                        <div class="your-order-body" style="padding: 10px 0;">
                            <div class="form-block">
                                <label for="discount_code">Mã giảm giá (Chỉ dành cho thành viên)</label>
                                <input type="text" id="discount_code" name="discount_code" placeholder="Nhập mã giảm giá..." style="width: 70%; display: inline-block;">
                                <p style="color: green; font-size:12px; margin-top:5px;">(Mã "GIAM10" giảm 10% cho thành viên!)</p>
                            </div>
                        </div>
                        @endif

                        <div class="your-order-head">
                            <h5 id="total-price-text" data-total="{{ $total }}">Tổng tiền: {{ number_format($total) }}đ</h5>
                        </div>
                        
                        <div class="your-order-body">
                            <ul class="payment_methods methods">
                                <li class="payment_method_bacs">
                                    <input id="payment_method_bacs" type="radio" class="input-radio" name="payment_method" value="COD" checked="checked" data-order_button_text="">
                                    <label for="payment_method_bacs">Thanh toán khi nhận hàng (COD)</label>
                                    <div class="payment_box payment_method_bacs" style="display: block;">
                                        Cửa hàng sẽ gửi hàng đến địa chỉ của bạn, bạn xem hàng rồi thanh toán tiền cho nhân viên giao hàng.
                                    </div>						
                                </li>
                            </ul>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="beta-btn primary">Đặt hàng <i class="fa fa-chevron-right"></i></button>
                        </div>
                    </div> <!-- .your-order -->
                </div>
            </div>
        </form>
    </div> <!-- #content -->
</div> <!-- .container -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const discountInput = document.getElementById('discount_code');
        const totalPriceText = document.getElementById('total-price-text');
        
        if (discountInput && totalPriceText) {
            const originalTotal = parseInt(totalPriceText.getAttribute('data-total'));
            
            discountInput.addEventListener('input', function() {
                const code = this.value.trim();
                let displayTotal = originalTotal;
                
                if (code === 'GIAM10') {
                    displayTotal = originalTotal * 0.9;
                    totalPriceText.classList.add('text-success'); // Add some visual feedback
                    totalPriceText.innerHTML = `Tổng tiền (Đã giảm 10%): ${new Intl.NumberFormat('vi-VN').format(displayTotal)}đ`;
                } else {
                    totalPriceText.classList.remove('text-success');
                    totalPriceText.innerHTML = `Tổng tiền: ${new Intl.NumberFormat('vi-VN').format(originalTotal)}đ`;
                }
            });
        }
    });
</script>
@endsection
