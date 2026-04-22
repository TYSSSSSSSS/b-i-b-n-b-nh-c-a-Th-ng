@extends('admin.layouts.admin')

@section('page_title', 'Thêm Người Dùng Mới')

@section('content')
<div style="background: white; padding: 30px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow); max-width: 800px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: var(--secondary);">Thông tin người dùng mới</h2>
        <a href="{{ route('admin.users.index') }}" class="btn" style="background: #e2e8f0; color: #475569;">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
            </div>
            
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
            </div>
        </div>

        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
            </div>
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Vai trò *</label>
                <div style="display: flex; gap: 20px; padding-top: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="is_admin" value="0" checked>
                        <span>Khách hàng</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="radio" name="is_admin" value="1">
                        <span style="color: var(--primary); font-weight: 600;">Quản trị viên</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ</label>
            <input type="text" name="address" value="{{ old('address') }}" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mật khẩu *</label>
            <input type="password" name="password" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
            <small style="color: var(--text-light); margin-top: 5px; display: block;">Mật khẩu tối thiểu 6 ký tự.</small>
        </div>

        <div style="text-align: right;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;"><i class="fa fa-save"></i> THÊM TÀI KHOẢN</button>
        </div>
    </form>
</div>
@endsection
