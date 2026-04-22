@extends('pc_store.layouts.master')

@section('title', 'Cửa Hàng Linh Kiện PC - Siêu Khuyến Mãi')

@section('content')
<style>
    /* HERO LAYOUT */
    .hero-layout {
        display: grid;
        grid-template-columns: 240px 1fr 280px;
        gap: 15px;
        margin-bottom: 20px;
    }

    /* LEFT SIDEBAR CATEGORIES */
    .catalog-menu {
        background: #fff;
        border-radius: 4px;
        padding: 10px 0;
        box-shadow: var(--shadow-pv);
        height: 100%;
    }
    .catalog-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-main);
        transition: 0.2s;
    }
    .catalog-item:hover {
        background-color: #f1f5f9;
        color: var(--pv-blue);
    }
    .catalog-item i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        color: #64748b;
    }
    .catalog-item:hover i { color: var(--pv-blue); }

    /* MIDDLE SLIDERS & BANNERS */
    .hero-middle {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .main-slider {
        background: url('https://i.imgur.com/G5iM6r8.png') center/cover no-repeat;
        border-radius: 8px;
        height: 320px;
        position: relative;
        display: flex;
        align-items: center;
        padding: 40px;
        overflow: hidden;
    }
    .slider-nav {
        position: absolute;
        width: 30px; height: 30px;
        background: rgba(255,255,255,0.8);
        border-radius: 50%;
        display: flex; align-items:center; justify-content:center;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color: var(--text-muted);
    }
    .slider-nav:hover { background: #fff; color: var(--pv-blue); }
    .slider-nav.prev { left: 15px; top: 50%; transform: translateY(-50%); }
    .slider-nav.next { right: 15px; top: 50%; transform: translateY(-50%); }
    .slider-dots {
        position: absolute; bottom: 15px; left: 0; right: 0;
        display: flex; justify-content: center; gap: 8px;
    }
    .dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; }
    .dot.active { background: var(--pv-blue); width: 24px; border-radius: 4px; }

    /* 4 Small banners below slider */
    .mini-banners {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }
    .mini-banner {
        background: #fff; border-radius: 8px; height: 120px;
        display: flex; align-items:center; justify-content:center;
        box-shadow: var(--shadow-pv);
        border: 2px solid transparent;
        transition: 0.2s;
        /* Chỗ này thay bằng ảnh banner giả lập */
        background-position: center; background-size: cover; background-repeat: no-repeat;
    }
    .mini-banner:hover { border-color: var(--pv-blue); cursor: pointer; }

    /* RIGHT STACKED BANNERS */
    .hero-right {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .right-banner {
        background: #fff; border-radius: 8px; flex: 1; min-height: 220px;
        box-shadow: var(--shadow-pv);
        background-position: center; background-size: cover; background-repeat: no-repeat;
        border: 2px solid transparent; transition: 0.2s; cursor: pointer;
    }
    .right-banner:hover { border-color: var(--pv-blue); }

    /* UU DAI HOT SECTION */
    .hot-deals-section {
        background: #fff; border-radius: 8px; padding: 20px;
        margin-bottom: 30px; box-shadow: var(--shadow-pv);
    }
    .hot-deals-grid {
        display: grid; grid-template-columns: repeat(6, 1fr); gap: 15px;
        margin-top: 20px; text-align: center;
    }
    .deal-item {
        display: flex; flex-direction: column; align-items: center; gap: 10px; cursor: pointer;
    }
    .deal-icon-wrapper {
        width: 60px; height: 60px; display:flex; align-items:center; justify-content:center;
    }
    .deal-icon-wrapper img { max-width: 100%; max-height: 100%; }
    .deal-title { font-size: 13px; font-weight: 500; }

    /* Product UI */
    .pv-title { font-size: 20px; font-weight: 700; margin-bottom: 20px; color: var(--text-main); text-transform:uppercase;}
    
    .pv-product-grid {
        display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 30px;
    }
    .pv-product-card {
        background: #fff; border-radius: 8px; padding: 15px; box-shadow: var(--shadow-pv);
        display: flex; flex-direction: column; transition: 0.2s; border: 1px solid transparent;
        position: relative;
    }
    .pv-product-card:hover { border-color: var(--pv-blue); box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
    
    .pv-p-img { width: 100%; height: 160px; object-fit: contain; margin-bottom: 15px; }
    .pv-p-name { font-size: 13px; line-height: 1.5; font-weight: 500; height: 39px; overflow: hidden; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .pv-p-name a { color: var(--text-main); }
    .pv-p-name a:hover { color: var(--pv-blue); }
    
    .pv-p-price { font-size: 16px; font-weight: 700; color: var(--pv-red); margin-bottom: 4px; }
    .pv-p-old { font-size: 12px; color: var(--text-muted); text-decoration: line-through; margin-bottom: 15px; }
    
    .pv-discount { position: absolute; top: 10px; right: 10px; background: var(--pv-red); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px; }
</style>

<div class="container">
    
    <!-- TOP FRAME: MENUS & SLIDERS -->
    <div class="hero-layout">
        <!-- Sidebar Menu -->
        <div class="catalog-menu">
            <a href="#" class="catalog-item"><i class="fa-solid fa-laptop"></i> Laptop</a>
            <a href="#" class="catalog-item"><i class="fa-brands fa-apple"></i> Sản phẩm Apple</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-tv"></i> Điện máy</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-blender"></i> Điện gia dụng</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-desktop"></i> PC - Máy tính bàn</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-display"></i> Màn hình máy tính</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-microchip"></i> Linh kiện máy tính</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-keyboard"></i> Phụ kiện máy tính</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-gamepad"></i> Gaming Gear</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-mobile-screen-button"></i> Điện thoại, Tablet...</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-headphones"></i> Thiết bị âm thanh</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-print"></i> Máy in, Máy ráp...</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-building"></i> Giải pháp doanh nghiệp</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-tag"></i> Hàng thanh lý</a>
        </div>

        <!-- Middle Sliders -->
        <div class="hero-middle">
            <div class="main-slider" style="background-color: #fafafa; border: 1px solid var(--border-color);">
                <div class="slider-nav prev"><i class="fa-solid fa-chevron-left"></i></div>
                <div class="slider-nav next"><i class="fa-solid fa-chevron-right"></i></div>
                
                <div style="flex: 1;">
                    <br><h1 style="font-size: 38px; font-weight: 800; line-height: 1.1; margin-bottom: 20px;">Mac tuyệt vời.<br>Giá bất ngờ</h1>
                    <p style="font-size: 16px; margin-bottom: 15px;">Giá từ <strong style="font-size: 20px;">15.990.000đ</strong></p>
                    <a href="#" style="background: var(--pv-blue); color: white; padding: 10px 25px; border-radius: 20px; font-weight: 500; display: inline-block;">Săn ngay</a>
                </div>
                <div style="flex: 1; text-align: center;">
                    <img src="https://i.imgur.com/k9bIfYt.png" alt="Macbook" style="max-width: 100%; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));"> <!-- Dummy Laptop Pic -->
                </div>

                <div class="slider-dots">
                    <div class="dot active"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div><div class="dot"></div>
                </div>
            </div>

            <div class="mini-banners">
                <div class="mini-banner" style="background-image: url('https://i.imgur.com/N6d0C88.png'); border-radius: 8px; border: 1px solid var(--border-color); background-position: center; background-size: cover;"></div> <!-- BUILD PC 2 TRIEU -->
                <div class="mini-banner" style="background-image: url('https://i.imgur.com/eP4S0eL.png'); border-radius: 8px; border: 1px solid var(--border-color); background-position: center; background-size: cover;"></div> <!-- UU DAI LAPTOP -->
                <div class="mini-banner" style="background-image: url('https://i.imgur.com/T0b4uHw.png'); border-radius: 8px; border: 1px solid var(--border-color); background-color: #e5f6ff; background-position: center; background-size: contain;"></div> <!-- MAN HINH 400K -->
                <div class="mini-banner" style="background-image: url('https://i.imgur.com/37QpSGH.png'); border-radius: 8px; border: 1px solid var(--border-color); background-color: #fef08a; background-position: center; background-size: contain;"></div> <!-- MACBOOK NEO 1 TRIEU -->
            </div>
        </div>

        <!-- Right Banners -->
        <div class="hero-right">
            <div class="right-banner" style="background-color: #60a5fa; padding: 20px; text-align: center; color: white;">
                <h3 style="font-size: 24px; font-weight: 800; font-style: italic; text-transform: uppercase;">Khuyến Mãi<br>Tháng Này</h3>
                <h2 style="font-size: 28px; font-weight: 900; margin-top: 10px; text-shadow: 2px 2px 0px rgba(0,0,0,0.2);">QUÀ TẶNG<br>HẤP DẪN</h2>
            </div>
            <div class="right-banner" style="background-color: #3b82f6; padding: 20px; text-align: center; color: white;">
                <div style="background: white; color: var(--pv-blue); font-weight: 800; padding: 5px 15px; border-radius: 20px; display: inline-block; margin-bottom: 20px;">NHẬN NGAY</div>
                <h2 style="font-size: 40px; font-weight: 900; line-height: 1; text-shadow: 2px 2px 0px rgba(0,0,0,0.2);">BỘ QUÀ<br>100K</h2>
            </div>
        </div>
    </div>

    <!-- ƯU ĐÃI HOT -->
    <div class="hot-deals-section">
        <h3 style="font-size: 18px; font-weight: 700;">ƯU ĐÃI HOT</h3>
        <div class="hot-deals-grid">
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; color: #d97706; font-size: 24px; font-weight: 800;">ĐẾN 14H</div>
                <div class="deal-title">GIỜ VÀNG GIÁ SỐC</div>
            </div>
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 12px; color: #dc2626; font-size: 20px; font-weight: 900;">GIẢM 350K</div>
                <div class="deal-title">ƯU ĐÃI HỌC SINH SINH VIÊN</div>
            </div>
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fff; border: 2px solid #ef4444; border-radius: 50%; color: #dc2626; font-size: 28px; font-weight: 900;">0%</div>
                <div class="deal-title">TRẢ GÓP 0%</div>
            </div>
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; color: #dc2626; font-weight: 800;">APPLE</div>
                <div class="deal-title">APPLE EDUCATION</div>
            </div>
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px; color: #ea580c; font-size: 18px; font-weight: 800; text-align:center;">QUÀ LỚN</div>
                <div class="deal-title">TẢI APP PHONG VŨ</div>
            </div>
            <div class="deal-item">
                <div class="deal-icon-wrapper" style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 12px; color: #dc2626; font-size: 24px; font-weight: 800;">XẢ</div>
                <div class="deal-title">XẢ KHO THANH LÝ</div>
            </div>
        </div>
    </div>

    <!-- SẢN PHẨM MỚI TỪ DATABASE -->
    <h3 class="pv-title">Sản Phẩm Mới</h3>
    <div class="pv-product-grid">
        @forelse($new_products as $pd)
        <div class="pv-product-card">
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
            @else
                <div class="pv-p-old" style="visibility: hidden;">0 đ</div>
            @endif

            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm giỏ hàng</button>
            </form>
        </div>
        @empty
            <p style="text-align: center; width: 100%; color: var(--text-muted);">Đang cập nhật sản phẩm...</p>
        @endforelse
    </div>

</div>
@endsection
