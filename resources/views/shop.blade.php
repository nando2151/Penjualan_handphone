@extends('template.layout')
@section('title','Home')
@section('content')<br/>
<div class="container">
    <div class="row mt-4">
 @foreach ($shop as $data)
        <div class="col-md-3 text-center mb-4">
            <div class="card border border-white" style="width: 200px;">
                <img src="{{asset('storage/'.$data->image)}}"  style="border-radius: 7px;">
                <div class="card-body">
                    <h6 class="center hire-text">Kode HP:{{$data->id_shop}}</h6>
                    <h4 class="center hire-text">{{$data->nama_hp}}</h4>
                    <p class="center hire-text">{{$data->harga}}</p>
                    <a href="{{url('contact')}}" class="btn btn-success btn-sm">Pesan</a>
                </div>
            </div>
        </div>
@endforeach
    </div>
</div>
@endsection