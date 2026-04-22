@extends('banhang.layout.master')
@section('content')
	<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Đặt hàng</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb">
					<a href="{{route('trang-chu')}}">Trang chủ</a> / <span>Đặt hàng</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>

	<div class="container">
		<div id="content">

			{{-- Flash messages --}}
			@if(Session::has('success'))
				<div class="alert alert-success alert-dismissible" style="margin-top:15px;">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<i class="fa fa-check-circle"></i> {{Session::get('success')}}
				</div>
			@endif
			@if(Session::has('error'))
				<div class="alert alert-danger alert-dismissible" style="margin-top:15px;">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					<i class="fa fa-exclamation-circle"></i> {{Session::get('error')}}
				</div>
			@endif

			<form action="{{route('post-dat-hang')}}" method="POST" class="beta-form-checkout">
				{{ csrf_field() }}
				<div class="row">
					{{-- Cột trái: form thông tin --}}
					<div class="col-sm-6">
						<h4>Thông tin giao hàng</h4>
						<div class="space20">&nbsp;</div>

						@if($errors->any())
							<div class="alert alert-danger">
								<ul style="margin:0;padding-left:20px;">
									@foreach($errors->all() as $err)
										<li>{{$err}}</li>
									@endforeach
								</ul>
							</div>
						@endif

						<div class="form-block">
							<label for="name">Họ tên <span style="color:red">*</span></label>
							<input type="text" id="name" name="name" value="{{Auth::check() ? Auth::user()->full_name : old('name')}}" placeholder="Nhập họ tên" required>
						</div>
						<div class="form-block">
							<label>Giới tính</label>
							<input type="radio" class="input-radio" name="gender" value="nam" checked style="width:auto;margin-right:5px;">
							<span style="margin-right:15px;">Nam</span>
							<input type="radio" class="input-radio" name="gender" value="nu" style="width:auto;margin-right:5px;">
							<span>Nữ</span>
						</div>
						<div class="form-block">
							<label for="email">Email <span style="color:red">*</span></label>
							<input type="email" id="email" name="email" value="{{Auth::check() ? Auth::user()->email : old('email')}}" placeholder="example@gmail.com" required>
						</div>
						<div class="form-block">
							<label for="address">Địa chỉ <span style="color:red">*</span></label>
							<input type="text" id="address" name="address" value="{{Auth::check() ? Auth::user()->address : old('address')}}" placeholder="Địa chỉ giao hàng" required>
						</div>
						<div class="form-block">
							<label for="phone">Điện thoại <span style="color:red">*</span></label>
							<input type="text" id="phone" name="phone" value="{{Auth::check() ? Auth::user()->phone : old('phone')}}" placeholder="Số điện thoại" required>
						</div>
						<div class="form-block">
							<label for="notes">Ghi chú</label>
							<textarea id="notes" name="notes" placeholder="Ghi chú thêm về đơn hàng...">{{old('notes')}}</textarea>
						</div>
					</div>

					{{-- Cột phải: đơn hàng --}}
					<div class="col-sm-6">
						<div class="your-order">
							<div class="your-order-head"><h5>Đơn hàng của bạn</h5></div>
							<div class="your-order-body" style="padding: 0 10px;">

								{{-- Danh sách sản phẩm --}}
								@foreach($cart->items as $id => $detail)
								<div class="your-order-item">
									<div>
										<div class="media">
											<img width="25%" src="{{asset('source/source/image/product/'.$detail['item']->image)}}" alt="{{ $detail['item']->name }}" class="pull-left" style="object-fit:cover;max-height:80px;">
											<div class="media-body">
												<p class="font-large"><strong>{{$detail['item']->name}}</strong></p>
												<span class="color-gray your-order-info">Số lượng: 
													<a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] - 1])}}" class="btn btn-xs btn-default"><i class="fa fa-minus"></i></a>
													<span style="margin:0 5px; font-weight:bold;">{{$detail['qty']}}</span>
													<a href="{{route('cap-nhat-gio-hang', [$id, $detail['qty'] + 1])}}" class="btn btn-xs btn-default"><i class="fa fa-plus"></i></a>
												</span><br>
												<span class="color-gray your-order-info">
													Đơn giá:
													@if($detail['item']->promotion_price != 0)
														<span style="text-decoration:line-through;color:#999;">{{number_format($detail['item']->unit_price)}}đ</span>
														<strong style="color:#c0392b;">{{number_format($detail['item']->promotion_price)}}đ</strong>
													@else
														<strong>{{number_format($detail['item']->unit_price)}}đ</strong>
													@endif
												</span><br>
												<span class="color-gray your-order-info">Thành tiền: <strong>{{number_format($detail['price'])}}đ</strong></span>
											</div>
										</div>
										<a href="{{route('xoa-san-pham', $id)}}" class="btn btn-xs btn-danger" style="margin-top:5px;">
											<i class="fa fa-trash"></i> Xóa
										</a>
									</div>
									<div class="clearfix"></div>
								</div>
								<hr style="margin:8px 0;">
								@endforeach

								{{-- Tổng tiền --}}
								<div class="your-order-item">
									<div class="pull-left"><p class="your-order-f18"><strong>Tổng tiền:</strong></p></div>
									<div class="pull-right"><h5 class="color-black" style="color:#c0392b;font-weight:bold;">{{number_format($cart->totalPrice)}}đ</h5></div>
									<div class="clearfix"></div>
								</div>
							</div>

							{{-- Hình thức thanh toán --}}
							<div class="your-order-head"><h5>Hình thức thanh toán</h5></div>
							<div class="your-order-body">
								<ul class="payment_methods methods">
									<li class="payment_method_bacs">
										<input id="payment_cod" type="radio" class="input-radio" name="payment_method" value="COD" checked>
										<label for="payment_cod">Thanh toán khi nhận hàng (COD)</label>
										<div class="payment_box payment_method_bacs" style="display:block;padding:8px;background:#f9f9f9;border-radius:4px;margin-top:5px;font-size:13px;">
											Cửa hàng sẽ giao hàng đến địa chỉ của bạn, bạn thanh toán cho nhân viên giao hàng.
										</div>
									</li>
									<li class="payment_method_cheque" style="margin-top:10px;">
										<input id="payment_atm" type="radio" class="input-radio" name="payment_method" value="ATM">
										<label for="payment_atm">Chuyển khoản ngân hàng</label>
										<div class="payment_box payment_method_cheque" style="display:none;padding:8px;background:#f9f9f9;border-radius:4px;margin-top:5px;font-size:13px;">
											Chuyển tiền đến tài khoản:<br>
											- Số TK: <strong>123 456 789</strong><br>
											- Chủ TK: <strong>Nguyễn A</strong><br>
											- Ngân hàng: <strong>ACB, Chi nhánh TPHCM</strong>
										</div>
									</li>
								</ul>
							</div>

							<div class="text-center" style="margin-top:15px;">
								<button type="submit" class="beta-btn primary">
									<i class="fa fa-check"></i> Xác nhận đặt hàng <i class="fa fa-chevron-right"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
			</form>

		</div>
	</div>

    <script>
    $(document).ready(function() {
        // Hiển/ẩn thông tin thanh toán (override existing scripts if any)
        $('input[name=payment_method]').change(function() {
            $('.payment_box').hide();
            if($(this).val() === 'ATM') {
                $('.payment_method_cheque').show();
            } else {
                $('.payment_method_bacs').show();
            }
        });
    });
    </script>
@endsection