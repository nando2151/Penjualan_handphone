<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Request;
use App\Models\contact;
use DB;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query = DB::table('contact')
        ->where('tanggal_pesan',Request::get('tanggal_pesan'))
        ->get();

        $data['data'] = $query;
        return view('backend.contact.index',$data);
    }
     
    public function cetak(Request $request)
    {
        $query = DB::table('contact')
        ->where('tanggal_pesan',Request::get('tanggal_pesan'))
        ->get();

        $data['data'] = $query;
        return view('backend.cetak',$data);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    // $new = new contact;
    // $new->kode_pesanan       = Request::get('kode_pesanan');       
    // $new->nama       = Request::get('nama');
    // $new->hp       = Request::get('hp');
    // $new->harga       = Request::get('harga');
    // $new->alamat       = Request::get('alamat');
    // $new->nomor       = Request::get('nomor');
    // $new->email       = Request::get('email');
    // $new->tanggal_pesan        = date('Y-m-d ');
    // $new->created_at            = date('Y-m-d H:i:s');

    // $act = $new->save();
    //     return redirect('order');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
}
