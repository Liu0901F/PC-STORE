@extends('admin_pc.layouts.app')

@section('title', 'Quản lý Sản Phẩm')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="page-title" style="margin-bottom: 0;">Danh Sách Sản Phẩm</h1>
        <a href="{{ route('pc_admin.products.create') }}" class="btn" style="background: var(--primary-color); color: #fff;">
            <i class="fa-solid fa-plus"></i> Thêm Sản Phẩm Mới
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
                    <th style="padding: 12px 16px; width: 100px;">Hình ảnh</th>
                    <th style="padding: 12px 16px;">Tên Sản Phẩm</th>
                    <th style="padding: 12px 16px;">Danh Mục</th>
                    <th style="padding: 12px 16px;">Giá (VNĐ)</th>
                    <th style="padding: 12px 16px;">Trạng Thái</th>
                    <th style="padding: 12px 16px; text-align: right;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $pd)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                    <td style="padding: 16px;">
                        @if($pd->image)
                            @php $pImg = Str::startsWith($pd->image, ['http://', 'https://']) ? $pd->image : asset('images/'.$pd->image); @endphp
                            <img src="{{ $pImg }}" alt="" style="width: 60px; height: 60px; border-radius: 4px; object-fit: cover; background: #fff;">
                        @else
                            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.05); border-radius: 4px; display:flex; align-items:center; justify-content:center; color: var(--text-muted);"><i class="fa-solid fa-image"></i></div>
                        @endif
                    </td>
                    <td style="padding: 16px;">
                        <div style="font-weight: 600; max-width: 250px;">{{ $pd->name }}</div>
                        @if($pd->hot) <span style="font-size: 10px; background: #ef4444; color: #fff; padding: 2px 5px; border-radius: 3px;">HOT</span> @endif
                    </td>
                    <td style="padding: 16px; color: var(--text-muted);">
                        {{ $pd->category->name }}
                    </td>
                    <td style="padding: 16px;">
                        @if($pd->promo_price > 0)
                            <div style="color: var(--success); font-weight: 700;">{{ number_format($pd->promo_price, 0, ',', '.') }}</div>
                            <div style="text-decoration: line-through; font-size: 11px; color: var(--text-muted);">{{ number_format($pd->price, 0, ',', '.') }}</div>
                        @else
                            <div style="font-weight: 600;">{{ number_format($pd->price, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td style="padding: 16px;">
                        @if($pd->status == 1)
                            <span class="badge badge-success">Đang bán</span>
                        @else
                            <span class="badge badge-warning">Tạm ngưng</span>
                        @endif
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <a href="{{ route('pc_admin.products.edit', $pd->id) }}" class="btn" style="background: rgba(56, 189, 248, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('pc_admin.products.destroy', $pd->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;" onclick="return confirm('Xóa sản phẩm này?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $products->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
