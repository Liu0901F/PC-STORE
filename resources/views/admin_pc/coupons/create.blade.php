@extends('admin_pc.layouts.app')

@section('title', 'Thêm mã giảm giá')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 class="page-title" style="margin-bottom: 0;">Thêm mã giảm giá mới</h1>
        <a href="{{ route('pc_admin.settings.coupons.index') }}" class="btn" style="background: rgba(255,255,255,0.1); color: #fff;">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    @if($errors->any())
    <div style="background: rgba(244, 63, 94, 0.1); border-left: 4px solid var(--danger); color: #fff; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        <ul style="margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="glass-card" style="max-width: 800px;">
        <form action="{{ route('pc_admin.settings.coupons.store') }}" method="POST">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Mã giảm giá (Code) *</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="VD: TET2024, GIAM50K..."
                        style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none; text-transform: uppercase;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Loại giảm giá *</label>
                    <select name="type" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none;">
                        <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Giảm theo số tiền (VNĐ)</option>
                        <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Giá trị giảm *</label>
                    <input type="number" name="value" value="{{ old('value') }}" required placeholder="VD: 50000 hoặc 10"
                        style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Giá trị đơn hàng tối thiểu</label>
                    <input type="number" name="min_order_value" value="{{ old('min_order_value', 0) }}"
                        style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Hạn sử dụng</label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                        style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-muted);">Trạng thái *</label>
                    <select name="status" style="width: 100%; padding: 12px; background: rgba(15, 23, 42, 0.5); color: #fff; border: 1px solid var(--border-color); border-radius: 6px; outline:none;">
                        <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Khóa</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">
                <i class="fa-solid fa-save"></i> LƯU MÃ GIẢM GIÁ
            </button>
        </form>
    </div>
@endsection
