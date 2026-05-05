@extends('pc_store.layouts.master')

@section('title', 'Danh mục: ' . $category->name)

@section('content')
<div class="container" style="margin-top: 20px; margin-bottom: 60px;">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; color: var(--text-muted); font-size: 13px;">
        <a href="{{ route('home') }}">Trang chủ</a> <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> <span>{{ $category->name }}</span>
    </div>

    <div style="display: grid; grid-template-columns: 240px 1fr; gap: 20px;">
        <!-- Sidebar lọc (Tận dụng menu cũ) -->
        <div style="background: #fff; border-radius: 4px; padding: 15px; box-shadow: var(--shadow-pv);">
            <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">DANH MỤC</h3>
            @foreach($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}" style="display: block; padding: 8px 0; color: {{ $category->id == $cat->id ? 'var(--pv-blue)' : 'var(--text-main)' }}; font-weight: {{ $category->id == $cat->id ? '700' : '400' }};">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Danh sách sản phẩm -->
        <div>
            <h1 style="font-size: 20px; font-weight: 700; margin-bottom: 20px;">Sản phẩm: {{ $category->name }}</h1>
            
            <div class="pv-product-grid" style="grid-template-columns: repeat(4, 1fr);">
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
                @empty
                <p>Không tìm thấy sản phẩm nào trong danh mục này.</p>
                @endforelse
            </div>

            <!-- Phân trang -->
            <div style="margin-top: 30px;">
                {{ $products->links('pc_store.components.pagination') }}
            </div>
        </div>
    </div>
</div>
@endsection
