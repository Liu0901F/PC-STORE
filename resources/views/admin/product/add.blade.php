@extends('admin.layout.master')
@section('title', 'Thêm sản phẩm')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Sản phẩm
            <small>Thêm mới</small>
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
        <form action="{{route('product.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input class="form-control" name="name" placeholder="Nhập tên sản phẩm" required />
            </div>
            <div class="form-group">
                <label>Loại sản phẩm</label>
                <select class="form-control" name="id_type" required>
                    <option value="">-- Chọn loại sản phẩm --</option>
                    @foreach($types as $type)
                        <option value="{{$type->id}}">{{$type->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Giá gốc</label>
                <input class="form-control" name="unit_price" type="number" placeholder="Nhập giá gốc" required />
            </div>
            <div class="form-group">
                <label>Giá khuyến mãi</label>
                <input class="form-control" name="promotion_price" type="number" placeholder="Nhập giá khuyến mãi" />
            </div>
            <div class="form-group">
                <label>Đơn vị</label>
                <input class="form-control" name="unit" placeholder="Nhập đơn vị (ví dụ: cái, hộp)" required />
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea class="form-control" rows="3" name="description"></textarea>
            </div>
            <div class="form-group">
                <label>Hình ảnh</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Sản phẩm mới</label>
                <label class="radio-inline">
                    <input name="new" value="1" checked="" type="radio">Có
                </label>
                <label class="radio-inline">
                    <input name="new" value="0" type="radio">Không
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Thêm mới</button>
            <button type="reset" class="btn btn-default">Làm mới</button>
        </form>
    </div>
</div>
@endsection
