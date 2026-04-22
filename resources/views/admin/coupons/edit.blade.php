@extends('admin.layouts.admin')

@section('page_title', 'Chỉnh sửa mã giảm giá: ' . $coupon->code)

@section('content')
<div class="table-container" style="max-width: 800px;">
    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mã giảm giá *</label>
            <input type="text" name="code" value="{{ $coupon->code }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
        </div>

        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Loại giảm giá *</label>
                <select name="type" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
                    <option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Số tiền cố định (đ)</option>
                    <option value="percent" {{ $coupon->type == 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Giá trị *</label>
                <input type="number" name="value" value="{{ $coupon->value }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
            </div>
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Ngày hết hạn *</label>
            <input type="date" name="expiry_date" value="{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('Y-m-d') }}" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none;" required>
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">CẬP NHẬT MÃ</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn" style="background: #64748b; color: white; padding: 12px 30px;">HỦY BỎ</a>
        </div>
    </form>
</div>
@endsection
