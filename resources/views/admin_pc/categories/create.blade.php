@extends('admin_pc.layouts.app')

@section('title', 'Thêm Danh Mục')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.categories.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Thêm Danh Mục Mới</h1>

    <div class="glass-card" style="max-width: 600px;">
        <form action="{{ route('pc_admin.categories.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Tên danh mục *</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;" placeholder="Ví dụ: Laptop Gaming, Chuột máy tính...">
                @error('name') <span style="color:#ef4444; font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Trạng thái</label>
                <select name="status" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
                    <option value="1">Hiển thị</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>

            <button type="submit" style="width: 100%; padding: 15px; background: var(--primary-color); color: #fff; border:none; border-radius: 8px; font-weight: 700; cursor:pointer;">
                LƯU DANH MỤC
            </button>
        </form>
    </div>
@endsection
