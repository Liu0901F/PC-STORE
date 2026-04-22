@extends('admin.layout.master')
@section('title', 'Danh sách sản phẩm')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Sản phẩm
            <small>Danh sách</small>
        </h1>
    </div>
    <!-- /.col-lg-12 -->
    <div class="col-lg-12">
        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
            <thead>
                <tr align="center">
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Loại</th>
                    <th>Giá gốc</th>
                    <th>Khuyến mãi</th>
                    <th>Hình ảnh</th>
                    <th>Đơn vị</th>
                    <th>Mới</th>
                    <th>Xóa</th>
                    <th>Sửa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="odd gradeX" align="center">
                    <td>{{$product->id}}</td>
                    <td>{{$product->name}}</td>
                    <td>{{$product->type_products->name}}</td>
                    <td>{{number_format($product->unit_price)}}</td>
                    <td>{{number_format($product->promotion_price)}}</td>
                    <td><img src="{{asset('source/source/image/product/'.$product->image)}}" height="50px"></td>
                    <td>{{$product->unit}}</td>
                    <td>{{$product->new == 1 ? 'Yes' : 'No'}}</td>
                    <td class="center">
                        <form action="{{route('product.destroy', $product->id)}}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o fa-fw"></i> Delete</button>
                        </form>
                    </td>
                    <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{route('product.edit', $product->id)}}">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $('#dataTables-example').DataTable({
        responsive: true
    });
});
</script>
@endsection
