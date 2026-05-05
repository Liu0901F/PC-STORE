@extends('admin_pc.layouts.app')

@section('title', 'Sửa Ảnh Bìa (Banner)')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.banners.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Sửa Banner: {{ $banner->title ?? 'Không có tiêu đề' }}</h1>

    <div class="glass-card" style="max-width: 800px;">
        <form action="{{ route('pc_admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Tiêu đề (Tùy chọn)</label>
                <input type="text" name="title" value="{{ $banner->title }}" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Hình ảnh hiện tại</label>
                <div style="margin-bottom: 15px; padding: 10px; background: rgba(255,255,255,0.02); border-radius: 8px; border: 1px solid var(--border-color); text-align: center;">
                    @php $bImg = Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : asset('images/banners/'.$banner->image); @endphp
                    <img src="{{ $bImg }}" style="max-width: 100%; max-height: 200px; border-radius: 4px; object-fit: contain; background: #fff;">
                </div>

                <div style="padding: 15px; background: rgba(255,255,255,0.03); border: 1px dashed var(--border-color); border-radius: 8px;">
                    <label style="display: block; font-weight: bold; color: var(--primary-color); margin-bottom: 10px;">Đổi ảnh khác (Bỏ trống nếu giữ nguyên)</label>
                    <div style="margin-bottom: 15px;">
                        <span style="font-size: 13px; color: var(--text-muted);">Cách 1: Tải ảnh từ máy tính</span><br>
                        <input type="file" name="image_file" accept="image/*" style="width: 100%; color: var(--text-main); font-size: 14px; margin-top: 5px;">
                    </div>
                    <div style="text-align: center; color: var(--text-muted); font-size: 12px; margin-bottom: 15px;">--- HOẶC ---</div>
                    <div>
                        <span style="font-size: 13px; color: var(--text-muted);">Cách 2: Dán Link ảnh (URL) từ bên ngoài</span><br>
                        <input type="text" name="image_url" value="{{ Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : '' }}" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none; margin-top: 5px;">
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Đường dẫn khi click (Tùy chọn)</label>
                <input type="text" name="link" value="{{ $banner->link }}" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 10px; font-weight: 500;">Vị trí hiển thị *</label>
                <select name="position" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
                    <option value="main_slider" {{ $banner->position == 'main_slider' ? 'selected' : '' }}>Slider chính (To nhất)</option>
                    <option value="mini_banner" {{ $banner->position == 'mini_banner' ? 'selected' : '' }}>Banner nhỏ ở dưới slider</option>
                    <option value="right_banner" {{ $banner->position == 'right_banner' ? 'selected' : '' }}>Banner vuông nằm bên phải</option>
                    <option value="side_left" {{ $banner->position == 'side_left' ? 'selected' : '' }}>Quảng cáo bên trái (Trôi dọc)</option>
                    <option value="side_right" {{ $banner->position == 'side_right' ? 'selected' : '' }}>Quảng cáo bên phải (Trôi dọc)</option>
                </select>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="status" value="1" {{ $banner->status == 1 ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary-color);">
                    <span style="font-weight: 500;">Cho phép hiển thị</span>
                </label>
            </div>

            <button type="submit" style="width: 100%; padding: 16px; background: linear-gradient(to right, var(--primary-color), var(--accent-color)); color: white; border:none; border-radius: 8px; font-weight: 700; cursor:pointer; font-size: 16px; box-shadow: 0 4px 14px rgba(56, 189, 248, 0.3);">
                <i class="fa-solid fa-save"></i> CẬP NHẬT BANNER
            </button>
        </form>
    </div>
@endsection
