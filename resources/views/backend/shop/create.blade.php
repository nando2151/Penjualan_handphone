@extends('backend.temp.main')
@section('content')
<div class="container">
    <div class="right_col">
        <div class="row">  
            <div class="col-md-12 ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Create Produk</h2>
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
                    <div class="x_content">
                        <br />
                        <form class="form-label-left input_mask" action="{{url('backend/shop/store')}}" method="POST" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div class="form-group row">
                                <label class="col-form-label col-md-2 col-sm-2 ">Nama HP</label>
                                <div class="col-md-9 col-sm-9 ">
                                    <input name="nama_hp" id="nama_hp" type="text" class="form-control" placeholder="Xiomi">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-form-label col-md-2 col-sm-2 ">Image </label>
                                <div class="col-md-9 col-sm-9 ">
                                    <input name="image" id="image" type="file" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-form-label col-md-2 col-sm-2 ">Harga </label>
                                <div class="col-md-9 col-sm-9 ">
                                    <input name="harga" id="harga" type="text" class="form-control" placeholder="2.000.000">
                                </div>
                            </div>
                            <div class="ln_solid"></div>
                            <div class="form-group row">
                                <div class="col-md-9 col-sm-9  offset-md-2">
                                    <button type="button" class="btn btn-primary">Cancel</button>
                                    <button class="btn btn-primary" type="reset">Reset</button>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
				</div>
			</div>
        </div>
    </div>
</div>
@endsection