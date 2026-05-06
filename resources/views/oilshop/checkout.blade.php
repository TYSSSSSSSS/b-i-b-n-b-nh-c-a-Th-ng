@extends('layouts.oilshop')

@section('title', 'Thanh toán - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px;">
    <h2 style="font-weight: 800; margin-bottom: 20px; color: var(--secondary); text-align: center;">THANH TOÁN ĐƠN HÀNG</h2>

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; border: 1px solid #fecaca;">
            <ul style="list-style: none; margin: 0; padding: 0;">
                @foreach($errors->all() as $error)
                    <li><i class="fa fa-exclamation-circle"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 40px;">
            <div style="flex: 1.5;">
                <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                    <h3 style="margin-bottom: 25px; font-weight: 800; color: var(--secondary); border-bottom: 2px solid var(--border); padding-bottom: 10px;">THÔNG TIN GIAO HÀNG</h3>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                        <input type="text" name="customer_name" value="{{ Auth::check() ? Auth::user()->name : old('customer_name') }}" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập họ và tên người nhận" required>
                    </div>

                    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại *</label>
                            <input type="text" name="customer_phone" value="{{ Auth::check() ? Auth::user()->phone : old('customer_phone') }}" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập số điện thoại" required>
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                            <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập địa chỉ email" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ nhận hàng *</label>
                        <input type="text" name="customer_address" value="{{ Auth::check() ? Auth::user()->address : old('customer_address') }}" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành" required>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Ghi chú</label>
                        <textarea name="note" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none; height: 100px;" placeholder="Ghi chú về đơn hàng, ví dụ: thời gian giao hàng, chỉ dẫn địa chỉ...">{{ old('note') }}</textarea>
                    </div>

                    <h3 style="margin-top: 40px; margin-bottom: 25px; font-weight: 800; color: var(--secondary); border-bottom: 2px solid var(--border); padding-bottom: 10px;">PHƯƠNG THỨC THANH TOÁN</h3>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <label style="display: flex; align-items: center; gap: 10px; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius); cursor: pointer; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
                            <input type="radio" name="payment_method" value="COD" checked>
                            <div>
                                <div style="font-weight: 600;">Thanh toán khi nhận hàng (COD)</div>
                                <div style="font-size: 13px; color: var(--text-light);">Bạn sẽ thanh toán bằng tiền mặt khi shipper giao hàng tới.</div>
                            </div>
                        </label>
                        <label style="display: flex; align-items: center; gap: 10px; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius); cursor: pointer; transition: 0.3s; opacity: 0.6; pointer-events: none;">
                            <input type="radio" name="payment_method" value="BANK">
                            <div>
                                <div style="font-weight: 600;">Chuyển khoản ngân hàng (Sắp ra mắt)</div>
                                <div style="font-size: 13px; color: var(--text-light);">Thanh toán qua mã QR ngân hàng hoặc Internet Banking.</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div style="flex: 1;">
                <div style="background: white; padding: 30px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow); position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 25px; font-weight: 800; color: var(--secondary);">ĐƠN HÀNG CỦA BẠN</h3>
                    
                    <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                        @php $total = 0; @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px;">
                                <div style="flex: 1;">
                                    <span style="font-weight: 600;">{{ $details['name'] }}</span> x {{ $details['quantity'] }}
                                </div>
                                <div style="font-weight: 600;">{{ number_format($details['price'] * $details['quantity']) }} đ</div>
                            </div>
                        @endforeach
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 20px; margin-bottom: 20px;">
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

                        @php
                            $shippingFee = ($final_total >= 500000) ? 0 : 30000;
                            $final_total += $shippingFee;
                        @endphp

                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span>Phí vận chuyển:</span>
                            <span style="font-weight: 600;">{{ $shippingFee == 0 ? 'Miễn phí' : number_format($shippingFee) . ' đ' }}</span>
                        </div>
                        @if($shippingFee > 0)
                            <div style="font-size: 12px; color: var(--text-light); margin-top: -10px; margin-bottom: 15px; text-align: right;">
                                (Miễn phí ship cho đơn từ 500.000 đ)
                            </div>
                        @endif

                        @auth
                        <div style="border-top: 1px dashed var(--border); padding-top: 15px; margin-top: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="font-size: 14px; font-weight: 600;"><i class="fa fa-star" style="color: #f59e0b;"></i> Dùng điểm tích lũy</span>
                                <span style="font-size: 12px; color: var(--text-light);">Bạn có: <strong>{{ number_format(Auth::user()->loyalty_points) }}</strong> điểm</span>
                            </div>
                            <div style="display: flex; gap: 10px;">
                                <input type="number" name="use_points" id="use_points" min="0" max="{{ Auth::user()->loyalty_points }}" placeholder="Nhập số điểm" style="flex: 1; padding: 8px; border: 1px solid var(--border); border-radius: 5px; outline: none; font-size: 13px;">
                                <div style="font-size: 11px; color: var(--text-light); align-self: center;">1 điểm = 10 đ</div>
                            </div>
                            <div id="points-preview" style="font-size: 12px; color: #166534; margin-top: 5px; display: none;">
                                Tiết kiệm được: <span id="points-discount-val">0</span> đ
                            </div>
                        </div>
                        @endauth
                    </div>
                    
                    <div style="border-top: 1px solid var(--border); margin: 20px 0; padding-top: 20px; display: flex; justify-content: space-between;">
                        <span style="font-weight: 800; font-size: 18px;">TỔNG CỘNG:</span>
                        <span id="final-total-display" style="font-weight: 800; font-size: 22px; color: var(--primary);" data-base="{{ $final_total }}">{{ number_format($final_total) }} đ</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; text-align: center; padding: 15px; font-size: 16px;">XÁC NHẬN ĐẶT HÀNG</button>
                    
                    <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 8px; font-size: 12px; color: var(--text-light); line-height: 1.5;">
                        <i class="fa fa-info-circle"></i> Bằng cách đặt hàng, bạn đồng ý với các điều khoản dịch vụ và chính sách bảo mật của TYS Bike.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const usePointsInput = document.getElementById('use_points');
        const pointsPreview = document.getElementById('points-preview');
        const pointsDiscountVal = document.getElementById('points-discount-val');
        
        if (usePointsInput) {
            const totalDisplay = document.getElementById('final-total-display');
            const baseTotal = parseInt(totalDisplay.getAttribute('data-base'));

            usePointsInput.addEventListener('input', function() {
                let points = parseInt(this.value) || 0;
                const maxPoints = parseInt(this.getAttribute('max'));
                
                if (points > maxPoints) {
                    points = maxPoints;
                    this.value = maxPoints;
                }

                if (points > 0) {
                    pointsPreview.style.display = 'block';
                    const discount = points * 10;
                    pointsDiscountVal.textContent = discount.toLocaleString();
                    
                    const newTotal = Math.max(baseTotal - discount, baseTotal * 0.5);
                    totalDisplay.textContent = newTotal.toLocaleString() + ' đ';
                } else {
                    pointsPreview.style.display = 'none';
                    totalDisplay.textContent = baseTotal.toLocaleString() + ' đ';
                }
            });
        }
    });
</script>
@endsection
