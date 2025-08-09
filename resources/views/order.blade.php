@extends('template.layout')
@section('content')
<div class="container">
    <div class="row">
    <div class="col-md-12 mt-4 mb-4">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Table Order</h2>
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
                          <th>Tanggal Pesan</th>
                          <th>Cetak Qr</th>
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
                            <td>{{$data->tanggal_pesan}}</td>
                            <td>
                            <a href="#" class="btn btn-success btn-sm"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
              </div>
            </div>
    </div>
</div>
@endsection