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

    /* mini banners */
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
    .deal-title { font-size: 13px; font-weight: 500; }

</style>

<div class="container">
    
    <!-- TOP FRAME: MENUS & SLIDERS -->
    <div class="hero-layout">
        <!-- Sidebar Menu -->
        <div class="catalog-menu">
            @foreach($categories as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="catalog-item">
                <i class="fa-solid fa-microchip"></i> {{ $cat->name }}
            </a>
            @endforeach
            <hr style="margin: 5px 0; border: 0; border-top: 1px solid #eee;">
            <a href="#" class="catalog-item"><i class="fa-solid fa-tag"></i> Hàng thanh lý</a>
            <a href="#" class="catalog-item"><i class="fa-solid fa-headset"></i> Hỗ trợ kỹ thuật</a>
        </div>

        <!-- Middle Sliders -->
        <div class="hero-middle">
            @if(count($main_sliders) > 0)
            <div class="main-slider" style="padding: 0; overflow: hidden; position: relative;">
                <div class="slider-nav prev" id="slider-prev" style="z-index: 10;"><i class="fa-solid fa-chevron-left"></i></div>
                <div class="slider-nav next" id="slider-next" style="z-index: 10;"><i class="fa-solid fa-chevron-right"></i></div>
                
                <div class="slider-track" id="slider-track" style="width: 100%; height: 100%; display: flex; transition: transform 0.5s ease;">
                    @foreach($main_sliders as $slider)
                        @php $bImg = Str::startsWith($slider->image, ['http://', 'https://']) ? $slider->image : asset('images/banners/'.$slider->image); @endphp
                        <a href="{{ $slider->link ?? '#' }}" style="width: 100%; height: 100%; flex-shrink: 0; display: block;">
                            <img src="{{ $bImg }}" alt="{{ $slider->title }}" style="width: 100%; height: 100%; object-fit: fill;">
                        </a>
                    @endforeach
                </div>

                <div class="slider-dots" id="slider-dots" style="z-index: 10;">
                    @foreach($main_sliders as $key => $slider)
                        <div class="dot {{ $key == 0 ? 'active' : '' }}" onclick="goToSlide({{ $key }})"></div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="main-slider" style="background-color: #fafafa; border: 1px solid var(--border-color); display:flex; align-items:center; justify-content:center; color: var(--text-muted);">
                Chưa có ảnh bìa. Hãy vào Admin -> Ảnh bìa (Banner) để thêm.
            </div>
            @endif

            <div class="mini-banners">
                @foreach($mini_banners as $banner)
                    @php $bImg = Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : asset('images/banners/'.$banner->image); @endphp
                    <a href="{{ $banner->link ?? '#' }}" class="mini-banner" style="background-image: url('{{ $bImg }}'); border-radius: 8px; border: 1px solid var(--border-color); background-position: center; background-size: 100% 100%; display: block; text-decoration: none;" title="{{ $banner->title }}"></a>
                @endforeach
                @for($i = count($mini_banners); $i < 4; $i++)
                    <div class="mini-banner" style="background: rgba(0,0,0,0.02); border-radius: 8px; border: 1px dashed var(--border-color);"></div>
                @endfor
            </div>
        </div>

        <!-- Right Banners -->
        <div class="hero-right">
            @foreach($right_banners as $banner)
                @php $bImg = Str::startsWith($banner->image, ['http://', 'https://']) ? $banner->image : asset('images/banners/'.$banner->image); @endphp
                <a href="{{ $banner->link ?? '#' }}" class="right-banner" style="background-image: url('{{ $bImg }}'); border-radius: 8px; border: 1px solid var(--border-color); background-position: center; background-size: 100% 100%; display: block; text-decoration: none;" title="{{ $banner->title }}"></a>
            @endforeach
            @for($i = count($right_banners); $i < 2; $i++)
                <div class="right-banner" style="background: rgba(0,0,0,0.02); border-radius: 8px; border: 1px dashed var(--border-color);"></div>
            @endfor
        </div>
    </div>

    <!-- Script Slider -->
    @if(count($main_sliders) > 1)
    <script>
        let currentSlide = 0;
        const totalSlides = {{ count($main_sliders) }};
        const track = document.getElementById('slider-track');
        const dots = document.querySelectorAll('#slider-dots .dot');

        function updateSlider() {
            track.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentSlide].classList.add('active');
        }

        function goToSlide(index) {
            currentSlide = index;
            updateSlider();
        }

        document.getElementById('slider-next').addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        });

        document.getElementById('slider-prev').addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        });

        // Auto slide
        setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }, 5000);
    </script>
    @endif

    <!-- SẢN PHẨM MỚI -->
    @if(count($new_products) > 0)
    <h3 class="pv-title"><i class="fa-solid fa-star"></i> Sản Phẩm Mới</h3>
    <div class="pv-product-grid">
        @foreach($new_products as $pd)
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
            <div class="pv-p-old" style="{{ $pd->promo_price > 0 ? '' : 'visibility:hidden' }}">{{ number_format($pd->price, 0, ',', '.') }} đ</div>
            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm giỏ hàng</button>
            </form>
        </div>
        @endforeach
    </div>
    @endif

    <!-- KHU VỰC SẢN PHẨM KHUYẾN MÃI -->
    @if(count($promo_products) > 0)
    <h3 class="pv-title" style="color: var(--pv-red); border-left-color: var(--pv-red);"><i class="fa-solid fa-bolt"></i> Siêu Khuyến Mãi</h3>
    <div class="pv-product-grid">
        @foreach($promo_products as $pd)
        <div class="pv-product-card">
            <button type="button" onclick="addToWishlist({{ $pd->id }})" style="position: absolute; top: 10px; right: 10px; background: white; border: 1px solid #eee; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #cbd5e1; cursor: pointer; z-index: 10; transition: 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.borderColor='#fca5a5';" onmouseout="this.style.color='#cbd5e1'; this.style.borderColor='#eee';">
                <i class="fa-solid fa-heart"></i>
            </button>
            <span class="pv-discount">-{{ round(100 - ($pd->promo_price / $pd->price * 100)) }}%</span>
            @php $pImg = Str::startsWith($pd->image, ['http://', 'https://']) ? $pd->image : asset('images/'.$pd->image); @endphp
            <a href="{{ route('product.detail', $pd->slug) }}">
                <img src="{{ $pImg }}" alt="{{ $pd->name }}" class="pv-p-img">
            </a>
            <h4 class="pv-p-name"><a href="{{ route('product.detail', $pd->slug) }}">{{ $pd->name }}</a></h4>
            <div class="pv-p-price">{{ number_format($pd->promo_price, 0, ',', '.') }} đ</div>
            <div class="pv-p-old">{{ number_format($pd->price, 0, ',', '.') }} đ</div>
            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm giỏ hàng</button>
            </form>
        </div>
        @endforeach
    </div>
    @endif

    <!-- KHU VỰC SẢN PHẨM ĐỀ NGHỊ (HOT) -->
    @if(count($recommended_products) > 0)
    <h3 class="pv-title"><i class="fa-solid fa-fire"></i> Sản Phẩm Đề Nghị</h3>
    <div class="pv-product-grid">
        @foreach($recommended_products as $pd)
        <div class="pv-product-card">
            <button type="button" onclick="addToWishlist({{ $pd->id }})" style="position: absolute; top: 10px; right: 10px; background: white; border: 1px solid #eee; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #cbd5e1; cursor: pointer; z-index: 10; transition: 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.borderColor='#fca5a5';" onmouseout="this.style.color='#cbd5e1'; this.style.borderColor='#eee';">
                <i class="fa-solid fa-heart"></i>
            </button>
            <span class="pv-hot-label">HOT</span>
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
            <div class="pv-p-old" style="{{ $pd->promo_price > 0 ? '' : 'visibility:hidden' }}">{{ number_format($pd->price, 0, ',', '.') }} đ</div>
            <form action="{{ route('cart.add', $pd->id) }}" method="POST" style="margin-top:auto;">
                @csrf
                <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm giỏ hàng</button>
            </form>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Side Banners (Desktop Only) -->
    <style>
        @media (max-width: 1400px) {
            .side-banner { display: none !important; }
        }
        .side-banner {
            position: fixed;
            top: 180px;
            width: 150px;
            z-index: 1000;
            transition: 0.3s;
        }
        .side-banner img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .side-banner-left { left: 15px; }
        .side-banner-right { right: 15px; }
        .close-side {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 22px;
            height: 22px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: #333;
            z-index: 10;
        }
        .close-side:hover { background: #ef4444; color: #fff; }
    </style>

    @if(isset($side_left))
    <div class="side-banner side-banner-left" id="banner-left">
        <div class="close-side" onclick="document.getElementById('banner-left').remove()"><i class="fa-solid fa-times"></i></div>
        @php $lImg = Str::startsWith($side_left->image, ['http://', 'https://']) ? $side_left->image : asset('images/banners/'.$side_left->image); @endphp
        <a href="{{ $side_left->link ?? '#' }}"><img src="{{ $lImg }}" alt="Side Left"></a>
    </div>
    @endif

    @if(isset($side_right))
    <div class="side-banner side-banner-right" id="banner-right">
        <div class="close-side" onclick="document.getElementById('banner-right').remove()"><i class="fa-solid fa-times"></i></div>
        @php $rImg = Str::startsWith($side_right->image, ['http://', 'https://']) ? $side_right->image : asset('images/banners/'.$side_right->image); @endphp
        <a href="{{ $side_right->link ?? '#' }}"><img src="{{ $rImg }}" alt="Side Right"></a>
    </div>
    @endif

</div>
@endsection
