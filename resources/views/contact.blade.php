@extends('template.layout')
@section('title','Home')
@section('content')
<div class="container">
	<div class="row mt-3">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-element-list mg-t-30">
                <div class="cmp-tb-hd" style="display: flex;">
                    <h2>Form Pemesanan</h2>
                    <div>
                        <img src="img/qr.jpg" alt="" style="width: 70px;margin-left: 700px;">
                        <p style="font-size: 12px;margin-left: 650px;">Pembayaran Bisa Melalui Dana</p>
                    </div>
                </div>
                <form action="{{url('simpan')}}" method="POST" enctype="multipart/form-data">
                    {{csrf_field()}}
                <div class="row" style="margin-top: 10px">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Kode Pesanan</label>
                        <input type="text" class="form-control" name="kode_pesanan" id="kode_pesanan" value="{{$nomat}}" disabled="">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <label class="nk-label">Tanggal Pesan</label>
                            <input type="text" class="form-control" name="tanggal_pesan" id="tanggal_pesan" value="{{date('d-m-Y')}}" disabled="">
                    </div>
                </div>
                <div class="row" style="margin-top: 20px">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="nama" required="">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Alamat</label>
                        <input type="text" class="form-control" name="alamat" id="alamat" required="">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Email</label>
                        <input type="text" class="form-control" name="email" id="email" required="">
                    </div>
                </div>
                <div class="row" style="margin-top: 20px">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Kode Handphone</label>
                    <input type="text" class="form-control" name="id_shop" id="id_shop" onkeyup="handphone()" required="">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Nama Handphone</label>
                        <input type="text" class="form-control" name="nama_hp" id="nama_hp" >
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Harga</label>
                        <input type="text" class="form-control" name="harga" id="harga" >
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Nomor Hanphone</label>
                        <input type="text" class="form-control" name="nomor" id="nomor" required="">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="nk-label">Bukti Transfer</label>
                        <input type="file" class="form-control" name="img" id="img" required="">
                    </div>
                    
                </div>
                <div class="form-group row">
                    <div class="col-md-9 col-sm-9 mt-4">
                        <button class="btn btn-info" type="reset">Cancel</button>
                        <button type="submit" class="btn btn-success">Pesan</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div><br><br><br>
@endsection
@push('bottom')
<script type="text/javascript">
    function handphone(){
        iddd = $("#id_shop").val()
        if (iddd==''){
            $('#harga').val('');
            $('#nama_hp').val('');
        }
        $.ajax({
            url:"{{route('shop/cari')}}",
            type:"GET",
            dataType:"json",
            data:{
                id:$("#id_shop").val()
            },
            success:function(hasil){
                if (hasil.val==0) {
                    //alert('Data tidak ditemukan');
                    $('#harga').val('');
                    $('#nama_hp').val('');

                }else if(hasil.val==2){
                    //alert('Data tidak ditemukan 2');
                    $('#harga').val('');
                    $('#nama_hp').val('');

                }else{
                    //alert('Data tidak ditemukan 3');
                    $('#harga').val(hasil.data.harga);
                    $('#nama_hp').val(hasil.data.nama_hp);
                }
            }
        });
    }
</script>