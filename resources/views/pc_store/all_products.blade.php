@extends('pc_store.layouts.master')

@section('title', 'Tất Cả Sản Phẩm Linh Kiện PC - PC Store')

@section('content')
<style>
    .breadcrumb { margin-bottom: 20px; font-size: 13px; color: var(--text-muted); }
    .breadcrumb a { color: var(--pv-blue); }
    .breadcrumb i { margin: 0 8px; font-size: 10px; }

    .all-products-header {
        background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px;
        box-shadow: var(--shadow-pv); display: flex; justify-content: space-between; align-items: center;
    }
    .all-products-title { font-size: 22px; font-weight: 700; color: #1e293b; }
    .product-count { color: var(--text-muted); font-size: 14px; margin-top: 5px; }

    .pv-product-grid {
        display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 30px;
    }
    .pv-product-card {
        background: #fff; border-radius: 8px; padding: 15px; box-shadow: var(--shadow-pv);
        display: flex; flex-direction: column; transition: 0.2s; border: 1px solid transparent;
        position: relative; height: 100%;
    }
    .pv-product-card:hover { border-color: var(--pv-blue); box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
    
    .pv-p-img { width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px; }
    .pv-p-name { font-size: 13px; line-height: 1.5; font-weight: 500; height: 39px; overflow: hidden; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .pv-p-name a { color: var(--text-main); }
    .pv-p-name a:hover { color: var(--pv-blue); }
    
    .pv-p-price { font-size: 16px; font-weight: 700; color: var(--pv-red); margin-bottom: 4px; }
    .pv-p-old { font-size: 12px; color: var(--text-muted); text-decoration: line-through; margin-bottom: 15px; }
    
    .pv-discount { position: absolute; top: 10px; right: 10px; background: var(--pv-red); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px; z-index: 10; }
</style>

<div class="container">
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a> <i class="fas fa-chevron-right"></i> <span>Tất cả sản phẩm</span>
    </div>

    <div class="all-products-header">
        <div>
            <h1 class="all-products-title">Tất Cả Sản Phẩm</h1>
            <div class="product-count">Hiển thị {{ $products->count() }} sản phẩm trên tổng số {{ $products->total() }}</div>
        </div>
        <div class="filter-sort">
            <select style="padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-color); font-size: 13px; outline:none;">
                <option>Mới nhất</option>
                <option>Giá thấp đến cao</option>
                <option>Giá cao đến thấp</option>
                <option>Bán chạy nhất</option>
            </select>
        </div>
    </div>

    <div class="pv-product-grid">
        @forelse($products as $pd)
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
                {{ number_format($pd->promo_price > 0 ? $pd->promo_price : $pd->price, 0, ',', '.') }} đ
            </div>

            <div class="pv-p-old" style="{{ $pd->promo_price > 0 ? '' : 'visibility:hidden' }}">
                {{ number_format($pd->price, 0, ',', '.') }} đ
            </div>

            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:10px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm vào giỏ</button>
            </form>
        </div>
        @empty
            <div style="grid-column: span 5; text-align: center; padding: 50px; background: #fff; border-radius: 8px;">
                <i class="fas fa-box-open" style="font-size: 48px; color: #cbd5e1; margin-bottom: 15px;"></i>
                <p style="color: var(--text-muted);">Không tìm thấy sản phẩm nào.</p>
            </div>
        @endforelse
    </div>

    <div style="margin: 40px 0; display: flex; justify-content: center;">
        {{ $products->links('pc_store.components.pagination') }}
    </div>
</div>
@endsection
