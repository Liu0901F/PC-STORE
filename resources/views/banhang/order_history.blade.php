@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left"><h6 class="inner-title">Lịch sử mua hàng</h6></div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('trang-chu')}}">Home</a> / <span>Lịch sử đơn hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content">
        <table class="table table-bordered table-striped" style="margin-top:30px">
            <thead style="background:#0277b8; color:white">
                <tr align="center">
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $bill)
                <tr>
                    <td align="center">#{{$bill->id}}</td>
                    <td align="center">{{$bill->date_order}}</td>
                    <td>
                        <ul>
                            @foreach($bill->bill_detail as $detail)
                            <li>{{$detail->product->name ?? 'N/A'}} x {{$detail->quantity}}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td align="center" style="color:red"><strong>{{number_format($bill->total)}} đ</strong></td>
                    <td align="center">{{$bill->payment}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
