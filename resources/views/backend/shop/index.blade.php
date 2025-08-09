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
                  <a href="{{url('backend/shop/create')}}"><button class="btn btn-dark">Add Data</button></a>

                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Id Shop</th>
                          <th>Nama HP</th>
                          <th>Image</th>
                          <th>Harga</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($shop as $data)
                        <tr>
                            <td>{{$data->id_shop}}</td>
                            <td>{{$data->nama_hp}}</td>
                            <td><img src="{{asset('storage/'.$data->image)}}" width="100"></td>
                            <td>{{$data->harga}}</td>
                            <td>
                                <!-- <a href="#" class="btn btn-success">Edit</a> -->
                                <a href="#" class="btn btn-dark">Delete</a>
                            </td>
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