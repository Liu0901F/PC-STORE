@extends('banhang.layout.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Chi tiết sản phẩm</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{route('trang-chu')}}">Trang chủ</a> / <span>{{$sanpham->name}}</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">
			<div class="row">
				<div class="col-sm-9">

					<!-- Flash messages -->
				@if(Session::has('success'))
					<div class="alert alert-success alert-dismissible" role="alert" style="margin-bottom:15px;">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<i class="fa fa-check-circle"></i> {{Session::get('success')}}
					</div>
				@endif
				@if(Session::has('error'))
					<div class="alert alert-danger alert-dismissible" role="alert" style="margin-bottom:15px;">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<i class="fa fa-exclamation-circle"></i> {{Session::get('error')}}
					</div>
				@endif

				<!-- ===== THÔNG TIN SẢN PHẨM ===== -->
					<div class="row">
						<div class="col-sm-5">
							<img src="{{asset('source/source/image/product/'.$sanpham->image)}}" alt="{{$sanpham->name}}" class="img-responsive" style="width:100%; border: 1px solid #eee;">
						</div>
						<div class="col-sm-7">
							<div class="single-item-body">
								<p class="single-item-title" style="font-size: 22px; font-weight: bold;">{{$sanpham->name}}</p>
								<p class="single-item-price" style="font-size: 20px;">
									@if($sanpham->promotion_price != 0)
										<span class="flash-del">{{number_format($sanpham->unit_price)}} đồng</span>
										<span class="flash-sale">{{number_format($sanpham->promotion_price)}} đồng</span>
									@else
										<span class="flash-sale">{{number_format($sanpham->unit_price)}} đồng</span>
									@endif
								</p>
							</div>

							<div class="clearfix"></div>
							<div class="space20">&nbsp;</div>

							<div class="single-item-desc">
								<p>{{$sanpham->description}}</p>
							</div>
							<div class="space20">&nbsp;</div>

							<p><strong>Tùy chọn:</strong></p>
							<form method="POST" action="{{route('them-vao-gio', $sanpham->id)}}" id="form-add-to-cart">
								{{ csrf_field() }}
								<input type="hidden" name="product_id" value="{{$sanpham->id}}">
								<div class="single-item-options">
									<select class="wc-select" name="size">
										<option value="">-- Kích cỡ --</option>
										<option value="XS">XS</option>
										<option value="S">S</option>
										<option value="M">M</option>
										<option value="L">L</option>
										<option value="XL">XL</option>
									</select>
									<select class="wc-select" name="color">
										<option value="">-- Màu sắc --</option>
										<option value="Red">Đỏ</option>
										<option value="Green">Xanh lá</option>
										<option value="Yellow">Vàng</option>
										<option value="Black">Đen</option>
										<option value="White">Trắng</option>
									</select>
									<select class="wc-select" name="qty">
										<option value="1">1</option>
										<option value="2">2</option>
										<option value="3">3</option>
										<option value="4">4</option>
										<option value="5">5</option>
									</select>
									<button type="submit" class="beta-btn primary" style="margin-top: 5px;">
										<i class="fa fa-shopping-cart"></i> Thêm vào giỏ
									</button>
									<div class="clearfix"></div>
								</div>
							</form>

							<div class="space20">&nbsp;</div>
							<div style="border-top: 1px solid #eee; padding-top: 15px;">
								<p><i class="fa fa-tag"></i> <strong>Mã sản phẩm:</strong> SP-{{str_pad($sanpham->id, 4, '0', STR_PAD_LEFT)}}</p>
								@if($sanpham->promotion_price != 0)
									<p><i class="fa fa-percent"></i> <strong>Trạng thái:</strong> <span class="label label-danger">Đang khuyến mãi</span></p>
								@else
									<p><i class="fa fa-check-circle"></i> <strong>Trạng thái:</strong> <span class="label label-success">Còn hàng</span></p>
								@endif
							</div>
						</div>
					</div>
					<!-- ===== KẾT THÚC THÔNG TIN SẢN PHẨM ===== -->

					<div class="space40">&nbsp;</div>

					<!-- ===== TABS MÔ TẢ & ĐÁNH GIÁ ===== -->
					<div class="woocommerce-tabs">
						<ul class="tabs">
							<li class="active"><a href="#tab-description" data-toggle="tab">Mô tả sản phẩm</a></li>
							<li><a href="#tab-reviews" data-toggle="tab">Đánh giá (0)</a></li>
						</ul>

						<div class="tab-content">
							<div class="panel tab-pane active" id="tab-description">
								<p>{{$sanpham->description}}</p>
								<p>Sản phẩm được nhập khẩu chính hãng, đảm bảo chất lượng. Chúng tôi cam kết hoàn tiền 100% nếu sản phẩm không đúng mô tả.</p>
							</div>
							<div class="panel tab-pane" id="tab-reviews">
								<p>Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>
								<form action="#" method="POST" style="margin-top: 15px;">
									{{ csrf_field() }}
									<div class="form-group">
										<label>Họ tên:</label>
										<input type="text" class="form-control" name="reviewer_name" placeholder="Nhập họ tên của bạn">
									</div>
									<div class="form-group">
										<label>Nội dung đánh giá:</label>
										<textarea class="form-control" name="review_body" rows="4" placeholder="Nhập nội dung đánh giá..."></textarea>
									</div>
									<button type="submit" class="beta-btn primary">Gửi đánh giá <i class="fa fa-chevron-right"></i></button>
								</form>
							</div>
						</div>
					</div>
					<!-- ===== KẾT THÚC TABS ===== -->

					<div class="space50">&nbsp;</div>

					<!-- ===== SẢN PHẨM TƯƠNG TỰ ===== -->
					<div class="beta-products-list">
						<h4>Sản phẩm liên quan</h4>
						<div class="row">
							@forelse($sp_tuongtu as $sp)
								@if($sp->id != $sanpham->id)
								<div class="col-sm-4">
									<div class="single-item">
										@if($sp->promotion_price != 0)
											<div class="ribbon-wrapper"><div class="ribbon sale">Sale</div></div>
										@endif
										<div class="single-item-header">
											<a href="{{route('chitietsanpham', $sp->id)}}">
												<img src="{{asset('source/source/image/product/'.$sp->image)}}" alt="{{$sp->name}}" height="220px" style="width:100%; object-fit:cover;">
											</a>
										</div>
										<div class="single-item-body">
											<p class="single-item-title">{{$sp->name}}</p>
											<p class="single-item-price">
												@if($sp->promotion_price != 0)
													<span class="flash-del">{{number_format($sp->unit_price)}} đồng</span>
													<span class="flash-sale">{{number_format($sp->promotion_price)}} đồng</span>
												@else
													<span class="flash-sale">{{number_format($sp->unit_price)}} đồng</span>
												@endif
											</p>
										</div>
										<div class="single-item-caption">
											<form method="POST" action="{{route('them-vao-gio', $sp->id)}}" style="display:inline;float:left;">
												{{ csrf_field() }}
												<input type="hidden" name="qty" value="1">
												<button type="submit" class="add-to-cart" title="Thêm vào giỏ"><i class="fa fa-shopping-cart"></i></button>
											</form>
											<a class="beta-btn primary" href="{{route('chitietsanpham', $sp->id)}}">Chi tiết <i class="fa fa-chevron-right"></i></a>
											<div class="clearfix"></div>
										</div>
									</div>
								</div>
								@endif
							@empty
								<div class="col-sm-12">
									<p>Không có sản phẩm liên quan.</p>
								</div>
							@endforelse
						</div>
					</div> <!-- .beta-products-list -->

				</div> <!-- col-sm-9 -->

				<!-- ===== SIDEBAR ===== -->
				<div class="col-sm-3 aside">

					<!-- Sản phẩm mới -->
					<div class="widget">
						<h3 class="widget-title">Sản phẩm mới</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
								@forelse($new_product as $new)
								<div class="media beta-sales-item">
									<a class="pull-left" href="{{route('chitietsanpham', $new->id)}}">
										<img src="{{asset('source/source/image/product/'.$new->image)}}" alt="{{$new->name}}" style="width:60px; height:60px; object-fit:cover;">
									</a>
									<div class="media-body">
										<a href="{{route('chitietsanpham', $new->id)}}" style="color: #333;">{{$new->name}}</a>
										<span class="beta-sales-price">
											@if($new->promotion_price != 0)
												{{number_format($new->promotion_price)}} đồng
											@else
												{{number_format($new->unit_price)}} đồng
											@endif
										</span>
									</div>
								</div>
								@empty
									<p>Không có sản phẩm mới.</p>
								@endforelse
							</div>
						</div>
					</div> <!-- new products widget -->

					<!-- Liên hệ nhanh -->
					<div class="widget">
						<h3 class="widget-title">Hỗ trợ khách hàng</h3>
						<div class="widget-body">
							<p><i class="fa fa-phone"></i> Hotline: <strong>0163 296 7751</strong></p>
							<p><i class="fa fa-envelope"></i> Email: <strong>support@shop.com</strong></p>
							<p><i class="fa fa-clock-o"></i> Thứ 2 - Thứ 7: <strong>8:00 - 21:00</strong></p>
						</div>
					</div>

				</div> <!-- col-sm-3 -->

			</div> <!-- .row -->
		</div> <!-- #content -->
	</div> <!-- .container -->
@endsection
