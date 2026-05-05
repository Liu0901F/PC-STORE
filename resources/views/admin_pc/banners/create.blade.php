@extends('admin_pc.layouts.app')

@section('title', 'Thêm Banner Mới')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.banners.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Thêm Banner / Ảnh bìa Mới</h1>

    <div class="glass-card" style="max-width: 800px;">
        <form action="{{ route('pc_admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Tiêu đề (Tùy chọn)</label>
                <input type="text" name="title" placeholder="Ví dụ: Linh Kiện Gaming..." style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Hình ảnh *</label>
                <div style="padding: 15px; background: rgba(255,255,255,0.03); border: 1px dashed var(--border-color); border-radius: 8px;">
                    <div style="margin-bottom: 15px;">
                        <span style="font-size: 13px; color: var(--text-muted);">Cách 1: Tải ảnh từ máy tính</span><br>
                        <input type="file" name="image_file" accept="image/*" style="width: 100%; color: var(--text-main); font-size: 14px; margin-top: 5px;">
                    </div>
                    <div style="text-align: center; color: var(--text-muted); font-size: 12px; margin-bottom: 15px;">--- HOẶC ---</div>
                    <div>
                        <span style="font-size: 13px; color: var(--text-muted);">Cách 2: Dán Link ảnh (URL) từ bên ngoài (Google, Imgur...)</span><br>
                        <input type="text" name="image_url" placeholder="https://..." style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none; margin-top: 5px;">
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Đường dẫn khi click (Tùy chọn)</label>
                <input type="text" name="link" placeholder="Ví dụ: /tim-kiem?q=vga" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Vị trí hiển thị *</label>
                <select name="position" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
                    <option value="main_slider">Slider chính (To nhất)</option>
                    <option value="mini_banner">Banner nhỏ ở dưới slider</option>
                    <option value="right_banner">Banner vuông nằm bên phải</option>
                    <option value="side_left">Quảng cáo bên trái (Trôi dọc)</option>
                    <option value="side_right">Quảng cáo bên phải (Trôi dọc)</option>
                </select>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="status" value="1" checked style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                    <span style="font-weight: 500;">Cho phép hiển thị ngay</span>
                </label>
            </div>

            <button type="submit" style="width: 100%; padding: 16px; background: linear-gradient(to right, var(--primary-color), var(--accent-color)); color: white; border:none; border-radius: 8px; font-weight: 700; cursor:pointer; font-size: 16px; box-shadow: 0 4px 14px rgba(56, 189, 248, 0.3);">
                <i class="fa-solid fa-save"></i> LƯU BANNER
            </button>
        </form>
    </div>
@endsection
