@extends('admin_pc.layouts.app')

@section('title', 'Sửa Sản Phẩm')

@section('content')
    <div style="margin-bottom: 24px;">
        <a href="{{ route('pc_admin.products.index') }}" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách</a>
    </div>

    <h1 class="page-title">Sửa Sản Phẩm: {{ $product->name }}</h1>

    <div class="glass-card">
        <form action="{{ route('pc_admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Main Info -->
                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Tên sản phẩm *</label>
                        <input type="text" name="name" value="{{ $product->name }}" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Mô tả ngắn</label>
                        <textarea name="description" rows="3" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-family: inherit;">{{ $product->description }}</textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Nội dung chi tiết (HTML)</label>
                        <textarea name="content" rows="10" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px; outline:none; font-family: inherit;">{{ $product->content }}</textarea>
                    </div>

                    <!-- Thư viện ảnh hiện tại -->
                    <div style="margin-top: 30px;">
                        <label style="display: block; margin-bottom: 15px; font-weight: 700;">Thư viện ảnh hiện tại</label>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px;">
                            @foreach($product->images as $img)
                            <div style="position: relative; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color);">
                                @php $gImg = Str::startsWith($img->image, ['http://', 'https://']) ? $img->image : asset('images/gallery/'.$img->image); @endphp
                                <img src="{{ $gImg }}" style="width: 100%; height: 100px; object-fit: cover; background: #fff;">
                                <a href="{{ route('pc_admin.products.delete_image', $img->id) }}" style="position: absolute; top: 5px; right: 5px; width: 24px; height: 24px; background: rgba(239, 68, 68, 0.9); color: #fff; display: flex; align-items: center; justify-content: center; border-radius: 50%; text-decoration: none; font-size: 11px;" onclick="return confirm('Xóa ảnh này khỏi thư viện?')">
                                    <i class="fa-solid fa-times"></i>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Side Info -->
                <div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Danh mục *</label>
                        <select name="category_id" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Giá bán (Gốc) *</label>
                        <input type="number" name="price" value="{{ $product->price }}" required style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Giá khuyến mãi</label>
                        <input type="number" name="promo_price" value="{{ $product->promo_price }}" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 8px;">
                    </div>

                    <!-- Ảnh đại diện -->
                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.03); border-radius: 8px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 500;">Ảnh đại diện</label>
                        @if($product->image)
                            <div style="margin-bottom: 10px;">
                                @if(Str::startsWith($product->image, ['http://', 'https://']))
                                    <img src="{{ $product->image }}" style="width: 100px; border-radius: 4px;">
                                @else
                                    <img src="{{ asset('images/'.$product->image) }}" style="width: 100px; border-radius: 4px; background: #fff;">
                                @endif
                            </div>
                        @endif
                        <input type="file" name="image" style="width: 100%; color: var(--text-muted); font-size: 13px; margin-bottom: 10px;">
                        <input type="text" name="image_url" value="{{ Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : '' }}" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none;" placeholder="Hoặc dán Link ảnh mới...">
                    </div>

                    <!-- Thêm ảnh gallery mới -->
                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.03); border: 1px dashed var(--border-color); border-radius: 8px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 700; color: var(--primary-color);">Thêm ảnh thư viện mới</label>
                        <input type="file" name="images[]" multiple style="width: 100%; color: var(--text-muted); font-size: 13px; margin-bottom: 10px;">
                        <textarea name="images_url" rows="3" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 4px; outline:none; font-family: inherit; font-size: 12px;" placeholder="Hoặc dán link ảnh mới (mỗi link một dòng)..."></textarea>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="status" value="1" {{ $product->status == 1 ? 'checked' : '' }}> <span>Hiển thị</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="hot" value="1" {{ $product->hot == 1 ? 'checked' : '' }}> <span>HOT</span>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" style="width: 100%; padding: 18px; background: var(--primary-color); color: #fff; border:none; border-radius: 8px; font-weight: 700; cursor:pointer; margin-top: 30px; font-size: 16px;">
                CẬP NHẬT SẢN PHẨM
            </button>
        </form>
    </div>
@endsection
