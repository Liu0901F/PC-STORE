<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laravel Cake Shop</title>
	<link href='http://fonts.googleapis.com/css?family=Dosis:300,400' rel='stylesheet' type='text/css'>
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{asset('source/source/assets/dest/css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{asset('source/source/assets/dest/vendors/colorbox/example3/colorbox.css')}}">
	<link rel="stylesheet" href="{{asset('source/source/assets/dest/rs-plugin/css/settings.css')}}">
	<link rel="stylesheet" href="{{asset('source/source/assets/dest/rs-plugin/css/responsive.css')}}">
	<link rel="stylesheet" title="style" href="{{asset('source/source/assets/dest/css/style.css')}}">
	<link rel="stylesheet" href="{{asset('source/source/assets/dest/css/animate.css')}}">
	<link rel="stylesheet" title="style" href="{{asset('source/source/assets/dest/css/huong-style.css')}}">
</head>
<body>

	<div id="header">
		<div class="header-top">
			<div class="container">
				<div class="pull-left auto-width-left">
					<ul class="top-menu menu-beta l-inline">
						<li><a href=""><i class="fa fa-home"></i> 90-92 Lê Thị Riêng, Bến Thành, Quận 1</a></li>
						<li><a href=""><i class="fa fa-phone"></i> 0163 296 7751</a></li>
					</ul>
				</div>
				<div class="pull-right auto-width-right">
					<ul class="top-details menu-beta l-inline">
						@if(Auth::check())
							<li><a href="#"><i class="fa fa-user"></i>Chào {{Auth::user()->full_name}}</a></li>
							@if(Auth::user()->role == 1)
								<li><a href="{{route('admin-dashboard')}}"><i class="fa fa-cog"></i> Quản trị</a></li>
							@endif
							<li><a href="{{route('logout')}}">Đăng xuất</a></li>
						@else
							<li><a href="{{route('signup')}}">Đăng ký</a></li>
							<li><a href="{{route('login')}}">Đăng nhập</a></li>
						@endif
					</ul>
				</div>
				<div class="clearfix"></div>
			</div> <!-- .container -->
		</div> <!-- .header-top -->
		<div class="header-body">
			<div class="container beta-relative">
				<div class="pull-left">
					<a href="{{route('trang-chu')}}" id="logo"><img src="{{asset('source/source/assets/dest/images/logo-cake.png')}}" width="200px" alt=""></a>
				</div>
				<div class="pull-right beta-components space-left ov">
					<div class="space10">&nbsp;</div>
					<div class="beta-comp">
						<form role="search" method="get" id="searchform" action="{{route('search')}}">
					        <input type="text" value="" name="key" id="s" placeholder="Nhập từ khóa..." />
					        <button class="fa fa-search" type="submit" id="searchsubmit"></button>
						</form>
					</div>

				<div class="beta-comp">
					<div class="cart">
						@php $cart = Session::get('cart'); @endphp
						<div class="beta-select">
							<i class="fa fa-shopping-cart"></i>
							@if($cart && $cart->totalQty > 0)
								Giỏ hàng ({{$cart->totalQty}}) <i class="fa fa-chevron-down"></i>
							@else
								Giỏ hàng (Trống) <i class="fa fa-chevron-down"></i>
							@endif
						</div>
						<div class="beta-dropdown cart-body">
							@if($cart && $cart->items)
								@foreach($cart->items as $id => $detail)
								<div class="cart-item">
									<a class="cart-item-delete" href="{{route('xoa-san-pham', $id)}}"><i class="fa fa-times"></i></a>
									<div class="media">
										<a class="pull-left" href="{{route('chitietsanpham', $id)}}">
											<img src="{{asset('source/source/image/product/'.$detail['item']->image)}}" style="width:50px;height:50px;object-fit:cover;">
										</a>
										<div class="media-body">
											<span class="cart-item-title">{{$detail['item']->name}}</span>
											<span class="cart-item-amount">{{$detail['qty']}} x <span>{{number_format($detail['item']->unit_price)}}đ</span></span>
										</div>
									</div>
								</div>
								@endforeach
							@else
								<div style="padding:10px;text-align:center;color:#999;">Giỏ hàng trống</div>
							@endif
							<div class="cart-caption">
								<div class="cart-total text-right">Tổng tiền: <span class="cart-total-value">{{$cart ? number_format($cart->totalPrice) : 0}}đ</span></div>
								<div class="clearfix"></div>
								<div class="center">
									<div class="space10">&nbsp;</div>
									<a href="{{route('gio-hang')}}" class="beta-btn primary text-center">Xem giỏ hàng <i class="fa fa-chevron-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
					</div>
				</div>
				<div class="clearfix"></div>
			</div> <!-- .container -->
		</div> <!-- .header-body -->
		<div class="header-bottom" style="background-color: #0277b8;">
			<div class="container">
				<a class="visible-xs beta-menu-toggle pull-right" href="#"><span class='beta-menu-toggle-text'>Menu</span> <i class="fa fa-bars"></i></a>
				<div class="visible-xs clearfix"></div>
				<nav class="main-menu">
					<ul class="l-inline ov">
						<li><a href="{{route('trang-chu')}}">Trang chủ</a></li>
						<li><a href="{{route('tatcasanpham')}}">Tất cả bánh</a></li>
						<li><a href="#">Loại sản phẩm</a>
							<ul class="sub-menu">
								@if(isset($type_product_header))
									@foreach($type_product_header as $tp)
									<li><a href="{{route('loaisanpham', $tp->id)}}">{{$tp->name}}</a></li>
									@endforeach
								@endif
							</ul>
						</li>
						<li><a href="{{route('gioithieu')}}">Giới thiệu</a></li>
						<li><a href="{{route('lienhe')}}">Liên hệ</a></li>
					</ul>
					<div class="clearfix"></div>
				</nav>
			</div> <!-- .container -->
		</div> <!-- .header-bottom -->
	</div> <!-- #header -->

	@yield('content')

	<div id="footer" class="color-div">
		<div class="container">
			<div class="row">
				<div class="col-sm-3">
					<div class="widget">
						<h4 class="widget-title">Instagram Feed</h4>
						<div id="beta-instagram-feed"><div></div></div>
					</div>
				</div>
				<div class="col-sm-2">
					<div class="widget">
						<h4 class="widget-title">Information</h4>
						<div>
							<ul>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Web Design</a></li>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Web development</a></li>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Marketing</a></li>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Tips</a></li>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Resources</a></li>
								<li><a href="#"><i class="fa fa-chevron-right"></i> Illustrations</a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-sm-4">
				 <div class="col-sm-10">
					<div class="widget">
						<h4 class="widget-title">Contact Us</h4>
						<div>
							<div class="contact-info">
								<i class="fa fa-map-marker"></i>
								<p>30 South Park Avenue San Francisco, CA 94108 Phone: +78 123 456 78</p>
								<p>Nemo enim ipsam voluptatem quia voluptas sit asnatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione.</p>
							</div>
						</div>
					</div>
				  </div>
				</div>
				<div class="col-sm-3">
					<div class="widget">
						<h4 class="widget-title">Newsletter Subscribe</h4>
						<form action="#" method="post">
							<input type="email" name="your_email">
							<button class="pull-right" type="submit">Subscribe <i class="fa fa-chevron-right"></i></button>
						</form>
					</div>
				</div>
			</div> <!-- .row -->
		</div> <!-- .container -->
	</div> <!-- #footer -->
	<div class="copyright">
		<div class="container">
			<p class="pull-left">Privacy policy. (&copy;) 2024</p>
			<p class="pull-right pay-options">
				<a href="#"><img src="{{asset('source/source/assets/dest/images/pay/master.jpg')}}" alt="" /></a>
				<a href="#"><img src="{{asset('source/source/assets/dest/images/pay/pay.jpg')}}" alt="" /></a>
				<a href="#"><img src="{{asset('source/source/assets/dest/images/pay/visa.jpg')}}" alt="" /></a>
				<a href="#"><img src="{{asset('source/source/assets/dest/images/pay/paypal.jpg')}}" alt="" /></a>
			</p>
			<div class="clearfix"></div>
		</div> <!-- .container -->
	</div> <!-- .copyright -->


	<!-- include js files -->
	<script src="{{asset('source/source/assets/dest/js/jquery.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/vendors/jqueryui/jquery-ui-1.10.4.custom.min.js')}}"></script>
	<script src="http://netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
	<script src="{{asset('source/source/assets/dest/vendors/bxslider/jquery.bxslider.min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/vendors/colorbox/jquery.colorbox-min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/vendors/animo/Animo.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/vendors/dug/dug.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/js/scripts.min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/rs-plugin/js/jquery.themepunch.tools.min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/rs-plugin/js/jquery.themepunch.revolution.min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/js/waypoints.min.js')}}"></script>
	<script src="{{asset('source/source/assets/dest/js/wow.min.js')}}"></script>
	<!--customjs-->
	<script src="{{asset('source/source/assets/dest/js/custom2.js')}}"></script>
	<script>
	$(document).ready(function($) {    
		$(window).scroll(function(){
			if($(this).scrollTop()>150){
			$(".header-bottom").addClass('fixNav')
			}else{
				$(".header-bottom").removeClass('fixNav')
			}}
		)
	})
	</script>
</body>
</html>
