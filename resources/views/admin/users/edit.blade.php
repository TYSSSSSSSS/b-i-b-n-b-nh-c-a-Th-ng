@extends('admin.layouts.admin')

@section('page_title', 'Chỉnh sửa tài khoản: ' . $user->name)

@section('content')
<div class="table-container" style="max-width: 800px;">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="display: flex; gap: 30px;">
            <div style="flex: 1;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên *</label>
                    <input type="text" name="name" value="{{ $user->name }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ Email *</label>
                    <input type="email" name="email" value="{{ $user->email }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ $user->phone }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
                </div>
            </div>

            <div style="flex: 1;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ</label>
                    <input type="text" name="address" value="{{ $user->address }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="password" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" placeholder="********">
                </div>

                <div style="margin-bottom: 30px; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid var(--border);">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}> Cấp quyền Quản trị viên (Admin)
                    </label>
                    <p style="margin-top: 10px; font-size: 11px; color: #ef4444;"><i class="fa fa-exclamation-triangle"></i> Cảnh báo: Quyền Admin cho phép truy cập toàn bộ hệ thống quản trị.</p>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 15px; border-top: 1px solid var(--border); padding-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">LƯU THAY ĐỔI</button>
            <a href="{{ route('admin.users.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>
@endsection
