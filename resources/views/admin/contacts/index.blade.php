@extends('admin.layouts.admin')

@section('page_title', 'Quản lý liên hệ')

@section('content')
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Ngày gửi</th>
                <th>Khách hàng</th>
                <th>Email</th>
                <th>Nội dung</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                <td style="font-weight: 600;">{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    {{ $contact->message }}
                </td>
                <td>
                    <span class="status-badge {{ $contact->status == 'đã liên hệ' ? 'status-delivered' : 'status-new' }}">
                        {{ $contact->status }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1;"><i class="fa fa-reply"></i></a>
                        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa liên hệ này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: #fee2e2; color: #991b1b;"><i class="fa fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
