@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Giỏ hàng của bạn</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('trang-chu')}}">Trang chủ</a> / <span>Giỏ hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="table-responsive">
            <!-- Shop Products Table -->
            <table class="shop_table beta-shopping-cart-table" cellspacing="0" style="width:100%">
                <thead>
                    <tr>
                        <th class="product-name">Sản phẩm</th>
                        <th class="product-price">Giá</th>
                        <th class="product-quantity">Số lượng</th>
                        <th class="product-subtotal">Thành tiền</th>
                        <th class="product-remove">Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart->items as $id => $detail)
                    <tr class="cart_item">
                        <td class="product-name">
                            <div class="media">
                                <img class="pull-left" src="{{asset('source/source/image/product/'.$detail['item']->image)}}" alt="" width="100px">
                                <div class="media-body">
                                    <p class="font-large" style="font-weight:bold; margin-top:20px;">{{$detail['item']->name}}</p>
                                </div>
                            </div>
                        </td>

                        <td class="product-price">
                            <span class="amount">
                                @if($detail['item']->promotion_price != 0)
                                    {{number_format($detail['item']->promotion_price)}} đ
                                @else
                                    {{number_format($detail['item']->unit_price)}} đ
                                @endif
                            </span>
                        </td>

                        <td class="product-quantity">
                            <div style="display: flex; align-items: center;">
                                <a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] - 1])}}" class="btn btn-sm btn-default">-</a>
                                <span style="margin: 0 15px; font-weight:bold;">{{$detail['qty']}}</span>
                                <a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] + 1])}}" class="btn btn-sm btn-default">+</a>
                            </div>
                        </td>

                        <td class="product-subtotal">
                            <span class="amount" style="font-weight:bold; color:#c0392b;">{{number_format($detail['price'])}} đ</span>
                        </td>

                        <td class="product-remove">
                            <a href="{{route('xoa-san-pham', $id)}}" class="remove" title="Remove this item"><i class="fa fa-trash-o" style="font-size:20px; color:red;"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <!-- End of Shop Products Table -->
        </div>

        <div class="cart-totals pull-right" style="margin-top:30px; background:#f5f5f5; padding:20px; border-radius:5px; min-width:300px;">
            <div class="cart-totals-row"><span style="font-size:1.2em;">Tạm tính:</span> <span style="font-size:1.5em; font-weight:bold; color:#c0392b; float:right;">{{number_format($cart->totalPrice)}} đ</span></div>
            <div class="space20">&nbsp;</div>
            <div class="cart-totals-row" style="text-align:center;">
                <a href="{{route('dat-hang')}}" class="beta-btn primary" style="width:100%; display:block; padding:15px; font-size:1.1em;">Tiến hành đặt hàng <i class="fa fa-chevron-right"></i></a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
