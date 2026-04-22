@extends('admin_pc.layouts.app')

@section('title', 'Quản lý Danh Mục')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="page-title" style="margin-bottom: 0;">Danh Sách Danh Mục</h1>
        <a href="{{ route('pc_admin.categories.create') }}" class="btn" style="background: var(--primary-color); color: #fff;">
            <i class="fa-solid fa-plus"></i> Thêm Danh Mục Mới
        </a>
    </div>

    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    <div class="glass-card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); text-align: left; color: var(--text-muted);">
                    <th style="padding: 12px 16px; width: 80px;">STT</th>
                    <th style="padding: 12px 16px;">Tên Danh Mục</th>
                    <th style="padding: 12px 16px;">Đường Dẫn (Slug)</th>
                    <th style="padding: 12px 16px;">Trạng Thái</th>
                    <th style="padding: 12px 16px; text-align: right;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $index => $cat)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                    <td style="padding: 16px; color: var(--text-muted);">{{ $index + 1 }}</td>
                    <td style="padding: 16px; font-weight: 600;">{{ $cat->name }}</td>
                    <td style="padding: 16px; color: var(--text-muted); font-size: 13px;">{{ $cat->slug }}</td>
                    <td style="padding: 16px;">
                        @if($cat->status == 1)
                            <span class="badge badge-success">Hiển thị</span>
                        @else
                            <span class="badge badge-warning">Ẩn</span>
                        @endif
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <a href="{{ route('pc_admin.categories.edit', $cat->id) }}" class="btn" style="background: rgba(56, 189, 248, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-pen-to-square"></i> Sửa
                        </a>
                        <form action="{{ route('pc_admin.categories.destroy', $cat->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                <i class="fa-solid fa-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
