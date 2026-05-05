@extends('pc_store.layouts.master')

@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <h1 style="font-size: 24px; font-weight: 700; color: var(--text-main); margin-bottom: 30px;">
        <i class="fa-solid fa-heart" style="color: var(--pv-red);"></i> Danh sách sản phẩm yêu thích
    </h1>

    @if(session('success'))
    <div style="background: #ecfdf5; color: #065f46; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #10b981;">
        {{ session('success') }}
    </div>
    @endif

    <div style="background: #fff; border-radius: 8px; box-shadow: var(--shadow-pv); overflow: hidden;">
        @if($wishlist->count() > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border-color);">
                    <th style="padding: 15px; text-align: left; font-size: 14px; color: var(--text-muted); font-weight: 600;">SẢN PHẨM</th>
                    <th style="padding: 15px; text-align: left; font-size: 14px; color: var(--text-muted); font-weight: 600;">GIÁ BÁN</th>
                    <th style="padding: 15px; text-align: center; font-size: 14px; color: var(--text-muted); font-weight: 600;">THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                @foreach($wishlist as $item)
                @php $pd = $item->product; @endphp
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 20px 15px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            @php $pImg = Str::startsWith($pd->image, ['http://', 'https://']) ? $pd->image : asset('images/'.$pd->image); @endphp
                            <img src="{{ $pImg }}" style="width: 70px; height: 70px; object-fit: contain; border: 1px solid #eee; border-radius: 4px;">
                            <div>
                                <a href="{{ route('product.detail', $pd->slug) }}" style="display: block; font-weight: 600; color: var(--text-main); font-size: 14px; margin-bottom: 5px; text-decoration: none;">{{ $pd->name }}</a>
                                <span style="font-size: 12px; color: #10b981;"><i class="fa-solid fa-check"></i> Còn hàng</span>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 20px 15px;">
                        <div style="font-weight: 700; color: var(--pv-red); font-size: 16px;">
                            @if($pd->promo_price > 0)
                                {{ number_format($pd->promo_price, 0, ',', '.') }} đ
                            @else
                                {{ number_format($pd->price, 0, ',', '.') }} đ
                            @endif
                        </div>
                        @if($pd->promo_price > 0)
                            <div style="text-decoration: line-through; color: var(--text-muted); font-size: 13px;">{{ number_format($pd->price, 0, ',', '.') }} đ</div>
                        @endif
                    </td>
                    <td style="padding: 20px 15px; text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 10px;">
                            <form action="{{ route('cart.add', $pd->id) }}" method="POST">
                                @csrf
                                <button type="submit" style="background: var(--pv-blue); color: #fff; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 500;">
                                    <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ
                                </button>
                            </form>
                            <a href="{{ route('wishlist.remove', $pd->id) }}" style="background: #f1f5f9; color: #ef4444; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 13px; text-decoration: none;" title="Xóa">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div style="padding: 60px 20px; text-align: center;">
            <img src="https://cdn-icons-png.flaticon.com/512/1077/1077035.png" style="width: 80px; opacity: 0.2; margin-bottom: 20px;">
            <p style="color: var(--text-muted); font-size: 16px;">Danh sách yêu thích của bạn đang trống.</p>
            <a href="{{ route('pc.all_products') }}" style="display: inline-block; margin-top: 20px; color: var(--pv-blue); font-weight: 600; text-decoration: none; border: 1px solid var(--pv-blue); padding: 10px 25px; border-radius: 4px;">Khám phá sản phẩm ngay</a>
        </div>
        @endif
    </div>
</div>
@endsection
