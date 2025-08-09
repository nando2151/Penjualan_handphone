@extends('backend.temp.main')
@section('content')
<div class="container">
    <div class="right_col">
    <div class="row">
    <div class="col-md-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Table About</h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="row ml-2" >
                        <a href="{{url('/cetak?tanggal_pesan='.Request::get('tanggal_pesan'))}}" class="btn btn-primary" target="_blank">Cetak</a><br><br>
                        </div>
                  <form role="search" action="{{url('/backend/contact')}}">
                         <div class="col-sm-4">
                          <input type="text" class="form-control" name="tanggal_pesan" id="tanggal_pesan">
                         </div>
                        <button class="btn btn-info" type="submit"><i class="fa fa-search"></i></button>
                        </div>
                        </form>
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
                          <!-- <th>Bukti Transfer</th> -->
                          <th>Tanggal Pesan</th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($data as $query)
                        <tr>
                            <td>{{$query->kode_pesanan}}</td>
                            <td>{{$query->nama}}</td>
                            <td>{{$query->nama_hp}}</td>
                            <td>{{$query->harga}}</td>
                            <td>{{$query->alamat}}</td>
                            <td>{{$query->nomor}}</td>
                            <td>{{$query->email}}</td>
                            <td>{{$query->tanggal_pesan}}</td>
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