@extends('pc_store.layouts.master')

@section('title', 'Giỏ Hàng Của Bạn')

@section('content')
<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <h2 class="section-title">GIỎ HÀNG CỦA BẠN</h2>

    @if(session('success'))
    <div style="background: #ecfdf5; color: #059669; border: 1px solid #10b981; padding: 15px 20px; border-radius: 4px; margin-bottom: 24px;">
        {{ session('success') }}
    </div>
    @endif

    @if($cart && count($cart) > 0)
    <div style="display: flex; gap: 30px; align-items: flex-start;">
        
        <!-- Cart Items -->
        <div style="flex: 2; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: var(--shadow-pv); padding: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color); text-align: left;">
                        <th style="padding: 15px 10px; color: var(--text-muted); font-weight: 500;">Sản phẩm</th>
                        <th style="padding: 15px 10px; color: var(--text-muted); font-weight: 500;">Giá</th>
                        <th style="padding: 15px 10px; color: var(--text-muted); font-weight: 500; text-align:center;">Số lượng</th>
                        <th style="padding: 15px 10px; color: var(--text-muted); font-weight: 500;">Tạm tính</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 15px 10px; display: flex; align-items: center; gap: 15px;">
                            <div style="width: 60px; height: 60px; background: #f9fafb; border-radius: 4px; display:flex; align-items:center; justify-content:center; overflow: hidden;">
                                @php 
                                    $pImg = isset($item['image']) && Str::startsWith($item['image'], ['http://', 'https://']) 
                                            ? $item['image'] 
                                            : (isset($item['image']) ? asset('images/'.$item['image']) : ''); 
                                @endphp
                                @if($pImg)
                                    <img src="{{ $pImg }}" alt="Product" style="max-width:100%; max-height:100%; object-fit: contain;">
                                @else
                                    <i class="fa-solid fa-image" style="color: #cbd5e1; font-size: 24px;"></i>
                                @endif
                            </div>
                            <span style="font-weight: 500; color: var(--text-main);">{{ $item['name'] }}</span>
                        </td>
                        <td style="padding: 15px 10px; font-weight: 600; color: var(--text-main);">{{ number_format($item['price'], 0, ',', '.') }}đ</td>
                        <td style="padding: 15px 10px; text-align:center;">
                            <!-- Update Quantity Form -->
                            <form action="{{ route('cart.update', $id) }}" method="POST" style="display:flex; align-items:center; justify-content:center; gap: 5px;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 60px; padding: 6px; border: 1px solid var(--border-color); border-radius: 4px; text-align: center; outline: none;">
                                <button type="submit" style="background:var(--pv-blue); color:#fff; border:none; padding:7px 10px; border-radius:4px; cursor:pointer;" title="Cập nhật"><i class="fa-solid fa-rotate"></i></button>
                            </form>
                        </td>
                        <td style="padding: 15px 10px; font-weight: 600; color: var(--pv-blue);">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ</td>
                        <td style="padding: 15px 10px; text-align: right;">
                            <a href="{{ route('cart.remove', $id) }}" style="color: var(--pv-red); font-size: 18px;" onclick="return confirm('Bạn muốn xóa sản phẩm này?');"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="{{ route('home') }}" style="color: var(--pv-blue); text-decoration: none; font-weight: 500;"><i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i> Tiếp tục mua hàng</a>
            </div>
        </div>

        <!-- Order Summary -->
        <div style="flex: 1; background: #fff; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: var(--shadow-pv); padding: 25px;">
            <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--text-main);">Tóm Tắt Đơn Hàng</h3>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text-muted);">
                <span>Tạm tính</span>
                <span style="font-weight: 600; color: var(--text-main);">{{ number_format($total, 0, ',', '.') }}đ</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px; color: var(--text-muted); border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
                <span>Phí vận chuyển</span>
                <span style="color: var(--text-main); font-weight: 500;">+ {{ number_format($shipping_fee, 0, ',', '.') }}đ</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                <span style="font-weight: 500; font-size: 16px;">Tổng cộng</span>
                <span style="font-weight: 700; font-size: 22px; color: var(--pv-red);">{{ number_format($total + $shipping_fee, 0, ',', '.') }}đ</span>
            </div>

            <a href="{{ route('checkout.index') }}" style="display: block; width: 100%; background: var(--pv-red); color: #fff; padding: 14px; text-align: center; border-radius: 4px; font-weight: 600; text-decoration: none; transition: 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">TIẾN HÀNH THANH TOÁN</a>
        </div>
    </div>
    @else
    <div style="background: #fff; border: 1px dashed var(--border-color); padding: 60px; text-align: center; border-radius: 8px;">
        <i class="fa-solid fa-cart-shopping" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
        <h3 style="margin-bottom: 15px;">Giỏ hàng trống</h3>
        <p style="color: var(--text-muted); margin-bottom: 25px;">Hãy tham quan cửa hàng và chọn cho mình các sản phẩm ưng ý nhé!</p>
        <a href="{{ route('home') }}" style="background: var(--pv-blue); color: #fff; padding: 12px 30px; border-radius: 4px; text-decoration: none; font-weight: 500;">Mua Sắm Ngay</a>
    </div>
    @endif
</div>
@endsection
