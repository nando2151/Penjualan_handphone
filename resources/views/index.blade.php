@extends('template.layout')
@section('title','Home')
@section('content')
<div class="wrapper-body">
        <div class="section-banner">
            <div class="judul">
                <h1>Selamat Datang!</h1>
                <h3>Di RN Phone Official</h3>
            </div>
        </div>
        <div class="section-content">
            <p class="best">Handphone Best Seller</p>
            <div class="row center">
                <div class="col-3">
                    <img src="img/note10.jpg" class="img">
                    <div class="title1">Redmi Note 10</div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                </div>  
                <div class="col-3">
                    <img src="img/9A.jpg" class="img">
                    <div class="title">Redmi 9A</div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                </div>
                <div class="col-3">
                    <img src="img/11Tpro.jpg" class="img">
                    <div class="title1">Redmi 11T pro</div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                </div>
                <div class="col-3">
                    <img src="img/12pro.jpg" class="img">
                    <div class="title">Redmi 12 pro</div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                </div>
            </div>
            <section class="client-reviews">
		<h3>Client Reviews</h3>
		<div class="reviews">
			<img src="img/boz.jpg">
			<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
			tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
			quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
			consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
			cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
			proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

			<h2>Parjo</h2>
			<p>Ceo of Addle</p>
		</div>
	</section>
            <div class="mahal">
                <h2 class="terworith">Handphone Redmi Termurah</h2>
                <div class="row">
                    <div class="col-md-4">
                        <img src="img/note8.jpg" class="img-worith">
                        <div class="text"><b>Redmi Note 8</b></div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                    </div>
                    <div class="col-md-4">
                        <img src="img/note11.jpg" class="img-worith">
                        <div class="text"><b>Redmi Note 11</b></div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                    </div>
                    <div class="col-md-4">
                        <img src="img/9T.jpg" class="img-worith">
                        <div class="text1"><b>Redmi 9T</b></div>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm" style="width: 100%;margin-top: 20px;">Pesan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>@endsection