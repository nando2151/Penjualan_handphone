@extends('backend.temp.main')
@section('content')
<div class="container">
    <div class="right_col">
    <div class="row">
    <div class="col-md-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Table About</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Settings 1</a>
                            <a class="dropdown-item" href="#">Settings 2</a>
                          </div>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                    <table class="table table-striped">
                      <thead>
                      <tr>
                          <th>kode_pesanan</th>
                          <th>Nama</th>
                          <th>Handphone</th>
                          <th>Harga</th>
                          <th>Alamat</th>
                          <th>Nomor</th>
                          <th>Email</th>
                          <th>Bukti Transfer</th>
                          <th>Tanggal Pesan</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($contact as $data)
                        <tr>
                            <td>{{$data->kode_pesanan}}</td>
                            <td>{{$data->nama}}</td>
                            <td>{{$data->nama_hp}}</td>
                            <td>{{$data->harga}}</td>
                            <td>{{$data->alamat}}</td>
                            <td>{{$data->nomor}}</td>
                            <td>{{$data->email}}</td>
                            <td><img src="{{asset('storage/'.$data->img)}}" width="80"></td>
                            <td>{{$data->tanggal_pesan}}</td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                </div>
              </div>
            </div>
    </div>
</div>
@endsection