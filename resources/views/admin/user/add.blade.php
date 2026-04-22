@extends('admin.layout.master')
@section('title', 'Thêm người dùng')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Người dùng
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
        <form action="{{route('user.store')}}" method="POST">
            @csrf
            <div class="form-group">
                <label>Họ tên</label>
                <input class="form-control" name="full_name" placeholder="Nhập họ tên" required />
            </div>
            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="email" placeholder="Nhập địa chỉ email" required />
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input class="form-control" type="password" name="password" placeholder="Nhập mật khẩu" required />
            </div>
            <div class="form-group">
                <label>Số điện thoại</label>
                <input class="form-control" name="phone" placeholder="Nhập số điện thoại" />
            </div>
            <div class="form-group">
                <label>Địa chỉ</label>
                <input class="form-control" name="address" placeholder="Nhập địa chỉ" />
            </div>
            <div class="form-group">
                <label>Quyền hạn</label>
                <label class="radio-inline">
                    <input name="role" value="0" checked="" type="radio">Khách hàng
                </label>
                <label class="radio-inline">
                    <input name="role" value="1" type="radio">Admin
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Thêm mới</button>
            <button type="reset" class="btn btn-default">Làm mới</button>
        </form>
    </div>
</div>
@endsection
