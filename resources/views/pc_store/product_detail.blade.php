@extends('pc_store.layouts.master')
@section('title', $product->name)
@section('content')

<style>
.pd-container { margin-top: 20px; margin-bottom: 60px; font-family: 'Inter', Arial, sans-serif; }
.pd-breadcrumb { font-size: 13px; color: #82869e; margin-bottom: 15px; }
.pd-breadcrumb a { color: #82869e; text-decoration: none; }
.pd-breadcrumb a:hover { color: var(--pv-blue); }

/* Top Section */
.pd-top { display: grid; grid-template-columns: 35% 42% 23%; gap: 30px; background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }

/* Left Col - Image */
.pd-img-wrap { text-align: center; margin-bottom: 15px; border-radius: 4px; padding: 10px; }
.pd-img-main { width: 100%; height: 320px; object-fit: contain; }
.pd-thumbnails { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 5px; margin-bottom: 20px; }
.pd-thumb { width: 60px; height: 60px; border: 1px solid #e0e0e0; border-radius: 4px; padding: 5px; cursor: pointer; flex-shrink: 0; }
.pd-thumb:hover { border-color: var(--pv-blue); }
.pd-thumb img { width: 100%; height: 100%; object-fit: contain; }

.pd-short-specs { font-size: 13px; color: #444; line-height: 1.8; margin-bottom: 15px; }
.pd-short-specs p { margin-bottom: 5px; }
.pd-view-more { color: var(--pv-blue); font-size: 13px; cursor: pointer; text-decoration: none; display: inline-block; margin-bottom: 15px; }

.pd-share { display: flex; align-items: center; gap: 15px; font-size: 13px; color: #333; margin-top: 15px; }
.pd-share-icons { display: flex; gap: 10px; font-size: 16px; }

/* Middle Col - Info */
.pd-title { font-size: 24px; font-weight: 700; color: #333; line-height: 1.4; margin-bottom: 8px; margin-top: 0; }
.pd-meta { font-size: 13px; color: #82869e; margin-bottom: 15px; display: flex; gap: 10px; }
.pd-meta span { color: var(--pv-blue); font-weight: 600; }
.pd-meta-divider { color: #e0e0e0; }

.pd-price-wrap { margin-bottom: 20px; display: flex; align-items: baseline; gap: 10px;}
.pd-price { font-size: 30px; font-weight: 700; color: var(--pv-red); }
.pd-price-old { text-decoration: line-through; color: #82869e; font-size: 16px; }
.pd-discount-badge { background: #ffebee; color: var(--pv-red); padding: 2px 6px; border-radius: 4px; font-size: 12px; font-weight: 700; }

.pd-buttons { display: flex; gap: 15px; margin-bottom: 25px; }
.pd-btn-buy { flex: 1; background: var(--pv-blue); color: #fff; border: none; border-radius: 4px; font-size: 14px; font-weight: 700; height: 50px; cursor: pointer; text-transform: uppercase; transition: 0.2s; display:flex; align-items:center; justify-content:center;}
.pd-btn-buy:hover { background: #003377; }
.pd-btn-cart { flex: 1; background: #fff; color: var(--pv-blue); border: 1px solid var(--pv-blue); border-radius: 4px; font-size: 14px; font-weight: 700; height: 50px; cursor: pointer; text-transform: uppercase; transition: 0.2s; display:flex; align-items:center; justify-content:center;}
.pd-btn-cart:hover { background: #f0f8ff; }

.pd-promo-banner { background: #004390; color: #fff; padding: 15px; text-align: center; border-radius: 4px; margin-bottom: 20px; }
.pd-promo-banner-inner { background: #fff; color: #000; padding: 10px; font-weight: 800; font-size: 18px; border-radius: 4px; margin-bottom: 10px; text-transform: uppercase;}
.pd-promo-banner-inner span { color: var(--pv-red); }
.pd-promo-text { font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }

.pd-promotions { margin-top: 20px; }
.pd-promotions-title { font-size: 14px; font-weight: 700; margin-bottom: 10px; color: #333; }
.pd-promo-list { font-size: 13px; line-height: 1.6; color: #444; list-style: none; padding: 0; }
.pd-promo-list li { margin-bottom: 10px; padding-left: 15px; position: relative; }
.pd-promo-list li::before { content: '•'; position: absolute; left: 0; color: var(--pv-red); font-size: 16px; top: -2px; }
.pd-promo-list li strong { color: #d32f2f; }

/* Right Col - Policies */
.pd-company-card { border: 1px solid #f0f0f0; border-radius: 8px; padding: 15px; display: flex; align-items: center; gap: 15px; margin-bottom: 20px; font-size: 13px; font-weight: 700; color: #333; line-height: 1.4; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
.pd-company-card img { width: 50px; height: auto; }
.pd-policy-card { background: #fafafa; border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid #f0f0f0;}
.pd-policy-title { font-size: 15px; font-weight: 700; margin-bottom: 15px; color: #333; }
.pd-policy-item { display: flex; gap: 12px; font-size: 13px; color: #444; margin-bottom: 15px; align-items: flex-start; line-height: 1.5; }
.pd-policy-item i { color: var(--pv-blue); font-size: 16px; margin-top: 2px; }
.pd-policy-item a { color: var(--pv-blue); text-decoration: none; }

/* Middle Section */
.pd-middle { display: grid; grid-template-columns: 65% 33%; gap: 2%; margin-top: 30px; }
.pd-desc-box { background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }
.pd-desc-title { font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
.pd-desc-content { font-size: 15px; line-height: 1.8; color: #444; }
.pd-desc-content img { max-width: 100%; height: auto; display: block; margin: 15px auto; border-radius: 8px;}

.pd-specs-box { background: #fff; border-radius: 8px; padding: 30px; align-self: start; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }
.pd-specs-title { font-size: 18px; font-weight: 700; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
.pd-specs-table { width: 100%; font-size: 13px; border-collapse: collapse; }
.pd-specs-table tr:nth-child(odd) { background: #f8f9fa; }
.pd-specs-table td { padding: 12px 15px; border: none; }
.pd-specs-table td:first-child { width: 40%; color: #666; font-weight: 500; }
.pd-specs-table td:last-child { font-weight: 600; color: #333; }

/* Related Products from Home */
.pv-product-card {
    background: #fff; border-radius: 8px; padding: 15px; box-shadow: 0 1px 5px rgba(0,0,0,0.05);
    display: flex; flex-direction: column; transition: 0.2s; border: 1px solid transparent;
    position: relative;
}
.pv-product-card:hover { border-color: var(--pv-blue); box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }

.pv-p-img { width: 100%; height: 160px; object-fit: contain; margin-bottom: 15px; }
.pv-p-name { font-size: 13px; line-height: 1.5; font-weight: 500; height: 39px; overflow: hidden; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
.pv-p-name a { color: #333; text-decoration: none; }
.pv-p-name a:hover { color: var(--pv-blue); }

.pv-p-price { font-size: 16px; font-weight: 700; color: var(--pv-red); margin-bottom: 4px; }
.pv-p-old { font-size: 12px; color: #82869e; text-decoration: line-through; margin-bottom: 15px; }

.pv-discount { position: absolute; top: 10px; right: 50px; background: var(--pv-red); color: #fff; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px; z-index: 10; }

.pd-related-box { background: #fff; border-radius: 8px; padding: 30px; margin-top: 30px; box-shadow: 0 1px 5px rgba(0,0,0,0.05); }
.pd-related-title { font-size: 20px; font-weight: 700; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;}
.pd-related-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; }

/* Floating Contact (Optional) */
.floating-contact { position: fixed; bottom: 30px; right: 30px; display: flex; flex-direction: column; gap: 15px; z-index: 99; }
.floating-btn { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); text-decoration: none; transition: 0.3s; }
.floating-btn:hover { transform: scale(1.1); color: #fff; }
.floating-call { background: var(--pv-blue); font-size: 20px; }
.floating-zalo { background: #0088ff; font-size: 14px; font-weight: bold; }
</style>

<div class="container pd-container">
    <!-- Breadcrumb -->
    <div class="pd-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a> 
        <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> 
        <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
        <i class="fa-solid fa-chevron-right" style="font-size: 10px; margin: 0 8px;"></i> 
        <span style="color: #333;">{{ $product->name }}</span>
    </div>

    <!-- Top Section -->
    <div class="pd-top">
        <!-- Col Left -->
        <div>
            @php $mainImg = Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('images/'.$product->image); @endphp
            <div class="pd-img-wrap">
                <img id="main-product-image" class="pd-img-main" src="{{ $mainImg }}" alt="{{ $product->name }}">
            </div>
            
            <div class="pd-thumbnails">
                <div class="pd-thumb active" onclick="document.getElementById('main-product-image').src='{{ $mainImg }}'; document.querySelectorAll('.pd-thumb').forEach(el=>el.classList.remove('active')); this.classList.add('active');">
                    <img src="{{ $mainImg }}">
                </div>
                @foreach($product->images as $img)
                @php $gImg = Str::startsWith($img->image, ['http://', 'https://']) ? $img->image : asset('images/gallery/'.$img->image); @endphp
                <div class="pd-thumb" onclick="document.getElementById('main-product-image').src='{{ $gImg }}'; document.querySelectorAll('.pd-thumb').forEach(el=>el.classList.remove('active')); this.classList.add('active');">
                    <img src="{{ $gImg }}">
                </div>
                @endforeach
            </div>

            <div class="pd-short-specs">
                <p>- Bảo hành: Chính hãng 36 tháng</p>
                <p>- Tình trạng: Mới 100%</p>
                <p>- Khuyến mãi: Có (Tùy đợt)</p>
                <p>- Hỗ trợ cài đặt phần mềm miễn phí</p>
            </div>
            <a href="#chi-tiet" class="pd-view-more">Xem thông tin chi tiết</a>

            <div class="pd-share">
                <span>Chia sẻ:</span>
                <div class="pd-share-icons">
                    <a href="#" style="color: #1877f2;"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" style="color: #1da1f2;"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" style="color: #0088ff;"><i class="fa-solid fa-comment-dots"></i></a>
                </div>
                <button type="button" onclick="addToWishlist({{ $product->id }})" style="background:none; border:none; color:var(--pv-blue); cursor:pointer; font-size:13px; font-weight:500; margin-left: auto;">
                    <i class="fa-regular fa-heart"></i> Yêu thích
                </button>
            </div>
        </div>

        <!-- Col Middle -->
        <div>
            <h1 class="pd-title">{{ $product->name }}</h1>
            <div class="pd-meta">
                <div>Thương hiệu <span>PC STORE</span></div>
                <div class="pd-meta-divider">|</div>
                <div>SKU: {{ $product->id * 1024 + 1000 }}</div>
            </div>

            <div class="pd-price-wrap">
                @if($product->promo_price > 0)
                    <div class="pd-price">{{ number_format($product->promo_price, 0, ',', '.') }}đ</div>
                    <div class="pd-price-old">{{ number_format($product->price, 0, ',', '.') }}đ</div>
                    <div class="pd-discount-badge">-{{ round(100 - ($product->promo_price / $product->price * 100)) }}%</div>
                @else
                    <div class="pd-price">{{ number_format($product->price, 0, ',', '.') }}đ</div>
                @endif
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="pd-buttons">
                    <button type="submit" name="action" value="buy_now" class="pd-btn-buy">Mua Ngay</button>
                    <button type="submit" name="action" value="add_cart" class="pd-btn-cart">Thêm Vào Giỏ Hàng</button>
                </div>
            </form>

            <div class="pd-promo-banner">
                <div class="pd-promo-banner-inner">
                    SẢN PHẨM TẠM THỜI <span>CHỈ BÁN KÈM KHI BUILD PC</span>
                </div>
                <div class="pd-promo-text">Không áp dụng bán lẻ</div>
            </div>

            <div class="pd-promotions">
                <div class="pd-promotions-title">Khuyến mãi liên quan</div>
                <ul class="pd-promo-list">
                    <li>Nhập mã <strong>PCSTORE10</strong> giảm 10% cho đơn hàng. <a href="#" style="color:var(--pv-blue); text-decoration:none;">Xem chi tiết</a></li>
                    <li>Nhập mã <strong>GIAM50K</strong> giảm 50.000đ cho đơn hàng từ 500.000đ. <a href="#" style="color:var(--pv-blue); text-decoration:none;">Xem chi tiết</a></li>
                    <li>Tặng kèm dịch vụ vệ sinh máy tính miễn phí trong 1 năm.</li>
                </ul>
            </div>
        </div>

        <!-- Col Right -->
        <div>
            <div class="pd-company-card">
                <i class="fa-solid fa-computer" style="font-size: 30px; color: var(--pv-blue);"></i>
                <div>
                    CÔNG TY CỔ PHẦN THƯƠNG MẠI DỊCH VỤ PC STORE <i class="fa-solid fa-circle-check" style="color: #28a745;"></i>
                </div>
            </div>

            <div class="pd-policy-card">
                <div class="pd-policy-title">Chính sách bán hàng</div>
                <div class="pd-policy-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <div>Miễn phí giao hàng cho đơn hàng từ 5 triệu <a href="#">Xem chi tiết</a></div>
                </div>
                <div class="pd-policy-item">
                    <i class="fa-solid fa-rotate"></i>
                    <div>Đổi trả trong vòng 10 ngày <a href="#">Xem chi tiết</a></div>
                </div>
                <div class="pd-policy-item">
                    <i class="fa-solid fa-shield-halved"></i>
                    <div>Cam kết hàng chính hãng 100%</div>
                </div>
            </div>

            <div class="pd-policy-card">
                <div class="pd-policy-title">Dịch vụ khác</div>
                <div class="pd-policy-item">
                    <i class="fa-solid fa-gear"></i>
                    <div>Gói dịch vụ bảo hành/ Sửa chữa tận nơi <a href="#">Xem chi tiết</a></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Section -->
    <div class="pd-middle" id="chi-tiet">
        <div class="pd-desc-box">
            <h2 class="pd-desc-title">Mô tả sản phẩm</h2>
            <div class="pd-desc-content">
                {!! $product->content ?? $product->description !!}
            </div>
        </div>

        <div class="pd-specs-box">
            <h3 class="pd-specs-title">Thông tin chi tiết</h3>
            <table class="pd-specs-table">
                <tr>
                    <td>Thương hiệu</td>
                    <td>{{ $product->category->name }}</td>
                </tr>
                <tr>
                    <td>Bảo hành</td>
                    <td>36 tháng</td>
                </tr>
                <tr>
                    <td>Tình trạng</td>
                    <td>Mới 100%</td>
                </tr>
                <tr>
                    <td>Tên sản phẩm</td>
                    <td>{{ $product->name }}</td>
                </tr>
                <tr>
                    <td>Kho hàng</td>
                    <td>{{ $product->quantity > 0 ? 'Còn hàng' : 'Hết hàng' }}</td>
                </tr>
                <tr>
                    <td>Hỗ trợ trả góp</td>
                    <td>Có</td>
                </tr>
                <tr>
                    <td>Xuất xứ</td>
                    <td>Chính hãng</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Related Products -->
    <div class="pd-related-box">
        <h2 class="pd-related-title">Sản phẩm liên quan</h2>
        <div class="pd-related-grid">
            @foreach($related_products as $rp)
                <div class="pv-product-card">
                    <form action="{{ route('wishlist.add', $rp->id) }}" method="POST" style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                        @csrf
                        <button type="submit" style="background: white; border: 1px solid #eee; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #cbd5e1; cursor: pointer; transition: 0.2s;" onmouseover="this.style.color='#ef4444'; this.style.borderColor='#fca5a5';" onmouseout="this.style.color='#cbd5e1'; this.style.borderColor='#eee';">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </form>
                    
                    @if($rp->promo_price > 0)
                        <span class="pv-discount">-{{ round(100 - ($rp->promo_price / $rp->price * 100)) }}%</span>
                    @endif
                    
                    @php $rpImg = Str::startsWith($rp->image, ['http://', 'https://']) ? $rp->image : asset('images/'.$rp->image); @endphp
                    <a href="{{ route('product.detail', $rp->slug) }}">
                        <img src="{{ $rpImg }}" alt="{{ $rp->name }}" class="pv-p-img">
                    </a>
                    
                    <h4 class="pv-p-name"><a href="{{ route('product.detail', $rp->slug) }}">{{ $rp->name }}</a></h4>
                    
                    <div class="pv-p-price">
                        {{ number_format($rp->promo_price > 0 ? $rp->promo_price : $rp->price, 0, ',', '.') }} đ
                    </div>
                    <div class="pv-p-old" style="{{ $rp->promo_price > 0 ? '' : 'visibility:hidden' }}">{{ number_format($rp->price, 0, ',', '.') }} đ</div>
                    
                    <form action="{{ route('cart.add', $rp->id) }}" method="POST" style="margin-top:auto;">
                        @csrf
                        <button type="submit" style="width:100%; border:1px solid var(--pv-blue); background:white; color:var(--pv-blue); padding:8px; border-radius:4px; font-weight:500; cursor:pointer;" onmouseover="this.style.background='var(--pv-blue)'; this.style.color='white';" onmouseout="this.style.background='white'; this.style.color='var(--pv-blue)';">Thêm giỏ hàng</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Floating Contact -->
<div class="floating-contact">
    <a href="tel:18006867" class="floating-btn floating-call" title="Gọi hotline">
        <i class="fa-solid fa-phone"></i>
    </a>
    <a href="#" class="floating-btn floating-zalo" title="Chat Zalo">
        Zalo
    </a>
</div>

@endsection
