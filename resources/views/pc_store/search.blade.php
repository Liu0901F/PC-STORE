@extends('pc_store.layouts.master')

@section('title', 'Tìm kiếm: ' . $keyword)

@section('content')
<div class="container" style="margin-top: 20px; margin-bottom: 60px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; color: var(--text-muted); font-size: 13px;">
        <a href="{{ route('home') }}">Trang chủ</a> <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> <span>Tìm kiếm</span>
    </div>

    <h1 style="font-size: 20px; font-weight: 700; margin-bottom: 20px;">Kết quả tìm kiếm cho: "{{ $keyword }}"</h1>
    
    @if($results->count() > 0)
    <div class="pv-product-grid">
        @foreach($results as $pd)
        <div class="pv-product-card">
            <button type="button" onclick="addToWishlist({{ $pd->id }})" style="position: absolute; top: 10px; right: 10px; background: white; border: 1px solid #eee; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #cbd5e1; cursor: pointer; z-index: 10; transition: 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.borderColor='#fca5a5';" onmouseout="this.style.color='#cbd5e1'; this.style.borderColor='#eee';">
                <i class="fa-solid fa-heart"></i>
            </button>
            @if($pd->promo_price > 0)
                <span class="pv-discount">-{{ round(100 - ($pd->promo_price / $pd->price * 100)) }}%</span>
            @endif

            @php $pImg = Str::startsWith($pd->image, ['http://', 'https://']) ? $pd->image : asset('images/'.$pd->image); @endphp
            <a href="{{ route('product.detail', $pd->slug) }}">
                <img src="{{ $pImg }}" alt="{{ $pd->name }}" class="pv-p-img">
            </a>

            <h4 class="pv-p-name"><a href="{{ route('product.detail', $pd->slug) }}">{{ $pd->name }}</a></h4>
            
            <div class="pv-p-price">
                @if($pd->promo_price > 0)
                    {{ number_format($pd->promo_price, 0, ',', '.') }} đ
                @else
                    {{ number_format($pd->price, 0, ',', '.') }} đ
                @endif
            </div>

            @if($pd->promo_price > 0)
                <div class="pv-p-old">{{ number_format($pd->price, 0, ',', '.') }} đ</div>
            @endif

            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;">Thêm vào giỏ</button>
            </form>
        </div>
        @endforeach
    </div>

    <!-- Phân trang -->
    <div style="margin-top: 30px;">
        {{ $results->appends(['keyword' => $keyword])->links('pc_store.components.pagination') }}
    </div>
    @else
    <div style="text-align: center; padding: 60px; background: #fff; border-radius: 8px; box-shadow: var(--shadow-pv);">
        <i class="fa-solid fa-magnifying-glass" style="font-size: 48px; color: #ddd; margin-bottom: 20px;"></i>
        <p style="color: var(--text-muted); font-size: 16px;">Rất tiếc, không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn.</p>
        <a href="{{ route('home') }}" style="display: inline-block; margin-top: 20px; color: var(--pv-blue); font-weight: 700;">Quay lại trang chủ</a>
    </div>
    @endif
</div>
@endsection
