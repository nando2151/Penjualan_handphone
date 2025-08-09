<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    use HasFactory;
    protected $table='orderan';
    protected $primaryKey='id_pembeli';
    public $timestamps=false;
    protected $fillable=array('nama','hp','alamat');
}
