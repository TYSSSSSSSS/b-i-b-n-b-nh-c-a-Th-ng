@extends('layouts.oilshop')

@section('title', 'Đăng ký - TYS Bike')

@section('content')
<div class="container" style="max-width: 500px; margin: 60px auto;">
    <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
        <h2 style="text-align: center; margin-bottom: 30px; font-weight: 800; color: var(--secondary);">ĐĂNG KÝ TÀI KHOẢN</h2>
        
        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên</label>
                <input type="text" name="name" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập họ và tên" value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                <input type="email" name="email" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập email của bạn" value="{{ old('email') }}" required>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mật khẩu</label>
                <input type="password" name="password" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Tối thiểu 8 ký tự" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" style="width: 100%; padding: 12px; border-radius: var(--radius); border: 1px solid var(--border); outline: none;" placeholder="Nhập lại mật khẩu" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 16px;">ĐĂNG KÝ</button>
        </form>
        
        <div style="text-align: center; margin-top: 20px; font-size: 14px; color: var(--text-light);">
            Đã có tài khoản? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600;">Đăng nhập</a>
        </div>
    </div>
</div>
@endsection
