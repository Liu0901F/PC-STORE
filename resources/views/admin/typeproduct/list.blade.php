@extends('admin.layout.master')
@section('title', 'Danh sách loại sản phẩm')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Loại sản phẩm
            <small>Danh sách</small>
        </h1>
    </div>
    <!-- /.col-lg-12 -->
    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
            <tr align="center">
                <th>ID</th>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Hình ảnh</th>
                <th>Xóa</th>
                <th>Sửa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($types as $type)
            <tr class="odd gradeX" align="center">
                <td>{{$type->id}}</td>
                <td>{{$type->name}}</td>
                <td>{{$type->description}}</td>
                <td><img src="{{asset('source/source/image/product/'.$type->image)}}" width="100px"></td>
                <td class="center">
                    <form action="{{route('typeproduct.destroy', $type->id)}}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o fa-fw"></i> Delete</button>
                    </form>
                </td>
                <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{{route('typeproduct.edit', $type->id)}}">Edit</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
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
