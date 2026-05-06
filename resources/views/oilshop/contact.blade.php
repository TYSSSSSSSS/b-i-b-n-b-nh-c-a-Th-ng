@extends('layouts.oilshop')

@section('title', 'Liên hệ - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px;">
    <div style="display: flex; gap: 50px;">
        <div style="flex: 1;">
            <h2 style="font-weight: 800; font-size: 2.5rem; color: var(--secondary); margin-bottom: 20px;">Gửi thông tin <span>liên hệ</span></h2>
            <p style="color: var(--text-light); margin-bottom: 40px; line-height: 1.8;">
                Bạn có thắc mắc về sản phẩm hoặc cần tư vấn kỹ thuật? Hãy gửi thông tin cho chúng tôi, đội ngũ kỹ thuật của TYS Bike sẽ phản hồi bạn sớm nhất có thể.
            </p>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <i class="fa fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Địa chỉ</div>
                        <div style="color: var(--text-light);">99 tô hiến thành,ngủ hành sơn,Đà Nẵng</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <i class="fa fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Điện thoại</div>
                        <div style="color: var(--text-light);">0366103971</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Email</div>
                        <div style="color: var(--text-light);">Ty24092006@gmail.com</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="flex: 1;">
            <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <form action="{{ route('contact.post') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                        <input type="text" name="name" value="{{ Auth::check() ? Auth::user()->name : old('name') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Nhập tên của bạn" required>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                        <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : old('email') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Nhập địa chỉ email" required>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nội dung tin nhắn *</label>
                        <textarea name="message" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 150px;" placeholder="Nhập nội dung bạn cần hỗ trợ..." required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 16px;">GỬI LIÊN HỆ</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
