<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Request;
use App\Models\shop;
use Storage;
use Str;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['shop'] = shop::get();
        return view('backend.shop.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Image($name){
        // dd($name);

        if ($name) {

            $file = $name;
            $ext = $file->getClientOriginalExtension();
            $filesize = $file->getSize() / 1024;
            $file_path = '1/'.date('Y-m');

            //Create Directory monthly

            Storage::makeDirectory('public/uploads/'.$file_path);
            
            $filename = Str::random().'.'.$ext;

            if(storage::putFileAs('public/uploads/'.$file_path, $file, $filename)){
                return 'uploads/'.$file_path.'/'.$filename;
            }else{
                return 'null 1';
            }
        }else{
            return 'null 2';
        }
    }

    public function create()
    {
        return view('backend.shop.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $foto = self::Image(Request::file('image'));

        $shop = new shop;
        $shop->fill(Request::all());
        $shop->image = $foto;
        $shop->save();
        return redirect(config('app.admin_path').'/backend/shop');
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
