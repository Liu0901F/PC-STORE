@extends('admin.layout.master')
@section('title', 'Chi tiết đơn hàng')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Chi tiết đơn hàng #{{$order->id}}</h1>
    </div>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">Thông tin khách hàng</div>
            <div class="panel-body">
                <p><strong>Họ tên:</strong> {{$order->customer->name}}</p>
                <p><strong>Địa chỉ:</strong> {{$order->customer->address}}</p>
                <p><strong>Điện thoại:</strong> {{$order->customer->phone_number}}</p>
            </div>
        </div>
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr align="center">
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->bill_detail as $detail)
                <tr align="center">
                    <td>{{$detail->product->name ?? 'Sản phẩm đã xóa'}}</td>
                    <td>{{$detail->quantity}}</td>
                    <td>{{number_format($detail->unit_price)}} đ</td>
                    <td>{{number_format($detail->quantity * $detail->unit_price)}} đ</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" align="right"><strong>Tổng tiền:</strong></td>
                    <td align="center"><strong>{{number_format($order->total)}} đ</strong></td>
                </tr>
            </tbody>
        </table>
        <a href="{{route('order.index')}}" class="btn btn-default">Quay lại</a>
    </div>
</div>
@endsection
