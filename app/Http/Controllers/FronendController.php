<?php

namespace App\Http\Controllers;

use Request;
use App\Models\about;
use App\Models\contact;
use App\Models\shop;
use Storage;
use Str;

class FronendController extends Controller
{
    
    public function nomat()
    {
        $tgl = date('Y-m-d');
        $number = contact::where("created_at","like","%".$tgl."%")->count();
        $angka = $number +1;
        $codes = str_pad($angka, 1, rand(11,99), STR_PAD_LEFT);
        $code = 'TKS-'.date('ymd').$codes;
        return $code;
    }
    public function about()
    {
        $data['about'] = about::get();
        return view('about',$data);
    }
    public function shop()
    {
        $data['shop'] = shop::get();
        return view('shop',$data);
    }
    public function contact()
    {
        $data['nomat'] = self::nomat();
        $data['shop'] = shop::get();
        return view('contact',$data);
    }
    public function order()
    {
        $data['contact'] = contact::get();
        return view('order',$data);
    }
    public function cari(Request $request){
        $id = Request::get('id');
        if ($id=='') {
            $data['val']    = 2;

        }else{
            $isi = shop::where('id_shop','=',$id)->first();
            if (empty($isi)) {
                $data['val']    = 0;
            }else{
                $data['val']    = 1;
                $data['data']   = $isi;
            }
        }
        return response($data);
    }
    public function img($name){
        // dd($name);

        if ($name) {

            $file = $name;
            $ext = $file->getClientOriginalExtension();
            $filesize = $file->getSize() / 1024;
            $file_path = '1/'.date('Y-m');

            //Create Directory monthly

            Storage::makeDirectory('public/bukti_transfer/'.$file_path);
            
            $filename = Str::random().'.'.$ext;

            if(storage::putFileAs('public/bukti_transfer/'.$file_path, $file, $filename)){
                return 'bukti_transfer/'.$file_path.'/'.$filename;
            }else{
                return 'null 1';
            }
        }else{
            return 'null 2';
        }
    }
    public function simpan(Request $request)
    {
    $new = new contact;
    $new->kode_pesanan       = self::nomat();       
    $new->nama       = Request::get('nama');
    $new->nama_hp       = Request::get('nama_hp');
    $new->harga       = Request::get('harga');
    $new->alamat       = Request::get('alamat');
    $new->nomor       = Request::get('nomor');
    $new->email       = Request::get('email');
    $new->tanggal_pesan        = date('Y-m-d ');
    $new->img        = $foto = self::img(Request::file('img'));
    $new->created_at            = date('Y-m-d H:i:s');

    $act = $new->save();
        return redirect(config('app.admin_path').'contact');
    }
    public function barcode(Request $request){
        $datacontact = array();
        foreach ($request->id as $id) {
            $contact = contact::find($id);
            $datacontact[] = $contact;
        }

        return $datacontact;
    }
}