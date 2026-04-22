@extends('admin_pc.layouts.app')

@section('title', 'Thêm Sản Phẩm Mới')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.products.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Thêm Sản Phẩm Mới</h1>

    <div class="glass-card">
        <form action="{{ route('pc_admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Main Info -->
                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Tên sản phẩm *</label>
                        <input type="text" name="name" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;" placeholder="Ví dụ: Laptop Dell XPS 13...">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Mô tả ngắn</label>
                        <textarea name="description" rows="3" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-family: inherit;"></textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Nội dung chi tiết (HTML)</label>
                        <textarea name="content" rows="10" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-family: inherit;" placeholder="Nhập chi tiết thông số kỹ thuật..."></textarea>
                    </div>
                </div>

                <!-- Side Info -->
                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Danh mục *</label>
                        <select name="category_id" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Giá bán (Gốc) *</label>
                        <input type="number" name="price" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Giá khuyến mãi (Tùy chọn)</label>
                        <input type="number" name="promo_price" value="0" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Ảnh đại diện sản phẩm *</label>
                        <input type="file" name="image" style="width: 100%; color: var(--text-muted); font-size: 13px; margin-bottom: 10px;">
                        <input type="text" name="image_url" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="Hoặc dán Link ảnh tại đây...">
                    </div>

                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.03); border: 1px dashed var(--border-color); border-radius: 8px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--primary-color);">Thư viện ảnh phụ (Gallery)</label>
                        <input type="file" name="images[]" multiple style="width: 100%; color: var(--text-muted); font-size: 13px; margin-bottom: 10px;">
                        <textarea name="images_url" rows="3" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none; font-family: inherit; font-size: 12px;" placeholder="Hoặc dán danh sách Link ảnh (mỗi link một dòng)..."></textarea>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="status" value="1" checked> <span>Hiển thị</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="hot" value="1"> <span>HOT</span>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" style="width: 100%; padding: 18px; background: var(--primary-color); color: #fff; border:none; border-radius: 8px; font-weight: 700; cursor:pointer; margin-top: 30px; font-size: 16px;">
                LƯU SẢN PHẨM PHONG VŨ
            </button>
        </form>
    </div>
@endsection
