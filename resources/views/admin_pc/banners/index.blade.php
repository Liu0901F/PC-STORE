@extends('admin_pc.layouts.app')

@section('title', 'Quản Lý Ảnh Bìa (Banners)')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 class="page-title" style="margin-bottom: 0;">Ảnh Bìa (Banners)</h1>
        <a href="{{ route('pc_admin.banners.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Thêm banner mới
        </a>
    </div>

    @if(session('success'))
        <div style="padding: 15px; background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); color: var(--success); margin-bottom: 24px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-card">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-muted); font-size: 13px; text-transform: uppercase;">
                    <th style="padding: 16px; font-weight: 600;">Hình ảnh</th>
                    <th style="padding: 16px; font-weight: 600;">Tiêu đề</th>
                    <th style="padding: 16px; font-weight: 600;">Vị trí</th>
                    <th style="padding: 16px; font-weight: 600;">Trạng thái</th>
                    <th style="padding: 16px; font-weight: 600; text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($banners as $banner)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                    <td style="padding: 16px;">
                        @php $bImg = Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : asset('images/banners/'.$banner->image); @endphp
                        <img src="{{ $bImg }}" style="height: 60px; max-width: 150px; border-radius: 4px; object-fit: contain; background: #fff;">
                    </td>
                    <td style="padding: 16px; font-weight: 500;">
                        {{ $banner->title ?? '(Không có tiêu đề)' }}
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px; font-weight: normal;"><i class="fa-solid fa-link"></i> {{ $banner->link ?? '#' }}</div>
                    </td>
                    <td style="padding: 16px;">
                        @if($banner->position == 'main_slider') <span class="badge badge-success">Slider Chính</span>
                        @elseif($banner->position == 'mini_banner') <span class="badge badge-new">Banner Nhỏ Dưới</span>
                        @else <span class="badge badge-warning">Banner Phải</span>
                        @endif
                    </td>
                    <td style="padding: 16px;">
                        @if($banner->status == 1)
                            <span class="badge badge-success"><i class="fa-solid fa-check"></i> Hiển thị</span>
                        @else
                            <span class="badge badge-danger"><i class="fa-solid fa-eye-slash"></i> Đã ẩn</span>
                        @endif
                    </td>
                    <td style="padding: 16px; text-align: right;">
                        <a href="{{ route('pc_admin.banners.edit', $banner->id) }}" class="btn" style="background: rgba(56, 189, 248, 0.1); color: var(--primary-color); padding: 8px 12px; margin-right: 5px;">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('pc_admin.banners.destroy', $banner->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa banner này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(244, 63, 94, 0.1); color: var(--danger); padding: 8px 12px;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                
                @if($banners->isEmpty())
                <tr>
                    <td colspan="5" style="padding: 30px; text-align: center; color: var(--text-muted);">Không có banner nào.</td>
                </tr>
                @endif
            </tbody>
        </table>

        @if($banners->hasPages())
        <div style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 20px;">
            @include('pc_store.components.pagination', ['paginator' => $banners])
        </div>
        @endif
    </div>
@endsection
