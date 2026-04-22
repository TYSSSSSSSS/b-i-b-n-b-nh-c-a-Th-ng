@extends('admin.layouts.admin')

@section('page_title', 'Chi tiết liên hệ từ ' . $contact->name)

@section('content')
<div style="display: flex; gap: 30px; align-items: flex-start;">
    <!-- Message Info -->
    <div style="flex: 1;">
        <div class="table-container">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Nội dung tin nhắn</h3>
            <div style="line-height: 1.8; color: var(--secondary);">
                <div style="font-size: 14px; color: var(--text-light); margin-bottom: 10px;">Ngày gửi: {{ $contact->created_at->format('d/m/Y H:i') }}</div>
                <div style="background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid var(--border);">
                    {{ $contact->message }}
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <strong>Thông tin người gửi:</strong>
                <ul style="margin-top: 10px; list-style: none; padding: 0;">
                    <li><i class="fa fa-user" style="width: 25px; color: var(--primary);"></i> {{ $contact->name }}</li>
                    <li><i class="fa fa-envelope" style="width: 25px; color: var(--primary);"></i> {{ $contact->email }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Reply Form -->
    <div style="flex: 1;">
        <div class="table-container">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Phản hồi khách hàng</h3>
            
            @if($contact->status == 'đã liên hệ')
                <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                    <i class="fa fa-check-circle"></i> Đã phản hồi vào lúc {{ $contact->updated_at->format('d/m/Y H:i') }}
                </div>
                <div style="margin-bottom: 20px;">
                    <strong>Nội dung đã phản hồi:</strong>
                    <p style="background: #f1f5f9; padding: 15px; border-radius: 8px; margin-top: 10px; font-style: italic;">
                        {{ $contact->reply }}
                    </p>
                </div>
            @endif

            <form action="{{ route('admin.contacts.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">{{ $contact->status == 'đã liên hệ' ? 'Cập nhật phản hồi' : 'Nhập nội dung phản hồi' }} *</label>
                    <textarea name="reply" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border); outline: none; height: 150px;" placeholder="Chào {{ $contact->name }}, ..." required>{{ $contact->reply }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">GỬI PHẢN HỒI</button>
            </form>
            <p style="font-size: 11px; color: var(--text-light); margin-top: 15px; text-align: center;">
                <i class="fa fa-info-circle"></i> Trạng thái sẽ tự động chuyển sang "Đã liên hệ".
            </p>
        </div>
    </div>
</div>
@endsection
