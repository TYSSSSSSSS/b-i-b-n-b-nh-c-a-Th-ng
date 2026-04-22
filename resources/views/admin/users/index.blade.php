@extends('admin.layouts.admin')

@section('page_title', 'Quản lý tài khoản')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0; color: var(--secondary);">Danh sách tài khoản</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm người dùng mới</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên người dùng</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td style="font-weight: 600;">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone ?: '---' }}</td>
                <td>
                    <span class="status-badge {{ $u->is_admin ? 'status-delivered' : 'status-shipping' }}">
                        {{ $u->is_admin ? 'Quản trị viên' : 'Khách hàng' }}
                    </span>
                </td>
                <td>{{ $u->created_at->format('d/m/Y') }}</td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1;"><i class="fa fa-edit"></i></a>
                        <form id="delete-form-user-{{ $u->id }}" action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 10px 15px;" onclick="confirmDelete('user-{{ $u->id }}')">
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
