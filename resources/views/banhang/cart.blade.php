@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left"><h6 class="inner-title">Giỏ hàng</h6></div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('trang-chu')}}">Home</a> / <span>Giỏ hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content">
        <div class="table-responsive">
            <table class="shop_table beta-shopping-cart-table" cellspacing="0" style="width:100%">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart->items as $id => $detail)
                    <tr class="cart_item">
                        <td>
                            <img src="{{asset('source/source/image/product/'.$detail['item']->image)}}" width="100px">
                            <strong>{{$detail['item']->name}}</strong>
                        </td>
                        <td>{{number_format($detail['item']->unit_price)}} đ</td>
                        <td>
                            <a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] - 1])}}" class="btn btn-sm btn-default">-</a>
                            <span style="margin:0 10px">{{$detail['qty']}}</span>
                            <a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] + 1])}}" class="btn btn-sm btn-default">+</a>
                        </td>
                        <td><strong>{{number_format($detail['price'])}} đ</strong></td>
                        <td><a href="{{route('xoa-san-pham', $id)}}"><i class="fa fa-trash-o" style="color:red"></i></a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="cart-totals pull-right" style="margin-top:30px; padding:20px; background:#f5f5f5">
            <div class="cart-totals-row"><span>Tạm tính:</span> <strong style="color:red; font-size:1.5em">{{number_format($cart->totalPrice)}} đ</strong></div>
            <div class="space20">&nbsp;</div>
            <a href="{{route('dat-hang')}}" class="beta-btn primary">Tiến hành đặt hàng</a>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
@endsection
