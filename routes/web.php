<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});

route::get('about','App\Http\Controllers\FronendController@about');
route::get('shop','App\Http\Controllers\FronendController@shop');
route::get('contact','App\Http\Controllers\FronendController@contact');
route::get('order','App\Http\Controllers\FronendController@order');
//simpan
route::post('simpan','App\Http\Controllers\FronendController@simpan');
route::get('/cari/shop','App\Http\Controllers\FronendController@cari')->name('shop/cari'); 

//middleware
route::get('backend_home','App\Http\Controllers\Backend\HomeController@login');
route::post('login','App\Http\Controllers\Backend\HomeController@post');

route::group(['middleware' => 'LoginMiddleware'], function(){
//backend
route::get('home','App\Http\Controllers\Backend\HomeController@backend_home');

//about
route::get('backend/about','App\Http\Controllers\Backend\AboutController@index');
route::get('backend/about/create','App\Http\Controllers\Backend\AboutController@create');
route::post('backend/about/store','App\Http\Controllers\Backend\AboutController@store');
route::get('backend/about/edit/{id}','App\Http\Controllers\Backend\AboutController@edit');
route::post('backend/about/update/{id}','App\Http\Controllers\Backend\AboutController@update');
route::get('backend/about/destroy/{id}','App\Http\Controllers\Backend\AboutController@destroy');

//shop
route::get('backend/shop','App\Http\Controllers\Backend\ShopController@index');
route::get('backend/shop/create','App\Http\Controllers\Backend\ShopController@create');
route::post('backend/shop/store','App\Http\Controllers\Backend\ShopController@store');

//Order
route::get('backend/order','App\Http\Controllers\Backend\OrderController@index');

//contact
route::get('backend/contact','App\Http\Controllers\Backend\ContactController@index');
route::post('backend/contact/store','App\Http\Controllers\Backend\ContactController@store');
route::get('/cetak','App\Http\Controllers\Backend\ContactController@cetak');

route::get('/logout','App\Http\Controllers\Backend\HomeController@logout');
  });