@extends('admin.layout.master')
@section('title', 'Sửa sản phẩm')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Sản phẩm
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
        <form action="{{route('product.update', $product->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input class="form-control" name="name" placeholder="Nhập tên sản phẩm" value="{{$product->name}}" required />
            </div>
            <div class="form-group">
                <label>Loại sản phẩm</label>
                <select class="form-control" name="id_type" required>
                    @foreach($types as $type)
                        <option value="{{$type->id}}" {{$product->id_type == $type->id ? 'selected' : ''}}>{{$type->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Giá gốc</label>
                <input class="form-control" name="unit_price" type="number" value="{{$product->unit_price}}" required />
            </div>
            <div class="form-group">
                <label>Giá khuyến mãi</label>
                <input class="form-control" name="promotion_price" type="number" value="{{$product->promotion_price}}" />
            </div>
            <div class="form-group">
                <label>Đơn vị</label>
                <input class="form-control" name="unit" value="{{$product->unit}}" required />
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea class="form-control" rows="3" name="description">{{$product->description}}</textarea>
            </div>
            <div class="form-group">
                <label>Hình ảnh (Để trống nếu không muốn thay đổi)</label>
                <input type="file" name="image" class="form-control">
                <p style="margin-top:10px;">Hình ảnh hiện tại:</p>
                <img src="{{asset('source/source/image/product/'.$product->image)}}" width="150px">
            </div>
            <div class="form-group">
                <label>Sản phẩm mới</label>
                <label class="radio-inline">
                    <input name="new" value="1" {{$product->new == 1 ? 'checked' : ''}} type="radio">Có
                </label>
                <label class="radio-inline">
                    <input name="new" value="0" {{$product->new == 0 ? 'checked' : ''}} type="radio">Không
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <button type="reset" class="btn btn-default">Làm mới</button>
        </form>
    </div>
</div>
@endsection
