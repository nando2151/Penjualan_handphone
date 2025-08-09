<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/all.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/bootstrap-grid.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/bootstrap-grid.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/bootstrap.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/fontawesome.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('asset/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('asset/style.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">
    <title>RN Phone Official</title>
</head>
<body>
	
<div class="wrapper-header">
        <div class="container">
            <div class="row">
                <div class="col-md-2">
                    <div class="logo">
                        <img src="img/logo.png" class="rounded-circle">
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="top-menu">
                        <ul class="nav">
                            <li class="nav-item">
                                <a href="{{url('/')}}" class="nav-link active">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('about')}}" class="nav-link active">Tentang Kami</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('shop')}}" class="nav-link active">Produk</a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="{{url('order')}}" class="nav-link active">Tabel Pemesanan</a>
                            </li> -->
                            <li class="nav-item">
                                <a href="{{url('contact')}}" class="nav-link active">Form Pemesanan</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @yield('content')
    <!-- section-contact -->
	<section class="contact">
		<div class="contact-info">
			<div class="first-info">
				<img src="img/logo.png" alt="">

				<p>Keling Ngancar Rt 04 Rw 05 Keling Jepara</p>
				<p>083108452801</p>
				<p>nando@gmail.com</p>

				<div class="social">
					<a href="#"><i></i></a>
					<a href="#"><i></i></a>
					<a href="#"><i></i></a>
					<a href="#"><i></i></a>
					<a href="#"><i></i></a>
				</div>
			</div>

			<div class="second-info">
				<h4>Support</h4>
				<p>Beranda</p>
				<p>Tentang Kami</p>
				<p>Produk</p>
				<p>Tabel Pemesanan</p>
				<p>Form Pemesanan</p>
			</div>
			<div class="third-info">
				<h4>Shop</h4>
				<p>Belanja</p>
				<p>Discount</p>
				<p>Furniture</p>
			</div>
			<div class="fourth-info">
				<h4>Company</h4>
				<p>About</p>
				<p>Blog</p>
				<p>Affiliate</p>
				<p>Login</p>
			</div>
			<div class="five">
				<h4>Subscribe</h4>
				<p>Recive Updates, Hot Deals, Discount Sent Straight In Your Inbox Daily</p>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod</p>
				<p>Recive Updates, Hot Deals, Discount Sent Straight In Your Inbox Daily</p>
		</div>
	</section>
</body>
<script src="{{asset('asset/vendors/jquery/dist/jquery.min.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/all.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/all.min.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/bootstrap.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/bootstrap.min.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/fontawesome.js')}}"></script>
<script type="text/javascript" src="{{asset('asset/js/fontawesome.min.js')}}"></script>
</html>
@stack('bottom')