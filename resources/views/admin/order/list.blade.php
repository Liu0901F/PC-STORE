@extends('admin.layout.master')
@section('title', 'Danh sách đơn hàng')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Đơn hàng
            <small>Danh sách</small>
        </h1>
    </div>
    <div class="col-lg-12">
        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
            <thead>
                <tr align="center">
                    <th>ID</th>
                    <th>Tên khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Ghi chú</th>
                    <th>Chi tiết</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr class="odd gradeX" align="center">
                    <td>{{$order->id}}</td>
                    <td>{{$order->customer->name ?? 'N/A'}}</td>
                    <td>{{$order->date_order}}</td>
                    <td>{{number_format($order->total)}} đ</td>
                    <td>{{$order->payment}}</td>
                    <td>{{$order->note}}</td>
                    <td class="center"><i class="fa fa-info-circle fa-fw"></i> <a href="{{route('order.show', $order->id)}}">Xem</a></td>
                    <td class="center">
                        <form action="{{route('order.destroy', $order->id)}}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o fa-fw"></i> Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
