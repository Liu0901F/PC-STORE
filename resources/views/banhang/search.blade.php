@extends('banhang.layout.master')
@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left"><h6 class="inner-title">Tìm kiếm</h6></div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="{{route('trang-chu')}}">Home</a> / <span>Kết quả tìm kiếm</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="beta-products-list">
                        <h4>Sản phẩm tìm thấy</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{count($product)}} sản phẩm</p>
                            <div class="clearfix"></div>
                        </div>
                        <div class="row">
                            @foreach($product as $sp)
                            <div class="col-sm-3" style="margin-bottom:30px">
                                <div class="single-item">
                                    <div class="single-item-header">
                                        <a href="{{route('chitietsanpham', $sp->id)}}"><img src="{{asset('source/source/image/product/'.$sp->image)}}" alt="" height="250px"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{$sp->name}}</p>
                                        <p class="single-item-price" style="font-size:16px">
                                            <span>{{number_format($sp->unit_price)}} đ</span>
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <form action="{{route('them-vao-gio', $sp->id)}}" method="POST" style="display:inline">
                                            @csrf
                                            <button type="submit" class="add-to-cart pull-left" style="border:none; background:none;"><i class="fa fa-shopping-cart"></i></button>
                                        </form>
                                        <a class="beta-btn primary" href="{{route('chitietsanpham', $sp->id)}}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
