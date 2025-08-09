<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contact extends Model
{
    use HasFactory;
    protected $table='contact';
    protected $primaryKey='id';
    public $timestamps=false;
    protected $fillable=array('kode_pesanan','nama','hp','harga','alamat','nomor','email','tanggal_pesan','img');

    public function shop(){
    	return $this->hasMany('App\Models\shop','id_shop');
}
}
