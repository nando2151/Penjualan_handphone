<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin;
use Session;
use DB;
use App\Models\contact;

class HomeController extends Controller
{
    public function backend_home()
    {
        return view('backend.index');
    }
    public function login()
    {
        return view('backend.login');
    }
    public function post(Request $request)
    {
        if(Session::get('email')!=''){
            return redirect('/backend_home');
        }

        $data = admin::where('email',$request->email)->first();
        if($data){
            if($request->password==$data->password){
                Session::put('email', $data->email);
                return redirect('/home');
            } 
        } else{
            Session('erorr');
                return redirect('/backend_home');
            }
        return redirect('/backend_home')->with('error','Email atau Password salah!');  
    }
    public function logout(Request $request){
        $request->Session()->flush();
        return redirect('/backend_home');
    }
}