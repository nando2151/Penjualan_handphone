@extends('template.layout')
@section('title','About')
@section('content')
@foreach($about as $data)
<div class="container">
    <div class="row" style="margin-bottom: 30px;">       
    <h2 style="margin-left: 430px; margin-top: 30px; margin-bottom: 30px;">{{$data->judul}}</h2>
    <p>{{$data->description}} </p>
    </div>
</div>
@endforeach
@endsection