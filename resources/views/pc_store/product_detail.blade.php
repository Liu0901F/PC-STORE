@extends('pc_store.layouts.master')

@section('title', $product->name)

@section('content')
<div class="container" style="margin-top: 20px; margin-bottom: 60px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; color: var(--text-muted); font-size: 13px;">
        <a href="{{ route('home') }}">Trang chủ</a> 
        <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> 
        <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
        <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> 
        <span style="color: #333;">{{ $product->name }}</span>
    </div>

    <div style="background: #fff; border-radius: 8px; padding: 30px; box-shadow: var(--shadow-pv); display: grid; grid-template-columns: 450px 1fr; gap: 40px;">
        <!-- Ảnh sản phẩm -->
        <div>
            <div style="text-align: center; border: 1px solid #f0f0f0; border-radius: 8px; padding: 20px; margin-bottom: 15px;">
                @php $mainImg = Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('images/'.$product->image); @endphp
                <img id="main-product-image" src="{{ $mainImg }}" alt="{{ $product->name }}" style="max-width: 100%; height: 350px; object-fit: contain;">
            </div>
            <!-- Gallery images -->
            <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px;">
                <div style="width: 80px; height: 80px; border: 2px solid var(--pv-blue); border-radius: 4px; flex-shrink: 0; cursor: pointer; padding: 5px;" onclick="document.getElementById('main-product-image').src='{{ $mainImg }}'">
                    <img src="{{ $mainImg }}" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                @foreach($product->images as $img)
                @php $gImg = Str::startsWith($img->image, ['http://', 'https://']) ? $img->image : asset('images/gallery/'.$img->image); @endphp
                <div style="width: 80px; height: 80px; border: 1px solid #ddd; border-radius: 4px; flex-shrink: 0; cursor: pointer; padding: 5px;" onclick="document.getElementById('main-product-image').src='{{ $gImg }}'">
                    <img src="{{ $gImg }}" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                @endforeach
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div>
            <h1 style="font-size: 24px; font-weight: 700; margin-bottom: 15px; color: #333;">{{ $product->name }}</h1>
            
            <div style="display: flex; gap: 20px; margin-bottom: 25px; align-items: center;">
                <div style="font-size: 32px; font-weight: 700; color: var(--pv-red);">
                    @if($product->promo_price > 0)
                        {{ number_format($product->promo_price, 0, ',', '.') }} đ
                    @else
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    @endif
                </div>
                @if($product->promo_price > 0)
                    <div style="text-decoration: line-through; color: #999; font-size: 18px;">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </div>
                    <div style="background: var(--pv-red); color: #fff; padding: 2px 8px; border-radius: 4px; font-weight: 700;">
                        -{{ round(100 - ($product->promo_price / $product->price * 100)) }}%
                    </div>
                @endif
            </div>

            <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 10px; color: var(--pv-blue);">Thông tin khuyến mãi</h3>
                <ul style="list-style: none; color: #555; line-height: 1.6;">
                    <li><i class="fa-solid fa-circle-check" style="color: #28a745; margin-right: 8px;"></i> Miễn phí vận chuyển toàn quốc.</li>
                    <li><i class="fa-solid fa-circle-check" style="color: #28a745; margin-right: 8px;"></i> Tặng chuột Gaming khi mua kèm.</li>
                    <li><i class="fa-solid fa-circle-check" style="color: #28a745; margin-right: 8px;"></i> Bảo hành chính hãng 24 tháng.</li>
                </ul>
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div style="display: flex; gap: 15px;">
                    <button type="submit" style="flex: 1; background: var(--pv-red); color: #fff; border: none; padding: 15px; border-radius: 4px; font-size: 18px; font-weight: 700; cursor: pointer;">
                        MUA NGAY
                    </button>
                    <button type="submit" style="width: 60px; height: 50px; background: #fff; border: 1.5px solid var(--pv-red); color: var(--pv-red); border-radius: 4px; display: flex; align-items:center; justify-content:center; cursor: pointer;">
                        <i class="fa-solid fa-cart-plus" style="font-size: 24px;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Mô tả chi tiết -->
    <div style="background: #fff; border-radius: 8px; padding: 30px; margin-top: 30px; box-shadow: var(--shadow-pv);">
        <h2 style="font-size: 20px; font-weight: 700; border-bottom: 2px solid var(--pv-blue); display: inline-block; padding-bottom: 5px; margin-bottom: 20px;">Mô tả sản phẩm</h2>
        <div style="line-height: 1.8; color: #444;">
            {!! $product->content ?? $product->description !!}
        </div>
    </div>
</div>
@endsection
