@extends('admin.layout.master')
@section('title', 'Sửa loại sản phẩm')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Loại sản phẩm
            <small>Chỉnh sửa</small>
        </h1>
    </div>
    <!-- /.col-lg-12 -->
    <div class="col-lg-7" style="padding-bottom:120px">
        @if(count($errors) > 0)
            <div class="alert alert-danger">
                @foreach($errors->all() as $err)
                    {{$err}}<br>
                @endforeach
            </div>
        @endif
        <form action="{{route('typeproduct.update', $type->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Tên loại sản phẩm</label>
                <input class="form-control" name="name" placeholder="Nhập tên loại sản phẩm" value="{{$type->name}}" required />
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea class="form-control" rows="3" name="description" required>{{$type->description}}</textarea>
            </div>
            <div class="form-group">
                <label>Hình ảnh (Để trống nếu không muốn thay đổi)</label>
                <input type="file" name="image" class="form-control">
                <p style="margin-top:10px;">Hình ảnh hiện tại:</p>
                <img src="{{asset('source/source/image/product/'.$type->image)}}" width="150px">
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <button type="reset" class="btn btn-default">Làm mới</button>
        </form>
    </div>
</div>
@endsection
