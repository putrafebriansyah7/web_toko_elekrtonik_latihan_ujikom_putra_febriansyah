<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{

    protected $table = 'detail_penjualans';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['NoBon', 'Id_Barang', 'jumlah', 'harga'];
    public $timestamps = true;

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'NoBon', 'NoBon');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'Id_Barang', 'Id_Barang');
    }
}
