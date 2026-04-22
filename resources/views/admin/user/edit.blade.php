@extends('admin.layout.master')
@section('title', 'Sửa người dùng')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Người dùng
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
        <form action="{{route('user.update', $user->id)}}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Họ tên</label>
                <input class="form-control" name="full_name" value="{{$user->full_name}}" required />
            </div>
            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="email" value="{{$user->email}}" disabled />
                <p class="help-block">Email không được phép thay đổi.</p>
            </div>
            <div class="form-group">
                <label>Mật khẩu (Để trống nếu không muốn thay đổi)</label>
                <input class="form-control" type="password" name="password" placeholder="Mật khẩu mới" />
            </div>
            <div class="form-group">
                <label>Số điện thoại</label>
                <input class="form-control" name="phone" value="{{$user->phone}}" />
            </div>
            <div class="form-group">
                <label>Địa chỉ</label>
                <input class="form-control" name="address" value="{{$user->address}}" />
            </div>
            <div class="form-group">
                <label>Quyền hạn</label>
                <label class="radio-inline">
                    <input name="role" value="0" {{$user->role == 0 ? 'checked' : ''}} type="radio">Khách hàng
                </label>
                <label class="radio-inline">
                    <input name="role" value="1" {{$user->role == 1 ? 'checked' : ''}} type="radio">Admin
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <button type="reset" class="btn btn-default">Làm mới</button>
        </form>
    </div>
</div>
@endsection
