@extends('layouts.oilshop')

@section('title', 'Tài khoản của tôi - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px; margin-bottom: 80px;">
    <div style="display: flex; gap: 40px;">
        <!-- Sidebar -->
        <div style="flex: 1;">
            @include('oilshop.partials.profile_sidebar')
        </div>

        <!-- Main Content -->
        <div style="flex: 2.5;">
            <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
                <h2 style="font-weight: 800; color: var(--secondary); margin-bottom: 30px;">HỒ SƠ CÁ NHÂN</h2>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                            <input type="text" name="name" value="{{ $user->name }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ Email (Không thể thay đổi)</label>
                        <input type="email" value="{{ $user->email }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; background: #f8fafc; color: var(--text-light);" disabled>
                    </div>

                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ giao hàng</label>
                        <input type="text" name="address" value="{{ $user->address }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="Số nhà, tên đường, quận/huyện...">
                    </div>

                    <h3 style="margin-top: 40px; margin-bottom: 20px; font-weight: 800; color: var(--secondary); border-top: 1px solid var(--border); padding-top: 30px;">ĐỔI MẬT KHẨU</h3>
                    
                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mật khẩu mới</label>
                            <input type="password" name="password" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="********">
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Xác nhận mật khẩu mới</label>
                            <input type="password" name="password_confirmation" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="********">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top: 40px; padding: 12px 30px;">LƯU THAY ĐỔI</button>
                </form>

                <div style="margin-top: 50px; padding-top: 30px; border-top: 2px dashed #fee2e2;">
                    <h3 style="color: #991b1b; font-weight: 800; margin-bottom: 10px;">KHU VỰC NGUY HIỂM</h3>
                    <p style="color: var(--text-light); font-size: 14px; margin-bottom: 20px;">Một khi bạn xóa tài khoản, toàn bộ dữ liệu đơn hàng và thông tin cá nhân của bạn sẽ bị xóa vĩnh viễn và không thể khôi phục.</p>
                    
                    <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 12px 25px; border: 1px solid #fecaca;" onclick="confirmDeleteAccount()">
                        <i class="fa fa-trash"></i> XÓA TÀI KHOẢN CỦA TÔI
                    </button>

                    <form id="delete-account-form" action="{{ route('profile.destroy') }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDeleteAccount() {
        if (confirm('BẠN CÓ CHẮC CHẮN MUỐN XÓA TÀI KHOẢN? \nHành động này không thể hoàn tác và toàn bộ dữ liệu của bạn sẽ bị mất.')) {
            document.getElementById('delete-account-form').submit();
        }
    }
</script>
@endsection
