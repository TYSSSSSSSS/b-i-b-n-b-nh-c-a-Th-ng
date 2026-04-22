@extends('admin.layouts.admin')

@section('page_title', 'Quản lý Slideshow')

@section('content')
<div style="margin-bottom: 25px; display: flex; justify-content: flex-end;">
    <a href="{{ route('admin.slides.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm slide mới</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tiêu đề</th>
                <th>Link</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($slides as $slide)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <img src="{{ \Illuminate\Support\Str::startsWith($slide->image, 'http') ? $slide->image : asset($slide->image) }}" alt="" style="width: 150px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid var(--border);">
                </td>
                <td style="font-weight: 600;">{{ $slide->title }}</td>
                <td><a href="{{ $slide->link }}" target="_blank" style="color: var(--primary);">{{ $slide->link }}</a></td>
                <td>
                    <span class="status-badge {{ $slide->status ? 'status-delivered' : 'status-cancelled' }}">
                        {{ $slide->status ? 'Hiển thị' : 'Ẩn' }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('admin.slides.edit', $slide->id) }}" class="btn" style="background: #e0f2fe; color: #0369a1;"><i class="fa fa-edit"></i></a>
                        <form id="delete-form-slide-{{ $slide->id }}" action="{{ route('admin.slides.destroy', $slide->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn" style="background: #fee2e2; color: #991b1b; padding: 10px 15px;" onclick="confirmDelete('slide-{{ $slide->id }}')">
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
