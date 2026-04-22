@extends('admin.layouts.admin')

@section('page_title', 'Quản lý mã giảm giá')

@section('content')
<div style="margin-bottom: 25px; display: flex; justify-content: flex-end;">
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tạo mã mới</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Mã</th>
                <th>Loại</th>
                <th>Giá trị</th>
                <th>Ngày hết hạn</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coupons as $coupon)
            <tr>
                <td style="font-weight: 700; color: var(--secondary);">{{ $coupon->code }}</td>
                <td>{{ $coupon->type == 'percent' ? 'Phần trăm (%)' : 'Cố định (đ)' }}</td>
                <td style="font-weight: 600;">
                    {{ number_format($coupon->value) }}{{ $coupon->type == 'percent' ? '%' : ' đ' }}
                </td>
                <td>{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('d/m/Y') }}</td>
                <td>
                    @if(\Carbon\Carbon::parse($coupon->expiry_date)->isPast())
                        <span class="status-badge status-cancelled">Hết hạn</span>
                    @else
                        <span class="status-badge status-delivered">Còn hạn</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1;"><i class="fa fa-edit"></i></a>
                        <form id="delete-form-coupon-{{ $coupon->id }}" action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 10px 15px;" onclick="confirmDelete('coupon-{{ $coupon->id }}')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
